<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\ProcurementRequest;
use App\Support\XlsxExport;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /** Ubah nilai filter izin pinjam (0/1) menjadi teks yang mudah dibaca pada keterangan ekspor. */
    private static function labelFilter(array $filters): array
    {
        if (isset($filters['pinjam']) && $filters['pinjam'] !== '') {
            $filters['pinjam'] = $filters['pinjam'] === '1' ? 'Boleh dipinjamkan' : 'Tidak boleh dipinjamkan';
        }

        return $filters;
    }

    private function items(array $filters)
    {
        return Item::with('latestCheck')->filter($filters)->orderBy('kategori')->orderBy('nama')->get();
    }

    public function inventory(Request $request)
    {
        $filters = $request->only(['kategori', 'jenis', 'kondisi', 'lokasi', 'pinjam']);
        $items = $this->items($filters);

        $ringkasan = [
            'jenis' => $items->count(),
            'unit' => (int) $items->sum('jumlah'),
            'baik' => $items->where('kondisi', 'baik')->count(),
            'rusak' => $items->where('kondisi', '!=', 'baik')->count(),
            'tidak_sesuai' => $items->filter(fn ($i) => $i->latestCheck && ! $i->latestCheck->sesuai)->count(),
            'belum_diperiksa' => $items->filter(fn ($i) => ! $i->latestCheck)->count(),
        ];

        $pengadaan = ProcurementRequest::selectRaw('status, count(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        return view('reports.inventory', [
            'items' => $items,
            'filters' => $filters,
            'ringkasan' => $ringkasan,
            'pengadaan' => $pengadaan,
        ]);
    }

    public function inventoryCsv(Request $request)
    {
        $items = $this->items($request->only(['kategori', 'jenis', 'kondisi', 'lokasi', 'pinjam']));
        ActivityLog::record('laporan_ekspor', 'Mengekspor laporan inventaris (CSV).');

        $aman = function ($v) {
            $v = (string) $v;
            // Cegah CSV/formula injection saat dibuka di Excel.
            return preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v;
        };

        return response()->streamDownload(function () use ($items, $aman) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Kode', 'Nama Barang', 'Kategori', 'Jenis', 'Izin Peminjaman', 'Jumlah', 'Kondisi', 'Lokasi', 'Tanggal Perolehan', 'Pemeriksaan Terakhir', 'Status Pemeriksaan']);
            foreach ($items as $i) {
                $c = $i->latestCheck;
                fputcsv($out, [
                    $aman($i->kode),
                    $aman($i->nama),
                    $aman($i->kategori),
                    $aman($i->jenis ?? '-'),
                    $i->izinPinjamLabel(),
                    $i->jumlah,
                    $i->kondisiLabel(),
                    $aman($i->lokasi),
                    optional($i->tanggal_perolehan)->format('d-m-Y'),
                    $c ? $c->tanggal_periksa->format('d-m-Y') : '-',
                    $c ? ($c->sesuai ? 'Sesuai' : 'Tidak sesuai') : 'Belum diperiksa',
                ]);
            }
            fclose($out);
        }, 'laporan-inventaris-' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function inventoryXlsx(Request $request)
    {
        $filters = $request->only(['kategori', 'jenis', 'kondisi', 'lokasi', 'pinjam']);
        $items = $this->items($filters);
        ActivityLog::record('laporan_ekspor', 'Mengekspor laporan inventaris (Excel).');

        $info = [
            'Jumlah jenis barang: ' . $items->count() . ' | Total unit: ' . (int) $items->sum('jumlah'),
        ];
        if ($f = XlsxExport::filterInfo(self::labelFilter($filters), ['kategori' => 'Kategori', 'jenis' => 'Jenis', 'kondisi' => 'Kondisi', 'lokasi' => 'Lokasi', 'pinjam' => 'Izin peminjaman'])) {
            array_unshift($info, $f);
        }

        $rows = $items->map(function ($i) {
            $c = $i->latestCheck;

            return [
                $i->kode,
                $i->nama,
                $i->kategori,
                $i->jenis,
                $i->izinPinjamLabel(),
                $i->jumlah,
                $i->kondisiLabel(),
                $i->lokasi,
                $i->tanggal_perolehan,
                $c ? $c->tanggal_periksa : null,
                $c ? ($c->sesuai ? 'Sesuai' : 'Tidak sesuai') : 'Belum diperiksa',
            ];
        });

        return XlsxExport::download(
            'laporan-inventaris-' . now()->format('Ymd') . '.xlsx',
            'Inventaris',
            'LAPORAN INVENTARIS BARANG',
            $info,
            [
                ['Kode', 'text'], ['Nama Barang', 'text'], ['Kategori', 'text'], ['Jenis', 'text'], ['Izin Peminjaman', 'center'], ['Jumlah', 'int'],
                ['Kondisi', 'center'], ['Lokasi', 'text'], ['Tanggal Perolehan', 'date'],
                ['Pemeriksaan Terakhir', 'date'], ['Status Pemeriksaan', 'center'],
            ],
            $rows,
            [
                4 => ['Boleh dipinjamkan' => '047857', 'Tidak boleh dipinjamkan' => 'B45309'],
                6 => ['Baik' => '047857', 'Rusak Ringan' => 'B45309', 'Rusak Berat' => 'BE123C'],
                10 => ['Sesuai' => '047857', 'Tidak sesuai' => 'BE123C', 'Belum diperiksa' => '64748B'],
            ]
        );
    }
}
