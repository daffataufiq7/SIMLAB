<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriPerangkat extends Model
{
    protected $table = 'kategori_perangkat';
    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
        'deskripsi',
        'ikon',
    ];

    public function perangkat()
    {
        return $this->hasMany(Perangkat::class, 'id_kategori', 'id_kategori');
    }
}
