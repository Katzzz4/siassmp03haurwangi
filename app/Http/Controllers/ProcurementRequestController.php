<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\ProcurementRequest;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProcurementRequestController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['q', 'status']);

        $requests = ProcurementRequest::query()
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($filters['q'] ?? null, function ($q, $v) {
                $q->where(function ($w) use ($v) {
                    $w->where('nama_barang', 'like', "%{$v}%")
                        ->orWhere('pengaju', 'like', "%{$v}%")
                        ->orWhere('kode', 'like', "%{$v}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('procurement.index', ['requests' => $requests, 'filters' => $filters]);
    }

    public function create()
    {
        return view('procurement.create');
    }

    private function formRules(): array
    {
        return [
            'pengaju' => ['required', 'string', 'max:255'],
            'nama_barang' => ['required', 'string', 'max:255'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:100000'],
            'alasan' => ['required', 'string', 'max:2000'],
            // Bukti penguat (mis. foto surat atau pesan permintaan guru) berupa tautan, umumnya Google Drive. Hanya https yang diterima.
            'bukti_link' => ['required', 'string', 'max:500', 'url:https'],
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->formRules(), [], ['bukti_link' => 'link bukti']);
        $data['status'] = 'diajukan';
        $data['dicatat_oleh'] = $request->user()->id;

        $pengajuan = ProcurementRequest::create($data);
        $pengajuan->update(['kode' => 'PGD/' . now()->format('Y') . '/' . str_pad($pengajuan->id, 4, '0', STR_PAD_LEFT)]);

        ActivityLog::record('pengadaan_ajukan', "Mencatat pengajuan {$pengajuan->kode}: {$pengajuan->nama_barang}");

        return redirect()->route('procurement.show', $pengajuan)->with('success', 'Pengajuan berhasil dicatat.');
    }

    public function show(ProcurementRequest $procurement)
    {
        $procurement->load(['pencatat', 'verifikator', 'penyetuju', 'item']);

        return view('procurement.show', ['procurement' => $procurement]);
    }

    public function edit(ProcurementRequest $procurement)
    {
        abort_unless(in_array($procurement->status, ['diajukan', 'ditolak'], true), 403, 'Pengajuan ini tidak dapat diubah lagi.');

        return view('procurement.edit', ['procurement' => $procurement]);
    }

    public function update(Request $request, ProcurementRequest $procurement)
    {
        abort_unless(in_array($procurement->status, ['diajukan', 'ditolak'], true), 403, 'Pengajuan ini tidak dapat diubah lagi.');

        $data = $request->validate($this->formRules(), [], ['bukti_link' => 'link bukti']);
        $diajukanUlang = $procurement->status === 'ditolak';

        if ($diajukanUlang) {
            // Alur BPMN: pengajuan yang ditolak diperbaiki lalu diajukan ulang dari awal.
            $data['status'] = 'diajukan';
            $data['catatan_verifikasi'] = null;
            $data['diverifikasi_oleh'] = null;
            $data['diverifikasi_at'] = null;
            $data['catatan_persetujuan'] = null;
            $data['disetujui_oleh'] = null;
            $data['disetujui_at'] = null;
        }

        $procurement->update($data);

        ActivityLog::record(
            $diajukanUlang ? 'pengadaan_ajukan_ulang' : 'pengadaan_ubah',
            ($diajukanUlang ? 'Mengajukan ulang ' : 'Mengubah pengajuan ') . $procurement->kode
        );

        return redirect()->route('procurement.show', $procurement)->with(
            'success',
            $diajukanUlang ? 'Pengajuan diperbaiki dan diajukan ulang.' : 'Pengajuan berhasil diperbarui.'
        );
    }

    /** Tahap verifikasi oleh PKS Bidang Pengelolaan. */
    public function verifikasi(Request $request, ProcurementRequest $procurement)
    {
        abort_unless($procurement->status === 'diajukan', 403, 'Pengajuan ini tidak sedang menunggu verifikasi.');

        $data = $request->validate([
            'keputusan' => ['required', Rule::in(['setuju', 'tolak'])],
            'catatan' => ['required_if:keputusan,tolak', 'nullable', 'string', 'max:1000'],
        ]);

        $setuju = $data['keputusan'] === 'setuju';

        $procurement->update([
            'status' => $setuju ? 'diverifikasi' : 'ditolak',
            'catatan_verifikasi' => $data['catatan'] ?? null,
            'diverifikasi_oleh' => $request->user()->id,
            'diverifikasi_at' => now(),
        ]);

        ActivityLog::record('pengadaan_verifikasi', ($setuju ? 'Memverifikasi ' : 'Menolak (verifikasi) ') . $procurement->kode);

        return back()->with('success', $setuju ? 'Pengajuan diverifikasi dan diteruskan ke Kepala Sekolah.' : 'Pengajuan ditolak dan dikembalikan kepada pengaju.');
    }

    /** Tahap persetujuan oleh Kepala Sekolah. */
    public function persetujuan(Request $request, ProcurementRequest $procurement)
    {
        abort_unless($procurement->status === 'diverifikasi', 403, 'Pengajuan ini tidak sedang menunggu persetujuan.');

        $data = $request->validate([
            'keputusan' => ['required', Rule::in(['setuju', 'tolak'])],
            'catatan' => ['required_if:keputusan,tolak', 'nullable', 'string', 'max:1000'],
        ]);

        $setuju = $data['keputusan'] === 'setuju';

        $procurement->update([
            'status' => $setuju ? 'disetujui' : 'ditolak',
            'catatan_persetujuan' => $data['catatan'] ?? null,
            'disetujui_oleh' => $request->user()->id,
            'disetujui_at' => now(),
        ]);

        ActivityLog::record('pengadaan_persetujuan', ($setuju ? 'Menyetujui ' : 'Menolak (persetujuan) ') . $procurement->kode);

        return back()->with('success', $setuju ? 'Pengajuan disetujui.' : 'Pengajuan ditolak dan dikembalikan kepada pengaju.');
    }

    /** Barang diterima: dicatat otomatis sebagai barang inventaris. */
    public function terima(Request $request, ProcurementRequest $procurement)
    {
        abort_unless($procurement->status === 'disetujui', 403, 'Pengajuan ini belum disetujui.');

        $data = $request->validate([
            'kategori' => ['required', Rule::in(Item::KATEGORI)],
            'jenis' => ['required', Rule::in(Item::jenisUntuk($request->input('kategori')))],
            'boleh_dipinjam' => ['required', 'boolean'],
            'kondisi' => ['required', Rule::in(array_keys(Item::KONDISI))],
            'lokasi' => ['required', 'string', 'max:255'],
            'tanggal_perolehan' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $item = DB::transaction(function () use ($request, $procurement, $data) {
            $item = Item::create([
                'nama' => $procurement->nama_barang,
                'kategori' => $data['kategori'],
                'jenis' => $data['jenis'],
                'boleh_dipinjam' => $data['boleh_dipinjam'],
                'jumlah' => 0,
                'kondisi' => $data['kondisi'],
                'lokasi' => $data['lokasi'],
                'tanggal_perolehan' => $data['tanggal_perolehan'],
                'sumber' => 'Pengadaan ' . $procurement->kode,
                'created_by' => $request->user()->id,
            ]);
            $item->update(['kode' => 'INV-' . str_pad($item->id, 4, '0', STR_PAD_LEFT)]);

            StockMovement::record($item->id, 'masuk', (int) $procurement->jumlah, [
                'kategori' => 'pengadaan',
                'tanggal' => $data['tanggal_perolehan'],
                'pihak' => $procurement->pengaju,
                'keterangan' => 'Barang diterima dari pengadaan ' . $procurement->kode,
                'procurement_request_id' => $procurement->id,
            ]);

            $procurement->update(['status' => 'diterima', 'item_id' => $item->id]);

            return $item;
        });

        ActivityLog::record('pengadaan_terima', "Barang dari {$procurement->kode} diterima sebagai {$item->kode}");

        return redirect()->route('items.show', $item)->with('success', 'Barang dicatat ke inventaris.');
    }
}
