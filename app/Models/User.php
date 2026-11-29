<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'nama',
        'username',
        'email',
        'nim_nip',
        'prodi_unit',
        'no_telepon',
        'password',
        'role',
        'status_akun',
        'foto_profil',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'mahasiswa' => 'Mahasiswa / Pengguna Lab',
            'petugas' => 'Petugas Laboratorium',
            'kepala_lab' => 'Kepala Laboratorium',
            'admin' => 'Admin Sistem',
            default => ucfirst($this->role),
        };
    }

    public function peminjamanSebagaiPeminjam()
    {
        return $this->hasMany(Peminjaman::class, 'id_user', 'id_user');
    }

    public function peminjamanSebagaiPetugas()
    {
        return $this->hasMany(Peminjaman::class, 'id_petugas', 'id_user');
    }

    public function pemeliharaan()
    {
        return $this->hasMany(Pemeliharaan::class, 'id_petugas', 'id_user');
    }

    public function dokumen()
    {
        return $this->hasMany(Dokumen::class, 'id_user', 'id_user');
    }

    public function artikelKms()
    {
        return $this->hasMany(ArtikelKms::class, 'id_penulis', 'id_user');
    }
}
