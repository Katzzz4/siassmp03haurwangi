<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemCheck extends Model
{
    protected $fillable = [
        'item_id', 'tanggal_periksa', 'jumlah_tercatat', 'jumlah_fisik', 'kondisi',
        'lokasi_sesuai', 'sesuai', 'catatan', 'diperiksa_oleh',
    ];

    protected $casts = [
        'tanggal_periksa' => 'date',
        'lokasi_sesuai' => 'boolean',
        'sesuai' => 'boolean',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function pemeriksa()
    {
        return $this->belongsTo(User::class, 'diperiksa_oleh');
    }
}
