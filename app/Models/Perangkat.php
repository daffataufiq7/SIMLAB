<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perangkat extends Model
{
    protected $table = 'perangkat';
    protected $primaryKey = 'id_perangkat';

    protected $fillable = [
        'id_kategori',
        'kode_inventaris',
        'nama_perangkat',
        'merk_tipe',
        'spesifikasi',
        'lokasi',
        'tahun_pengadaan',
        'kondisi',
        'status_ketersediaan',
        'keterangan',
    ];

    public function getKondisiLabelAttribute(): string
    {
        return match ($this->kondisi) {
            'baik' => 'Baik',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_berat' => 'Rusak Berat',
            default => ucfirst($this->kondisi),
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_ketersediaan) {
            'tersedia' => 'Tersedia',
            'dipinjam' => 'Dipinjam',
            'dalam_perbaikan' => 'Dalam Perbaikan',
            'nonaktif' => 'Nonaktif',
            default => ucfirst($this->status_ketersediaan),
        };
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriPerangkat::class, 'id_kategori', 'id_kategori');
    }

    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class, 'id_perangkat', 'id_perangkat');
    }

    public function pemeliharaan()
    {
        return $this->hasMany(Pemeliharaan::class, 'id_perangkat', 'id_perangkat');
    }
}
