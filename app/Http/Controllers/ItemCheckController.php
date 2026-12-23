<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\ItemCheck;
use App\Models\Loan;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ItemCheckController extends Controller
{
    public function store(Request $request, Item $item)
    {
        $data = $request->validate([
            'tanggal_periksa' => ['required', 'date', 'before_or_equal:today'],
            'jumlah_fisik' => ['required', 'integer', 'min:0', 'max:100000'],
            'kondisi' => ['required', Rule::in(array_keys(Item::KONDISI))],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        // Jumlah fisik dihitung di tempat penyimpanan: barang yang sedang dipinjam tidak ikut dihitung.
        $dipinjam = Loan::jumlahAktif($item->id);
        $tercatat = max(0, (int) $item->jumlah - $dipinjam);
        $jumlahFisik = (int) $data['jumlah_fisik'];
        $lokasiSesuai = $request->boolean('lokasi_sesuai');
        $sesuai = $jumlahFisik === $tercatat
            && $data['kondisi'] === $item->kondisi
            && $lokasiSesuai;

        DB::transaction(function () use ($request, $item, $data, $jumlahFisik, $lokasiSesuai, $sesuai, $tercatat, $dipinjam) {
            ItemCheck::create([
                'item_id' => $item->id,
                'tanggal_periksa' => $data['tanggal_periksa'],
                'jumlah_tercatat' => $tercatat,
                'jumlah_fisik' => $jumlahFisik,
                'kondisi' => $data['kondisi'],
                'lokasi_sesuai' => $lokasiSesuai,
                'sesuai' => $sesuai,
                'catatan' => $data['catatan'] ?? null,
                'diperiksa_oleh' => $request->user()->id,
            ]);

            if ($request->boolean('perbarui_data')) {
                // Stok disesuaikan lewat mutasi koreksi agar riwayatnya tetap tercatat.
                $stokSekarang = (int) Item::whereKey($item->id)->value('jumlah');
                $stokBaru = $jumlahFisik + $dipinjam; // stok total = yang ada di tempat + yang sedang dipinjam
                if ($stokBaru !== $stokSekarang) {
                    StockMovement::record($item->id, 'koreksi', $stokBaru, [
                        'kategori' => 'koreksi_pemeriksaan',
                        'tanggal' => $data['tanggal_periksa'],
                        'keterangan' => 'Penyesuaian stok sesuai hasil pemeriksaan',
                    ]);
                }
                $item->update(['kondisi' => $data['kondisi']]);
            }
        });

        ActivityLog::record(
            'barang_periksa',
            "Memeriksa barang {$item->kode}: " . ($sesuai ? 'sesuai' : 'TIDAK sesuai')
        );

        return redirect()->route('items.show', $item)->with(
            'success',
            $sesuai ? 'Pemeriksaan disimpan: data sesuai.' : 'Pemeriksaan disimpan: ditemukan ketidaksesuaian data.'
        );
    }
}
