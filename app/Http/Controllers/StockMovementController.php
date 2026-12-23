<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\StockMovement;
use App\Support\XlsxExport;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StockMovementController extends Controller
{
    private function filters(Request $request): array
    {
        return $request->only(['q', 'tipe', 'dari', 'sampai', 'item']);
    }

    public function index(Request $request)
    {
        $filters = $this->filters($request);
        $base = StockMovement::filter($filters);

        $ringkasan = [
            'transaksi' => (clone $base)->count(),
            'masuk' => (int) (clone $base)->where('tipe', 'masuk')->sum('jumlah'),
            'keluar' => (int) (clone $base)->where('tipe', 'keluar')->sum('jumlah'),
        ];

        $query = $base->with(['item', 'pencatat'])->orderByDesc('tanggal')->orderByDesc('id');
        $semua = $request->boolean('semua');
        $movements = $semua ? $query->get() : $query->paginate(20)->withQueryString();

        return view('movements.index', [
            'movements' => $movements,
            'semua' => $semua,
            'filters' => $filters,
            'ringkasan' => $ringkasan,
            'itemDipilih' => ! empty($filters['item']) ? Item::find($filters['item']) : null,
        ]);
    }

    public function store(Request $request, Item $item)
    {
        $masuk = array_keys(StockMovement::MASUK_MANUAL);
        $keluar = array_keys(StockMovement::KELUAR_MANUAL);

        $data = $request->validate([
            'kategori' => ['required', Rule::in(array_merge($masuk, $keluar))],
            'jumlah' => ['required', 'integer', 'min:1', 'max:100000'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'pihak' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $tipe = in_array($data['kategori'], $masuk, true) ? 'masuk' : 'keluar';

        $mutasi = StockMovement::record($item->id, $tipe, (int) $data['jumlah'], [
            'kategori' => $data['kategori'],
            'tanggal' => $data['tanggal'],
            'pihak' => $data['pihak'] ?? null,
            'keterangan' => $data['keterangan'] ?? null,
        ]);

        ActivityLog::record(
            'mutasi_' . $tipe,
            "Mencatat barang {$tipe} {$mutasi->jumlah} unit: {$item->kode} {$item->nama} (stok {$mutasi->stok_sebelum} menjadi {$mutasi->stok_sesudah})"
        );

        return redirect()->route('items.show', $item)->with(
            'success',
            "Mutasi {$tipe} dicatat. Stok sekarang: {$mutasi->stok_sesudah}."
        );
    }

    public function csv(Request $request)
    {
        $movements = StockMovement::filter($this->filters($request))
            ->with(['item', 'pencatat'])
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->get();

        ActivityLog::record('laporan_ekspor', 'Mengekspor laporan mutasi barang (CSV).');

        $aman = function ($v) {
            $v = (string) $v;
            return preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v;
        };

        return response()->streamDownload(function () use ($movements, $aman) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Tanggal', 'Kode', 'Nama Barang', 'Tipe', 'Kategori', 'Jumlah', 'Stok Sebelum', 'Stok Sesudah', 'Pihak', 'Keterangan', 'Dicatat Oleh']);
            foreach ($movements as $m) {
                fputcsv($out, [
                    $m->tanggal->format('d-m-Y'),
                    $aman($m->item?->kode),
                    $aman($m->item?->nama),
                    StockMovement::TIPE[$m->tipe] ?? $m->tipe,
                    StockMovement::kategoriLabel($m->kategori),
                    $m->jumlah,
                    $m->stok_sebelum,
                    $m->stok_sesudah,
                    $aman($m->pihak),
                    $aman($m->keterangan),
                    $aman($m->pencatat?->name),
                ]);
            }
            fclose($out);
        }, 'laporan-mutasi-barang-' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function xlsx(Request $request)
    {
        $filters = $this->filters($request);
        $movements = StockMovement::filter($filters)
            ->with(['item', 'pencatat'])
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->get();

        ActivityLog::record('laporan_ekspor', 'Mengekspor laporan mutasi barang (Excel).');

        $info = [
            'Jumlah transaksi: ' . $movements->count()
            . ' | Masuk: ' . (int) $movements->where('tipe', 'masuk')->sum('jumlah') . ' unit'
            . ' | Keluar: ' . (int) $movements->where('tipe', 'keluar')->sum('jumlah') . ' unit',
        ];
        if ($f = XlsxExport::filterInfo($filters, [
            'q' => 'Pencarian', 'tipe' => 'Tipe', 'dari' => 'Dari', 'sampai' => 'Sampai', 'item' => 'ID barang',
        ])) {
            array_unshift($info, $f);
        }

        $rows = $movements->map(fn ($m) => [
            $m->tanggal,
            $m->item?->kode,
            $m->item?->nama,
            StockMovement::TIPE[$m->tipe] ?? $m->tipe,
            StockMovement::kategoriLabel($m->kategori),
            $m->jumlah,
            $m->stok_sebelum,
            $m->stok_sesudah,
            $m->pihak,
            $m->keterangan,
            $m->pencatat?->name,
        ]);

        return XlsxExport::download(
            'laporan-mutasi-barang-' . now()->format('Ymd') . '.xlsx',
            'Mutasi Barang',
            'LAPORAN MUTASI BARANG',
            $info,
            [
                ['Tanggal', 'date'], ['Kode', 'text'], ['Nama Barang', 'text'], ['Tipe', 'center'],
                ['Kategori', 'text'], ['Jumlah', 'int'], ['Stok Sebelum', 'int'], ['Stok Sesudah', 'int'],
                ['Pihak', 'text'], ['Keterangan', 'text'], ['Dicatat Oleh', 'text'],
            ],
            $rows,
            [3 => ['Masuk' => '047857', 'Keluar' => 'BE123C', 'Koreksi' => 'B45309']]
        );
    }
}
