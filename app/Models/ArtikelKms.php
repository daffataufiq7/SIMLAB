<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArtikelKms extends Model
{
    protected $table = 'artikel_kms';
    protected $primaryKey = 'id_artikel';

    protected $fillable = [
        'kode_artikel',
        'id_penulis',
        'judul_artikel',
        'slug',
        'kategori_artikel',
        'ringkasan',
        'isi_artikel',
        'tag_perangkat',
        'status_publikasi',
        'jumlah_dibaca',
        'tanggal_publikasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_publikasi' => 'date',
        ];
    }

    public static function daftarKategori(): array
    {
        return [
            'sop_penggunaan_laboratorium' => 'SOP Penggunaan Laboratorium',
            'sop_peminjaman' => 'SOP Peminjaman',
            'sop_pengembalian' => 'SOP Pengembalian',
            'panduan_penggunaan_perangkat' => 'Panduan Penggunaan Perangkat',
            'troubleshooting' => 'Troubleshooting',
            'panduan_pemeliharaan' => 'Panduan Pemeliharaan',
            'keselamatan_laboratorium' => 'Keselamatan Laboratorium',
        ];
    }

    public function getKategoriLabelAttribute(): string
    {
        return self::daftarKategori()[$this->kategori_artikel] ?? ucfirst($this->kategori_artikel);
    }

    public function penulis()
    {
        return $this->belongsTo(User::class, 'id_penulis', 'id_user');
    }
}
