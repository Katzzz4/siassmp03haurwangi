<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProcurementRequest extends Model
{
    public const STATUS = [
        'diajukan' => 'Diajukan',
        'diverifikasi' => 'Diverifikasi PKS',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
        'diterima' => 'Barang Diterima',
    ];

    protected $fillable = [
        'kode', 'pengaju', 'nama_barang', 'jumlah', 'alasan', 'bukti_link', 'status',
        'catatan_verifikasi', 'diverifikasi_oleh', 'diverifikasi_at',
        'catatan_persetujuan', 'disetujui_oleh', 'disetujui_at',
        'item_id', 'dicatat_oleh',
    ];

    protected $casts = [
        'diverifikasi_at' => 'datetime',
        'disetujui_at' => 'datetime',
        'jumlah' => 'integer',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function pencatat()
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function penyetuju()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    public function statusLabel(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'diajukan' => 'bg-blue-100 text-blue-800',
            'diverifikasi' => 'bg-indigo-100 text-indigo-800',
            'disetujui' => 'bg-green-100 text-green-800',
            'ditolak' => 'bg-red-100 text-red-800',
            default => 'bg-slate-200 text-slate-800',
        };
    }
}
