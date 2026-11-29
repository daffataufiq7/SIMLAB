<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemeliharaan extends Model
{
    protected $table = 'pemeliharaan';
    protected $primaryKey = 'id_pemeliharaan';

    protected $fillable = [
        'kode_pemeliharaan',
        'id_perangkat',
        'id_petugas',
        'tanggal_pemeriksaan',
        'tanggal_selesai',
        'deskripsi_kerusakan',
        'tindakan_perbaikan',
        'status_pemeliharaan',
        'hasil_akhir',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pemeriksaan' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_pemeliharaan) {
            'menunggu_penanganan' => 'Menunggu Penanganan',
            'dalam_proses' => 'Dalam Proses',
            'selesai' => 'Selesai',
            default => ucfirst($this->status_pemeliharaan),
        };
    }

    public function getHasilAkhirLabelAttribute(): string
    {
        return match ($this->hasil_akhir) {
            'belum_ditentukan' => 'Belum Ditentukan',
            'layak_pakai' => 'Layak Digunakan (Tersedia)',
            'tidak_layak' => 'Belum Layak Digunakan',
            default => ucfirst($this->hasil_akhir),
        };
    }

    public function perangkat()
    {
        return $this->belongsTo(Perangkat::class, 'id_perangkat', 'id_perangkat');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'id_petugas', 'id_user');
    }

    public function dokumen()
    {
        return $this->hasMany(Dokumen::class, 'id_pemeliharaan', 'id_pemeliharaan');
    }
}
