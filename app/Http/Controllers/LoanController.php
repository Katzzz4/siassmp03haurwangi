<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Peminjaman barang: pemakaian sementara oleh guru atau unit, lalu dikembalikan.
 * Berbeda dari mutasi (mengubah jumlah milik sekolah) dan pengadaan (mendapatkan barang baru),
 * peminjaman tidak mengubah stok; hanya jumlah yang tersedia berkurang selama barang dipinjam.
 */
class LoanController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['q', 'status', 'item']);

        $loans = Loan::with('item')
            ->filter($filters)
            ->orderByRaw("case when status = 'dipinjam' then 0 else 1 end")
            ->orderByRaw("case when status = 'dipinjam' then tanggal_rencana_kembali end")
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $ringkasan = [
            'aktif' => Loan::aktif()->count(),
            'unit' => (int) Loan::aktif()->sum('jumlah'),
            'terlambat' => Loan::terlambat()->count(),
            'selesai' => Loan::where('status', 'dikembalikan')->count(),
        ];

        return view('loans.index', [
            'loans' => $loans,
            'filters' => $filters,
            'ringkasan' => $ringkasan,
            'itemDipilih' => ! empty($filters['item']) ? Item::find($filters['item']) : null,
        ]);
    }

    public function create(Request $request)
    {
        $items = Item::where('boleh_dipinjam', true)->withDipinjam()->orderBy('nama')->get();

        return view('loans.create', ['items' => $items, 'dipilih' => $request->integer('item')]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'peminjam' => ['required', 'string', 'max:255'],
            'keperluan' => ['nullable', 'string', 'max:255'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:100000'],
            'tanggal_pinjam' => ['required', 'date', 'before_or_equal:today'],
            'tanggal_rencana_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
        ], [], ['item_id' => 'barang']);

        $loan = DB::transaction(function () use ($data, $request) {
            // Baris barang dikunci agar dua peminjaman bersamaan tidak melebihi jumlah yang tersedia.
            $item = Item::lockForUpdate()->findOrFail($data['item_id']);

            if (! $item->boleh_dipinjam) {
                throw ValidationException::withMessages([
                    'item_id' => "Barang \"{$item->nama}\" tidak diizinkan untuk dipinjamkan. Ubah izin peminjaman pada data barang bila perlu.",
                ]);
            }

            $dipinjam = (int) Loan::where('item_id', $item->id)->where('status', 'dipinjam')->sum('jumlah');
            $tersedia = (int) $item->jumlah - $dipinjam;
            if ((int) $data['jumlah'] > $tersedia) {
                throw ValidationException::withMessages([
                    'jumlah' => "Jumlah yang dipinjam ({$data['jumlah']}) melebihi jumlah yang tersedia ({$tersedia})."
                        . ($dipinjam > 0 ? " {$dipinjam} unit sedang dipinjam." : ''),
                ]);
            }

            $loan = Loan::create($data + ['status' => 'dipinjam', 'dicatat_oleh' => $request->user()->id]);
            $loan->update(['kode' => 'PJM/' . now()->format('Y') . '/' . str_pad($loan->id, 4, '0', STR_PAD_LEFT)]);

            return $loan;
        });

        $loan->load('item');
        ActivityLog::record('peminjaman_catat', "Mencatat peminjaman {$loan->kode}: {$loan->item->nama} x{$loan->jumlah} oleh {$loan->peminjam}");

        return redirect()->route('loans.show', $loan)->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function show(Loan $loan)
    {
        $loan->load(['item', 'pencatat', 'penerima']);

        return view('loans.show', ['loan' => $loan]);
    }

    public function kembali(Request $request, Loan $loan)
    {
        $data = $request->validate([
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:' . $loan->tanggal_pinjam->toDateString(), 'before_or_equal:today'],
            'kondisi_kembali' => ['required', Rule::in(array_keys(Item::KONDISI))],
            'catatan_kembali' => ['nullable', 'string', 'max:255'],
        ], [], ['tanggal_kembali' => 'tanggal kembali', 'kondisi_kembali' => 'kondisi saat kembali', 'catatan_kembali' => 'catatan']);

        DB::transaction(function () use ($loan, $data, $request) {
            $baru = Loan::lockForUpdate()->findOrFail($loan->id);
            if (! $baru->masihDipinjam()) {
                throw ValidationException::withMessages(['tanggal_kembali' => 'Peminjaman ini sudah dikembalikan sebelumnya.']);
            }

            $baru->update($data + ['status' => 'dikembalikan', 'diterima_oleh' => $request->user()->id]);
        });

        $loan->load('item');
        ActivityLog::record('peminjaman_kembali', "Menerima pengembalian {$loan->kode}: {$loan->item->nama} x{$loan->jumlah} dari {$loan->peminjam}");

        $pesan = 'Pengembalian dicatat. Jumlah barang yang tersedia bertambah kembali.';
        if ($data['kondisi_kembali'] !== 'baik') {
            $pesan .= ' Barang kembali dalam kondisi ' . strtolower(Item::KONDISI[$data['kondisi_kembali']]) . '; perbarui kondisi barang lewat pemeriksaan bila perlu.';
        }

        return redirect()->route('loans.show', $loan)->with('success', $pesan);
    }
}
