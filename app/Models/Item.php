<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    public const KONDISI = [
        'baik' => 'Baik',
        'rusak_ringan' => 'Rusak Ringan',
        'rusak_berat' => 'Rusak Berat',
    ];

    public const KATEGORI = [
        'Perabot', 'Elektronik', 'Alat Pembelajaran', 'Alat Olahraga',
        'Buku dan Perpustakaan', 'Peralatan Laboratorium', 'Lainnya',
    ];

    /** Jenis barang: turunan dari kategori. */
    public const JENIS = [
        'Perabot' => ['Meja', 'Kursi', 'Lemari', 'Papan Tulis', 'Rak', 'Perabot Lainnya'],
        'Elektronik' => ['Komputer', 'Laptop', 'Printer', 'Proyektor', 'Perangkat Jaringan', 'Elektronik Lainnya'],
        'Alat Pembelajaran' => ['Alat Peraga', 'Media Pembelajaran', 'Alat Tulis', 'Alat Pembelajaran Lainnya'],
        'Alat Olahraga' => ['Bola', 'Alat Atletik', 'Alat Senam', 'Alat Olahraga Lainnya'],
        'Buku dan Perpustakaan' => ['Buku Paket', 'Buku Referensi', 'Buku Bacaan', 'Perlengkapan Perpustakaan'],
        'Peralatan Laboratorium' => ['Alat Optik', 'Alat Ukur', 'Bahan Praktikum', 'Peralatan Laboratorium Lainnya'],
        'Lainnya' => ['Lainnya'],
    ];

    protected $fillable = [
        'kode', 'nama', 'kategori', 'jenis', 'boleh_dipinjam', 'jumlah', 'stok_minimum', 'kondisi', 'lokasi',
        'tanggal_perolehan', 'sumber', 'keterangan', 'created_by',
    ];

    protected $casts = [
        'tanggal_perolehan' => 'date',
        'jumlah' => 'integer',
        'stok_minimum' => 'integer',
        'boleh_dipinjam' => 'boolean',
    ];

    public static function jenisUntuk(?string $kategori): array
    {
        return self::JENIS[$kategori] ?? [];
    }

    public function izinPinjamLabel(): string
    {
        return $this->boleh_dipinjam ? 'Boleh dipinjamkan' : 'Tidak boleh dipinjamkan';
    }

    public function izinPinjamBadge(): string
    {
        return $this->boleh_dipinjam ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800';
    }

    public function checks()
    {
        return $this->hasMany(ItemCheck::class)->orderByDesc('tanggal_periksa')->orderByDesc('id');
    }

    public function latestCheck()
    {
        return $this->hasOne(ItemCheck::class)->latestOfMany('id');
    }

    public function loans()
    {
        return $this->hasMany(Loan::class)->orderByDesc('tanggal_pinjam')->orderByDesc('id');
    }

    /** Menambahkan kolom dipinjam_aktif (jumlah yang sedang dipinjam) agar daftar barang tidak memicu query berulang. */
    public function scopeWithDipinjam($query)
    {
        return $query->withSum(['loans as dipinjam_aktif' => fn ($l) => $l->where('status', 'dipinjam')], 'jumlah');
    }

    /** Jumlah unit yang sedang dipinjam (belum dikembalikan). */
    public function jumlahDipinjam(): int
    {
        if (array_key_exists('dipinjam_aktif', $this->attributes)) {
            return (int) $this->attributes['dipinjam_aktif'];
        }

        return (int) $this->loans()->reorder()->where('status', 'dipinjam')->sum('jumlah');
    }

    /** Jumlah unit yang tersedia: stok dikurangi yang sedang dipinjam. */
    public function tersedia(): int
    {
        return max(0, (int) $this->jumlah - $this->jumlahDipinjam());
    }

    public function movements()
    {
        return $this->hasMany(StockMovement::class)->orderByDesc('tanggal')->orderByDesc('id');
    }

    public function stokMenipis(): bool
    {
        return $this->stok_minimum > 0 && $this->jumlah <= $this->stok_minimum;
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function kondisiLabel(): string
    {
        return self::KONDISI[$this->kondisi] ?? $this->kondisi;
    }

    public function kondisiBadge(): string
    {
        return match ($this->kondisi) {
            'baik' => 'bg-green-100 text-green-800',
            'rusak_ringan' => 'bg-amber-100 text-amber-800',
            default => 'bg-red-100 text-red-800',
        };
    }

    public function scopeFilter($query, array $f)
    {
        return $query
            ->when($f['q'] ?? null, function ($q, $v) {
                $q->where(function ($w) use ($v) {
                    $w->where('nama', 'like', "%{$v}%")
                        ->orWhere('kode', 'like', "%{$v}%")
                        ->orWhere('lokasi', 'like', "%{$v}%");
                });
            })
            ->when($f['kategori'] ?? null, fn ($q, $v) => $q->where('kategori', $v))
            ->when($f['jenis'] ?? null, fn ($q, $v) => $q->where('jenis', $v))
            ->when(in_array($f['pinjam'] ?? null, ['0', '1'], true), fn ($q) => $q->where('boleh_dipinjam', $f['pinjam'] === '1'))
            ->when($f['kondisi'] ?? null, fn ($q, $v) => $q->where('kondisi', $v))
            ->when($f['lokasi'] ?? null, fn ($q, $v) => $q->where('lokasi', 'like', "%{$v}%"))
            ->when(! empty($f['menipis']), fn ($q) => $q->where('stok_minimum', '>', 0)->whereColumn('jumlah', '<=', 'stok_minimum'));
    }
}
