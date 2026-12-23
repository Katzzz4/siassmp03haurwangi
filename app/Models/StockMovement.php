<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockMovement extends Model
{
    /** Kategori yang boleh dipilih petugas saat mencatat barang masuk secara manual. */
    public const MASUK_MANUAL = [
        'hibah' => 'Hibah/sumbangan',
        'lainnya_masuk' => 'Lainnya (masuk)',
    ];

    /** Kategori barang keluar. */
    public const KELUAR_MANUAL = [
        'dipakai' => 'Dipakai/habis pakai',
        'dipindahkan' => 'Dipindahkan ke unit lain',
        'dihapuskan' => 'Dihapuskan (rusak/hilang)',
    ];

    /** Kategori yang dibuat otomatis oleh sistem. */
    public const OTOMATIS = [
        'saldo_awal' => 'Saldo awal',
        'pengadaan' => 'Pengadaan',
        'koreksi_pemeriksaan' => 'Koreksi hasil pemeriksaan',
    ];

    /** Kategori lama: peminjaman kini dicatat di modul Peminjaman. Dipertahankan agar riwayat lama tetap terbaca. */
    public const LAMA = [
        'dipinjam' => 'Dipinjam (catatan lama)',
        'pengembalian' => 'Pengembalian barang (catatan lama)',
    ];

    public const TIPE = [
        'masuk' => 'Masuk',
        'keluar' => 'Keluar',
        'koreksi' => 'Koreksi',
    ];

    protected $fillable = [
        'item_id', 'tipe', 'kategori', 'jumlah', 'stok_sebelum', 'stok_sesudah',
        'tanggal', 'pihak', 'keterangan', 'procurement_request_id', 'dicatat_oleh',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'integer',
        'stok_sebelum' => 'integer',
        'stok_sesudah' => 'integer',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function pencatat()
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    public static function kategoriLabel(string $kategori): string
    {
        return (self::MASUK_MANUAL + self::KELUAR_MANUAL + self::OTOMATIS + self::LAMA)[$kategori] ?? $kategori;
    }

    public function tipeBadge(): string
    {
        return match ($this->tipe) {
            'masuk' => 'bg-green-100 text-green-800',
            'keluar' => 'bg-amber-100 text-amber-800',
            default => 'bg-slate-200 text-slate-800',
        };
    }

    /**
     * Mencatat satu mutasi sekaligus memperbarui stok barang.
     *
     * - masuk   : stok bertambah sebesar $jumlah
     * - keluar  : stok berkurang sebesar $jumlah (ditolak jika melebihi stok)
     * - koreksi : $jumlah adalah stok BARU hasil pemeriksaan
     *
     * Baris barang dikunci (lockForUpdate) agar dua pencatatan bersamaan tidak saling menimpa.
     */
    public static function record(int $itemId, string $tipe, int $jumlah, array $attrs = []): self
    {
        return DB::transaction(function () use ($itemId, $tipe, $jumlah, $attrs) {
            $item = Item::lockForUpdate()->findOrFail($itemId);
            $sebelum = (int) $item->jumlah;
            // Barang yang sedang dipinjam masih milik sekolah, tetapi tidak boleh dikeluarkan atau dikoreksi di bawah jumlah itu.
            $dipinjam = (int) Loan::where('item_id', $item->id)->where('status', 'dipinjam')->sum('jumlah');

            if ($tipe === 'masuk') {
                $sesudah = $sebelum + $jumlah;
                $selisih = $jumlah;
            } elseif ($tipe === 'keluar') {
                $tersedia = $sebelum - $dipinjam;
                if ($jumlah > $tersedia) {
                    throw ValidationException::withMessages([
                        'jumlah' => "Jumlah keluar ({$jumlah}) melebihi stok tersedia ({$tersedia})."
                            . ($dipinjam > 0 ? " {$dipinjam} unit sedang dipinjam." : ''),
                    ]);
                }
                $sesudah = $sebelum - $jumlah;
                $selisih = $jumlah;
            } else {
                if ($jumlah < $dipinjam) {
                    throw ValidationException::withMessages([
                        'jumlah_fisik' => "Jumlah fisik ({$jumlah}) tidak boleh kurang dari barang yang sedang dipinjam ({$dipinjam}).",
                    ]);
                }
                $sesudah = $jumlah;
                $selisih = abs($sesudah - $sebelum);
            }

            $item->update(['jumlah' => $sesudah]);

            return self::create([
                'item_id' => $item->id,
                'tipe' => $tipe,
                'kategori' => $attrs['kategori'] ?? 'lainnya_masuk',
                'jumlah' => $selisih,
                'stok_sebelum' => $sebelum,
                'stok_sesudah' => $sesudah,
                'tanggal' => $attrs['tanggal'] ?? now()->toDateString(),
                'pihak' => $attrs['pihak'] ?? null,
                'keterangan' => $attrs['keterangan'] ?? null,
                'procurement_request_id' => $attrs['procurement_request_id'] ?? null,
                'dicatat_oleh' => auth()->id(),
            ]);
        });
    }

    public function scopeFilter($query, array $f)
    {
        return $query
            ->when($f['item'] ?? null, fn ($q, $v) => $q->where('item_id', $v))
            ->when($f['tipe'] ?? null, fn ($q, $v) => $q->where('tipe', $v))
            ->when($f['dari'] ?? null, fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
            ->when($f['sampai'] ?? null, fn ($q, $v) => $q->whereDate('tanggal', '<=', $v))
            ->when($f['q'] ?? null, function ($q, $v) {
                $q->whereHas('item', function ($i) use ($v) {
                    $i->where('nama', 'like', "%{$v}%")->orWhere('kode', 'like', "%{$v}%");
                });
            });
    }
}
