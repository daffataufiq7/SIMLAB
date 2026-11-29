<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPeminjaman extends Model
{
    protected $table = 'detail_peminjaman';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_peminjaman',
        'id_perangkat',
        'kondisi_awal',
        'status_item',
    ];

    public function getStatusItemLabelAttribute(): string
    {
        return match ($this->status_item) {
            'menunggu' => 'Menunggu Verifikasi',
            'dipinjam' => 'Sedang Dipinjam',
            'dikembalikan' => 'Sudah Dikembalikan',
            'ditolak' => 'Ditolak',
            default => ucfirst($this->status_item),
        };
    }

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }

    public function perangkat()
    {
        return $this->belongsTo(Perangkat::class, 'id_perangkat', 'id_perangkat');
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'id_detail', 'id_detail');
    }
}
