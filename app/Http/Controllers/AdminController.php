<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\KategoriPerangkat;
use App\Models\Perangkat;
use App\Models\Peminjaman;
use App\Models\Dokumen;
use App\Models\ArtikelKms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function usersIndex(Request $request)
    {
        $totalUsers = User::count();
        $aktifCount = User::where('status_akun', 'aktif')->count();
        $nonaktifCount = User::where('status_akun', 'nonaktif')->count();

        $query = User::query();

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('nama', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('nim_nip', 'like', "%{$q}%")
                    ->orWhere('username', 'like', "%{$q}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('status_akun', $request->status);
        }

        $users = $query->orderBy('role')->orderBy('nama')->paginate(12)->withQueryString();

        return view('admin.users', compact('users', 'totalUsers', 'aktifCount', 'nonaktifCount'));
    }

    public function usersStore(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'username' => ['nullable', 'string', 'max:80', 'unique:users,username'],
            'nim_nip' => ['required', 'string', 'max:30', 'unique:users,nim_nip'],
            'prodi_unit' => ['required', 'string', 'max:100'],
            'no_telepon' => ['nullable', 'string', 'max:25'],
            'role' => ['required', Rule::in(['mahasiswa', 'petugas', 'kepala_lab', 'admin'])],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $baseUsername = ($validated['username'] ?? null) ?: explode('@', $validated['email'])[0];
        if (User::where('username', $baseUsername)->exists()) {
            $baseUsername .= '_' . substr(preg_replace('/\W+/', '', $validated['nim_nip']) ?: (string) random_int(100, 999), -4);
        }

        $user = User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'username' => $baseUsername,
            'nim_nip' => $validated['nim_nip'],
            'prodi_unit' => $validated['prodi_unit'],
            'no_telepon' => $validated['no_telepon'] ?? null,
            'role' => $validated['role'],
            'status_akun' => 'aktif',
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Akun pengguna {$user->nama} ({$user->role_label}) berhasil ditambahkan.");
    }

    public function usersUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id_user, 'id_user')],
            'nim_nip' => ['required', 'string', 'max:30', Rule::unique('users', 'nim_nip')->ignore($user->id_user, 'id_user')],
            'prodi_unit' => ['required', 'string', 'max:100'],
            'no_telepon' => ['nullable', 'string', 'max:25'],
            'role' => ['required', Rule::in(['mahasiswa', 'petugas', 'kepala_lab', 'admin'])],
            'status_akun' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        if ($user->id_user === Auth::id() && $validated['status_akun'] === 'nonaktif') {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Admin yang sedang Anda gunakan.');
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', "Data akun {$user->nama} berhasil diperbarui.");
    }

    public function usersToggleStatus($id)
    {
        $user = User::findOrFail($id);
        if ($user->id_user === Auth::id()) {
            return back()->with('error', 'Tidak dapat menonaktifkan akun sendiri.');
        }

        $newStatus = $user->status_akun === 'aktif' ? 'nonaktif' : 'aktif';
        $user->update(['status_akun' => $newStatus]);

        return back()->with('success', "Status akun {$user->nama} berhasil diubah menjadi " . strtoupper($newStatus) . ". Data historis transaksi tetap terjaga.");
    }

    public function usersResetPassword(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'password_baru' => ['required', 'string', 'min:8'],
        ]);

        $user->update([
            'password' => Hash::make($validated['password_baru']),
        ]);

        return back()->with('success', "Kata sandi untuk akun {$user->nama} ({$user->email}) berhasil diatur ulang secara aman menggunakan hashing Bcrypt.");
    }

    public function rbacMatrix()
    {
        $roleCounts = [
            'mahasiswa' => User::where('role', 'mahasiswa')->count(),
            'petugas' => User::where('role', 'petugas')->count(),
            'kepala_lab' => User::where('role', 'kepala_lab')->count(),
            'admin' => User::where('role', 'admin')->count(),
        ];

        return view('admin.rbac', compact('roleCounts'));
    }

    public function kategoriIndex()
    {
        $kategoriList = KategoriPerangkat::withCount([
            'perangkat',
            'perangkat as tersedia_count' => fn($q) => $q->where('status_ketersediaan', 'tersedia'),
            'perangkat as dipinjam_count' => fn($q) => $q->where('status_ketersediaan', 'dipinjam'),
            'perangkat as perbaikan_count' => fn($q) => $q->where('status_ketersediaan', 'dalam_perbaikan'),
        ])->orderBy('id_kategori')->get();

        return view('admin.kategori', compact('kategoriList'));
    }

    public function kategoriStore(Request $request)
    {
        $validated = $request->validate([
            'kode_kategori' => ['required', 'string', 'max:20', 'unique:kategori_perangkat,kode_kategori'],
            'nama_kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'ikon' => ['nullable', 'string', 'max:50'],
        ]);

        $kat = KategoriPerangkat::create([
            'kode_kategori' => strtoupper($validated['kode_kategori']),
            'nama_kategori' => $validated['nama_kategori'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'ikon' => ($validated['ikon'] ?? null) ?: 'monitor',
        ]);

        return back()->with('success', "Kategori perangkat {$kat->nama_kategori} ({$kat->kode_kategori}) berhasil ditambahkan.");
    }

    public function kategoriUpdate(Request $request, $id)
    {
        $kat = KategoriPerangkat::findOrFail($id);

        $validated = $request->validate([
            'kode_kategori' => ['required', 'string', 'max:20', Rule::unique('kategori_perangkat', 'kode_kategori')->ignore($kat->id_kategori, 'id_kategori')],
            'nama_kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'ikon' => ['nullable', 'string', 'max:50'],
        ]);

        $kat->update($validated);

        return back()->with('success', "Kategori perangkat {$kat->nama_kategori} berhasil diperbarui.");
    }

    public function kategoriDestroy($id)
    {
        $kat = KategoriPerangkat::withCount('perangkat')->findOrFail($id);
        if ($kat->perangkat_count > 0) {
            return back()->with('error', "Kategori {$kat->nama_kategori} tidak dapat dihapus karena masih digunakan oleh {$kat->perangkat_count} unit perangkat fisik.");
        }

        $nama = $kat->nama_kategori;
        $kat->delete();

        return back()->with('success', "Kategori {$nama} berhasil dihapus.");
    }

    public function pengaturan()
    {
        $stats = [
            'users' => User::count(),
            'kategori' => KategoriPerangkat::count(),
            'perangkat' => Perangkat::count(),
            'peminjaman' => Peminjaman::count(),
            'dokumen' => Dokumen::count(),
            'artikel' => ArtikelKms::count(),
        ];

        return view('admin.pengaturan', compact('stats'));
    }
}
