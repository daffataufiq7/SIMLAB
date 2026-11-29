<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';

    protected $fillable = [
        'kode_peminjaman',
        'id_user',
        'id_petugas',
        'tanggal_pengajuan',
        'tanggal_pinjam',
        'tanggal_rencana_kembali',
        'keperluan',
        'catatan_peminjam',
        'catatan_petugas',
        'status_peminjaman',
        'waktu_verifikasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengajuan' => 'date',
            'tanggal_pinjam' => 'date',
            'tanggal_rencana_kembali' => 'date',
            'waktu_verifikasi' => 'datetime',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_peminjaman) {
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'dipinjam' => 'Dipinjam',
            'ditolak' => 'Ditolak',
            'selesai' => 'Selesai',
            default => ucfirst($this->status_peminjaman),
        };
    }

    public function getIsTerlambatAttribute(): bool
    {
        if ($this->status_peminjaman === 'dipinjam' && $this->tanggal_rencana_kembali) {
            return Carbon::today()->gt($this->tanggal_rencana_kembali);
        }
        return false;
    }

    public function getHariTerlambatBerjalanAttribute(): int
    {
        if ($this->is_terlambat) {
            return (int) $this->tanggal_rencana_kembali->diffInDays(Carbon::today());
        }
        return 0;
    }

    public function peminjam()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'id_petugas', 'id_user');
    }

    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }

    public function dokumen()
    {
        return $this->hasMany(Dokumen::class, 'id_peminjaman', 'id_peminjaman');
    }
}
