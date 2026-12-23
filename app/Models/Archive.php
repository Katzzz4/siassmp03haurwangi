<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Archive extends Model
{
    public const KATEGORI = [
        'kesiswaan' => 'Kesiswaan',
        'kepegawaian' => 'Kepegawaian',
        'kurikulum_nilai' => 'Kurikulum dan Nilai',
        'keuangan' => 'Keuangan',
        'umum' => 'Umum',
    ];

    protected $fillable = [
        'nomor_agenda', 'judul', 'kategori', 'tanggal_dokumen', 'tahun_ajaran', 'kelas',
        'keterangan', 'is_penting', 'file_path', 'file_name', 'file_size',
        'disposisi_catatan', 'disposisi_oleh', 'disposisi_at', 'created_by',
    ];

    protected $casts = [
        'tanggal_dokumen' => 'date',
        'is_penting' => 'boolean',
        'disposisi_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function disposer()
    {
        return $this->belongsTo(User::class, 'disposisi_oleh');
    }

    public function kategoriLabel(): string
    {
        return self::KATEGORI[$this->kategori] ?? $this->kategori;
    }

    public function fileSizeLabel(): string
    {
        if (! $this->file_size) {
            return '-';
        }
        return $this->file_size >= 1048576
            ? number_format($this->file_size / 1048576, 1, ',', '.') . ' MB'
            : number_format($this->file_size / 1024, 0, ',', '.') . ' KB';
    }

    public function scopeFilter($query, array $f)
    {
        return $query
            ->when($f['q'] ?? null, function ($q, $v) {
                $q->where(function ($w) use ($v) {
                    $w->where('judul', 'like', "%{$v}%")
                        ->orWhere('nomor_agenda', 'like', "%{$v}%")
                        ->orWhere('keterangan', 'like', "%{$v}%");
                });
            })
            ->when($f['kategori'] ?? null, fn ($q, $v) => $q->where('kategori', $v))
            ->when($f['tahun'] ?? null, fn ($q, $v) => $q->whereYear('tanggal_dokumen', $v))
            ->when(! empty($f['penting']), fn ($q) => $q->where('is_penting', true));
    }
}
