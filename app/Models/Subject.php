<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['kode', 'nama', 'urutan', 'aktif'];

    protected $casts = [
        'aktif' => 'boolean',
        'urutan' => 'integer',
    ];

    public function grades()
    {
        return $this->hasMany(StudentGrade::class);
    }
}
