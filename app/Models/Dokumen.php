<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    protected $table = 'dokumen';
    protected $primaryKey = 'id_dokumen';

    protected $fillable = [
        'kode_dokumen',
        'id_user',
        'id_peminjaman',
        'id_pemeliharaan',
        'judul_dokumen',
        'kategori_dokumen',
        'nama_file',
        'path_file',
        'tipe_file',
        'ukuran_file',
        'deskripsi',
        'is_otomatis',
        'tanggal_dokumen',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_dokumen' => 'date',
            'is_otomatis' => 'boolean',
        ];
    }

    public static function daftarKategori(): array
    {
        return [
            'formulir_peminjaman' => 'Formulir Peminjaman',
            'formulir_pengembalian' => 'Formulir Pengembalian',
            'dokumen_inventaris' => 'Dokumen Inventaris',
            'dokumen_kerusakan' => 'Dokumen Kerusakan',
            'dokumen_pemeliharaan' => 'Dokumen Pemeliharaan',
            'dokumen_sop' => 'Dokumen SOP',
            'dokumen_administrasi_lainnya' => 'Dokumen Administrasi Lainnya',
        ];
    }

    public function getKategoriLabelAttribute(): string
    {
        return self::daftarKategori()[$this->kategori_dokumen] ?? ucfirst($this->kategori_dokumen);
    }

    public function getUkuranFormatAttribute(): string
    {
        $bytes = $this->ukuran_file;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2, ',', '.') . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 0, ',', '.') . ' KB';
        }
        return $bytes . ' B';
    }

    public function pengunggah()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }

    public function pemeliharaan()
    {
        return $this->belongsTo(Pemeliharaan::class, 'id_pemeliharaan', 'id_pemeliharaan');
    }
}
