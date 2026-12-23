<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    public const STATUS = [
        'aktif' => 'Aktif',
        'lulus' => 'Lulus',
        'pindah' => 'Pindah sekolah',
        'keluar' => 'Keluar',
    ];

    public const JK = ['L' => 'Laki-laki', 'P' => 'Perempuan'];

    public const AGAMA = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];

    public const JUMLAH_SEMESTER = 6;

    protected $fillable = [
        'nis', 'nisn', 'nama_lengkap', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir',
        'agama', 'alamat', 'nama_ayah', 'nama_ibu', 'nama_wali', 'asal_sekolah',
        'tahun_masuk', 'tanggal_masuk', 'status', 'tanggal_status', 'catatan', 'created_by',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_masuk' => 'date',
        'tanggal_status' => 'date',
        'tahun_masuk' => 'integer',
    ];

    public function semesters()
    {
        return $this->hasMany(StudentSemester::class)->orderBy('semester');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function statusLabel(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'aktif' => 'bg-emerald-100 text-emerald-800',
            'lulus' => 'bg-indigo-100 text-indigo-800',
            'pindah' => 'bg-amber-100 text-amber-800',
            default => 'bg-slate-200 text-slate-700',
        };
    }

    public function jkLabel(): string
    {
        return self::JK[$this->jenis_kelamin] ?? $this->jenis_kelamin;
    }

    public function scopeFilter($query, array $f)
    {
        return $query
            ->when($f['q'] ?? null, function ($q, $v) {
                $q->where(function ($w) use ($v) {
                    $w->where('nama_lengkap', 'like', "%{$v}%")
                        ->orWhere('nis', 'like', "%{$v}%")
                        ->orWhere('nisn', 'like', "%{$v}%");
                });
            })
            ->when($f['tahun_masuk'] ?? null, fn ($q, $v) => $q->where('tahun_masuk', $v))
            ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v));
    }

    /** Tahun ajaran bawaan untuk semester tertentu, berdasarkan tahun masuk (semester 1-2 = tahun masuk). */
    public function tahunAjaranBawaan(int $semester): string
    {
        $awal = $this->tahun_masuk + intdiv($semester - 1, 2);

        return $awal . '/' . ($awal + 1);
    }

    /** Tingkat kelas bawaan: semester 1-2 = VII, 3-4 = VIII, 5-6 = IX. */
    public static function tingkatKelas(int $semester): string
    {
        return ['VII', 'VII', 'VIII', 'VIII', 'IX', 'IX'][$semester - 1] ?? '';
    }
}
