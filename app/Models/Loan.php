<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    public const STATUS = [
        'dipinjam' => 'Dipinjam',
        'terlambat' => 'Terlambat',
        'dikembalikan' => 'Dikembalikan',
    ];

    protected $fillable = [
        'kode', 'item_id', 'peminjam', 'keperluan', 'jumlah', 'tanggal_pinjam', 'tanggal_rencana_kembali',
        'status', 'tanggal_kembali', 'kondisi_kembali', 'catatan_kembali', 'dicatat_oleh', 'diterima_oleh',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'tanggal_pinjam' => 'date',
        'tanggal_rencana_kembali' => 'date',
        'tanggal_kembali' => 'date',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function pencatat()
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    public function penerima()
    {
        return $this->belongsTo(User::class, 'diterima_oleh');
    }

    public function masihDipinjam(): bool
    {
        return $this->status === 'dipinjam';
    }

    /** Terlambat bila belum dikembalikan dan tanggal rencana kembali sudah lewat. */
    public function lewatTempo(): bool
    {
        return $this->masihDipinjam() && $this->tanggal_rencana_kembali->lt(now()->startOfDay());
    }

    public function hariTerlambat(): int
    {
        return $this->lewatTempo() ? (int) $this->tanggal_rencana_kembali->diffInDays(now()->startOfDay()) : 0;
    }

    /** Status yang ditampilkan: dipinjam, terlambat, atau dikembalikan. */
    public function statusTampil(): string
    {
        if (! $this->masihDipinjam()) {
            return 'dikembalikan';
        }

        return $this->lewatTempo() ? 'terlambat' : 'dipinjam';
    }

    public function statusLabel(): string
    {
        return self::STATUS[$this->statusTampil()];
    }

    public function statusBadge(): string
    {
        return match ($this->statusTampil()) {
            'dipinjam' => 'bg-blue-100 text-blue-800',
            'terlambat' => 'bg-rose-100 text-rose-800',
            default => 'bg-green-100 text-green-800',
        };
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'dipinjam');
    }

    public function scopeTerlambat($query)
    {
        return $query->where('status', 'dipinjam')->whereDate('tanggal_rencana_kembali', '<', now()->toDateString());
    }

    public function scopeFilter($query, array $f)
    {
        return $query
            ->when($f['q'] ?? null, function ($q, $v) {
                $q->where(function ($w) use ($v) {
                    $w->where('peminjam', 'like', "%{$v}%")
                        ->orWhere('kode', 'like', "%{$v}%")
                        ->orWhereHas('item', fn ($i) => $i->where('nama', 'like', "%{$v}%")->orWhere('kode', 'like', "%{$v}%"));
                });
            })
            ->when(($f['status'] ?? null) === 'aktif', fn ($q) => $q->aktif())
            ->when(($f['status'] ?? null) === 'terlambat', fn ($q) => $q->terlambat())
            ->when(($f['status'] ?? null) === 'dikembalikan', fn ($q) => $q->where('status', 'dikembalikan'))
            ->when($f['item'] ?? null, fn ($q, $v) => $q->where('item_id', $v));
    }
}
