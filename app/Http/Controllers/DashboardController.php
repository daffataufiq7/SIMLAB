<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\KategoriPerangkat;
use App\Models\Perangkat;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Pengembalian;
use App\Models\Pemeliharaan;
use App\Models\Dokumen;
use App\Models\ArtikelKms;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        return match ($user->role) {
            'mahasiswa' => $this->dashboardMahasiswa($user, $request),
            'petugas' => $this->dashboardPetugas($user, $request),
            'kepala_lab' => app(MisController::class)->dashboard($request),
            'admin' => $this->dashboardAdmin($user),
            default => abort(403),
        };
    }

    private function dashboardMahasiswa(User $user, Request $request)
    {
        $totalTersedia = Perangkat::where('status_ketersediaan', 'tersedia')->count();
        $totalPerangkat = Perangkat::where('status_ketersediaan', '!=', 'nonaktif')->count();

        $menungguCount = Peminjaman::where('id_user', $user->id_user)
            ->where('status_peminjaman', 'menunggu_verifikasi')
            ->count();

        $aktifList = Peminjaman::with(['detailPeminjaman.perangkat.kategori'])
            ->where('id_user', $user->id_user)
            ->where('status_peminjaman', 'dipinjam')
            ->latest('tanggal_pinjam')
            ->get();

        $totalRiwayat = Peminjaman::where('id_user', $user->id_user)->count();

        $riwayatTerbaru = Peminjaman::with(['detailPeminjaman.perangkat'])
            ->where('id_user', $user->id_user)
            ->latest('updated_at')
            ->take(5)
            ->get();

        $queryPerangkat = Perangkat::with('kategori')
            ->where('status_ketersediaan', '!=', 'nonaktif');

        if ($request->filled('kategori')) {
            $queryPerangkat->where('id_kategori', $request->kategori);
        }
        if ($request->filled('status')) {
            $queryPerangkat->where('status_ketersediaan', $request->status);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $queryPerangkat->where(function ($sub) use ($q) {
                $sub->where('nama_perangkat', 'like', "%{$q}%")
                    ->orWhere('kode_inventaris', 'like', "%{$q}%")
                    ->orWhere('lokasi', 'like', "%{$q}%");
            });
        }

        $katalogPreview = $queryPerangkat->orderByRaw("CASE status_ketersediaan WHEN 'tersedia' THEN 1 WHEN 'dipinjam' THEN 2 WHEN 'dalam_perbaikan' THEN 3 ELSE 4 END")
            ->take(8)
            ->get();

        $kategoriList = KategoriPerangkat::orderBy('nama_kategori')->get();
        $artikelTerbaru = ArtikelKms::where('status_publikasi', 'dipublikasikan')
            ->latest('tanggal_publikasi')
            ->take(4)
            ->get();

        return view('dashboard.mahasiswa', compact(
            'user',
            'totalTersedia',
            'totalPerangkat',
            'menungguCount',
            'aktifList',
            'totalRiwayat',
            'riwayatTerbaru',
            'katalogPreview',
            'kategoriList',
            'artikelTerbaru'
        ));
    }

    private function dashboardPetugas(User $user, Request $request)
    {
        $totalPerangkat = Perangkat::where('status_ketersediaan', '!=', 'nonaktif')->count();
        $perangkatTersedia = Perangkat::where('status_ketersediaan', 'tersedia')->count();
        $perangkatDipinjam = Perangkat::where('status_ketersediaan', 'dipinjam')->count();
        $perangkatPerbaikan = Perangkat::where('status_ketersediaan', 'dalam_perbaikan')->count();

        $menungguVerifikasi = Peminjaman::with(['peminjam', 'detailPeminjaman.perangkat'])
            ->where('status_peminjaman', 'menunggu_verifikasi')
            ->latest('created_at')
            ->get();

        $peminjamanAktifCount = Peminjaman::where('status_peminjaman', 'dipinjam')->count();
        $transaksiTerlambat = Peminjaman::with(['peminjam', 'detailPeminjaman.perangkat'])
            ->where('status_peminjaman', 'dipinjam')
            ->whereDate('tanggal_rencana_kembali', '<', Carbon::today())
            ->get();

        $pemeliharaanAktif = Pemeliharaan::with('perangkat')
            ->whereIn('status_pemeliharaan', ['menunggu_penanganan', 'dalam_proses'])
            ->latest('tanggal_pemeriksaan')
            ->take(5)
            ->get();

        // Grafik aktivitas 7 hari terakhir
        $labels7Hari = [];
        $dataPinjam7Hari = [];
        $dataKembali7Hari = [];
        $hariIndo = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

        for ($i = 6; $i >= 0; $i--) {
            $dt = Carbon::today()->subDays($i);
            $labels7Hari[] = $hariIndo[$dt->dayOfWeek] . ' (' . $dt->format('d/m') . ')';
            $dataPinjam7Hari[] = Peminjaman::whereDate('tanggal_pinjam', $dt)->count();
            $dataKembali7Hari[] = Pengembalian::whereDate('tanggal_kembali', $dt)->count();
        }

        $aktivitasTerbaru = Peminjaman::with(['peminjam', 'detailPeminjaman.perangkat'])
            ->latest('updated_at')
            ->take(6)
            ->get();

        return view('dashboard.petugas', compact(
            'user',
            'totalPerangkat',
            'perangkatTersedia',
            'perangkatDipinjam',
            'perangkatPerbaikan',
            'menungguVerifikasi',
            'peminjamanAktifCount',
            'transaksiTerlambat',
            'pemeliharaanAktif',
            'labels7Hari',
            'dataPinjam7Hari',
            'dataKembali7Hari',
            'aktivitasTerbaru'
        ));
    }

    private function dashboardAdmin(User $user)
    {
        $totalUsers = User::count();
        $usersByRole = [
            'mahasiswa' => User::where('role', 'mahasiswa')->count(),
            'petugas' => User::where('role', 'petugas')->count(),
            'kepala_lab' => User::where('role', 'kepala_lab')->count(),
            'admin' => User::where('role', 'admin')->count(),
        ];
        $akunAktif = User::where('status_akun', 'aktif')->count();
        $akunNonaktif = User::where('status_akun', 'nonaktif')->count();

        $totalKategori = KategoriPerangkat::count();
        $totalPerangkat = Perangkat::count();
        $totalArtikel = ArtikelKms::count();
        $totalDokumen = Dokumen::count();

        $recentUsers = User::latest('created_at')->take(7)->get();
        $kategoriSummary = KategoriPerangkat::withCount('perangkat')->get();

        return view('dashboard.admin', compact(
            'user',
            'totalUsers',
            'usersByRole',
            'akunAktif',
            'akunNonaktif',
            'totalKategori',
            'totalPerangkat',
            'totalArtikel',
            'totalDokumen',
            'recentUsers',
            'kategoriSummary'
        ));
    }
}
