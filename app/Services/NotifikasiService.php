<?php

namespace App\Services;

use App\Models\User;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Pemeliharaan;
use App\Models\Perangkat;
use Carbon\Carbon;

class NotifikasiService
{
    /**
     * Hasilkan daftar pemberitahuan aktual dari data transaksi berdasarkan role dan kepemilikan.
     */
    public static function getNotifikasiForUser(User $user, int $limit = 15): array
    {
        $items = [];
        $today = Carbon::today();

        if ($user->role === 'mahasiswa') {
            // 1. Pengajuan milik sendiri
            $peminjamanList = Peminjaman::with('detailPeminjaman.perangkat')
                ->where('id_user', $user->id_user)
                ->latest('updated_at')
                ->take(10)
                ->get();

            foreach ($peminjamanList as $p) {
                $namaAlat = $p->detailPeminjaman->pluck('perangkat.nama_perangkat')->filter()->implode(', ');
                if ($p->status_peminjaman === 'menunggu_verifikasi') {
                    $items[] = [
                        'id' => 'mhs-wait-' . $p->id_peminjaman,
                        'tipe' => 'info',
                        'ikon' => 'clock',
                        'judul' => 'Pengajuan Menunggu Verifikasi',
                        'pesan' => "Pengajuan peminjaman {$p->kode_peminjaman} ({$namaAlat}) sedang menunggu verifikasi petugas.",
                        'waktu' => $p->created_at,
                        'url' => route('peminjaman.show', $p->id_peminjaman),
                    ];
                } elseif ($p->status_peminjaman === 'dipinjam') {
                    if ($p->is_terlambat) {
                        $items[] = [
                            'id' => 'mhs-late-' . $p->id_peminjaman,
                            'tipe' => 'danger',
                            'ikon' => 'alert-triangle',
                            'judul' => 'Keterlambatan Pengembalian (' . $p->hari_terlambat_berjalan . ' Hari)',
                            'pesan' => "Transaksi {$p->kode_peminjaman} melewati batas kembali ({$p->tanggal_rencana_kembali->format('d M Y')}). Segera kembalikan perangkat ke laboratorium.",
                            'waktu' => $p->updated_at,
                            'url' => route('peminjaman.show', $p->id_peminjaman),
                        ];
                    } else {
                        $diff = $today->diffInDays($p->tanggal_rencana_kembali, false);
                        if ($diff >= 0 && $diff <= 2) {
                            $items[] = [
                                'id' => 'mhs-due-' . $p->id_peminjaman,
                                'tipe' => 'warning',
                                'ikon' => 'bell',
                                'judul' => 'Batas Waktu Pengembalian',
                                'pesan' => "Peminjaman {$p->kode_peminjaman} jatuh tempo pada {$p->tanggal_rencana_kembali->format('d M Y')}.",
                                'waktu' => $p->updated_at,
                                'url' => route('peminjaman.show', $p->id_peminjaman),
                            ];
                        }
                        $items[] = [
                            'id' => 'mhs-app-' . $p->id_peminjaman,
                            'tipe' => 'success',
                            'ikon' => 'check-circle',
                            'judul' => 'Pengajuan Peminjaman Disetujui',
                            'pesan' => "Pengajuan {$p->kode_peminjaman} ({$namaAlat}) telah disetujui dan perangkat berstatus Dipinjam.",
                            'waktu' => $p->waktu_verifikasi ?? $p->updated_at,
                            'url' => route('peminjaman.show', $p->id_peminjaman),
                        ];
                    }
                } elseif ($p->status_peminjaman === 'ditolak') {
                    $items[] = [
                        'id' => 'mhs-rej-' . $p->id_peminjaman,
                        'tipe' => 'danger',
                        'ikon' => 'x-circle',
                        'judul' => 'Pengajuan Peminjaman Ditolak',
                        'pesan' => "Pengajuan {$p->kode_peminjaman} ditolak. Catatan: " . ($p->catatan_petugas ?: 'Perangkat tidak tersedia / jadwal bentrok.'),
                        'waktu' => $p->waktu_verifikasi ?? $p->updated_at,
                        'url' => route('peminjaman.show', $p->id_peminjaman),
                    ];
                } elseif ($p->status_peminjaman === 'selesai') {
                    $items[] = [
                        'id' => 'mhs-done-' . $p->id_peminjaman,
                        'tipe' => 'success',
                        'ikon' => 'check-check',
                        'judul' => 'Pengembalian Berhasil Dicatat',
                        'pesan' => "Seluruh perangkat pada transaksi {$p->kode_peminjaman} telah dikembalikan.",
                        'waktu' => $p->updated_at,
                        'url' => route('peminjaman.show', $p->id_peminjaman),
                    ];
                }
            }
        } else {
            // Petugas, Kepala Lab, Admin
            // 1. Pengajuan baru menunggu verifikasi
            $menunggu = Peminjaman::with('peminjam')
                ->where('status_peminjaman', 'menunggu_verifikasi')
                ->latest('created_at')
                ->take(5)
                ->get();

            foreach ($menunggu as $m) {
                $items[] = [
                    'id' => 'ops-wait-' . $m->id_peminjaman,
                    'tipe' => 'warning',
                    'ikon' => 'clipboard-list',
                    'judul' => 'Pengajuan Peminjaman Baru',
                    'pesan' => ($m->peminjam->nama ?? 'Mahasiswa') . " mengajukan peminjaman {$m->kode_peminjaman} untuk {$m->keperluan}.",
                    'waktu' => $m->created_at,
                    'url' => $user->role === 'petugas' ? route('peminjaman.verifikasi') : route('peminjaman.show', $m->id_peminjaman),
                ];
            }

            // 2. Transaksi terlambat
            $terlambat = Peminjaman::with('peminjam')
                ->where('status_peminjaman', 'dipinjam')
                ->whereDate('tanggal_rencana_kembali', '<', $today)
                ->take(5)
                ->get();

            foreach ($terlambat as $t) {
                $items[] = [
                    'id' => 'ops-late-' . $t->id_peminjaman,
                    'tipe' => 'danger',
                    'ikon' => 'alert-circle',
                    'judul' => 'Keterlambatan Pengembalian',
                    'pesan' => "Transaksi {$t->kode_peminjaman} oleh " . ($t->peminjam->nama ?? '-') . " terlambat {$t->hari_terlambat_berjalan} hari.",
                    'waktu' => $t->updated_at,
                    'url' => route('peminjaman.show', $t->id_peminjaman),
                ];
            }

            // 3. Perangkat rusak / pemeliharaan aktif
            $pemeliharaan = Pemeliharaan::with('perangkat')
                ->latest('updated_at')
                ->take(5)
                ->get();

            foreach ($pemeliharaan as $pm) {
                if ($pm->status_pemeliharaan !== 'selesai') {
                    $items[] = [
                        'id' => 'ops-mnt-' . $pm->id_pemeliharaan,
                        'tipe' => 'info',
                        'ikon' => 'wrench',
                        'judul' => 'Perangkat Dalam Pemeliharaan',
                        'pesan' => ($pm->perangkat->nama_perangkat ?? 'Perangkat') . " ({$pm->perangkat->kode_inventaris}) - {$pm->status_label}.",
                        'waktu' => $pm->updated_at,
                        'url' => $user->role === 'petugas' ? route('pemeliharaan.index') : route('dashboard'),
                    ];
                } else {
                    $items[] = [
                        'id' => 'ops-mnt-done-' . $pm->id_pemeliharaan,
                        'tipe' => 'success',
                        'ikon' => 'check-circle-2',
                        'judul' => 'Pemeliharaan Selesai',
                        'pesan' => "Pemeliharaan {$pm->kode_pemeliharaan} untuk " . ($pm->perangkat->nama_perangkat ?? '-') . " telah selesai.",
                        'waktu' => $pm->updated_at,
                        'url' => $user->role === 'petugas' ? route('pemeliharaan.index') : route('dashboard'),
                    ];
                }
            }
        }

        usort($items, fn($a, $b) => strtotime((string) $b['waktu']) <=> strtotime((string) $a['waktu']));
        return array_slice($items, 0, $limit);
    }
}
