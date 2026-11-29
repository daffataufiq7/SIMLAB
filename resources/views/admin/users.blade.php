@extends('layouts.app')

@section('title', 'Manajemen Pengguna Sistem')

@section('breadcrumb')
    <span class="text-slate-800 font-semibold">Administrasi &gt; Manajemen Pengguna</span>
@endsection

@section('content')
<div class="space-y-6"
     x-data="{
         showAddModal: false,
         editUser: null,
         resetUser: null
     }">

    <!-- Banner -->
    <div class="banner-lab rounded-2xl p-6 border border-blue-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shrink-0 shadow-md">
                <i data-lucide="users" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Manajemen Akun Pengguna SIMLAB</h1>
                <p class="text-xs text-slate-600 mt-0.5">
                    Kelola akun Mahasiswa, Petugas Laboratorium, Kepala Laboratorium, dan Admin Sistem beserta status aktivasi &amp; pengaturan ulang password.
                </p>
            </div>
        </div>
        <button type="button" @click="showAddModal = true"
                class="px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold flex items-center gap-2 shadow-md shadow-blue-600/20 shrink-0">
            <i data-lucide="user-plus" class="w-4 h-4"></i> Tambah Pengguna Baru
        </button>
    </div>

    <!-- 3 Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <i data-lucide="users" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500">Total Akun Terdaftar</p>
                <p class="text-2xl font-extrabold text-slate-900">{{ $totalUsers }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <i data-lucide="user-check" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500">Akun Aktif</p>
                <p class="text-2xl font-extrabold text-emerald-700">{{ $aktifCount }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <i data-lucide="user-x" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500">Akun Nonaktif</p>
                <p class="text-2xl font-extrabold text-rose-700">{{ $nonaktifCount }}</p>
            </div>
        </div>
    </div>

    <!-- Filter & Users Table -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
        <form action="{{ route('admin.users.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-5 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama pengguna, email, atau NIM/NIP..."
                       class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border border-slate-200">
            </div>
            <div class="sm:col-span-3">
                <select name="role" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                    <option value="">Semua Role</option>
                    <option value="mahasiswa" {{ request('role') === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa / Pengguna Lab</option>
                    <option value="petugas" {{ request('role') === 'petugas' ? 'selected' : '' }}>Petugas Laboratorium</option>
                    <option value="kepala_lab" {{ request('role') === 'kepala_lab' ? 'selected' : '' }}>Kepala Laboratorium</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin Sistem</option>
                </select>
            </div>
            <div class="sm:col-span-3">
                <select name="status" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                    <option value="">Semua Status Akun</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="sm:col-span-1">
                <a href="{{ route('admin.users.index') }}" class="w-full h-full py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-600 flex items-center justify-center">
                    Reset
                </a>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase text-slate-500">
                        <th class="py-3 px-3">Nama & Email</th>
                        <th class="py-3 px-3">NIM / NIP</th>
                        <th class="py-3 px-3">Prodi / Unit</th>
                        <th class="py-3 px-3">Role Akses</th>
                        <th class="py-3 px-3">Status Akun</th>
                        <th class="py-3 px-3 text-right">Aksi Administrasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-3">
                                <p class="font-bold text-slate-900">{{ $u->nama }}</p>
                                <p class="text-[11px] text-slate-500">{{ $u->email }}</p>
                            </td>
                            <td class="py-3 px-3 font-semibold text-slate-800">{{ $u->nim_nip ?? '-' }}</td>
                            <td class="py-3 px-3 text-slate-600">{{ $u->prodi_unit }}</td>
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold
                                    {{ $u->role === 'admin' ? 'bg-amber-100 text-amber-800' : ($u->role === 'kepala_lab' ? 'bg-purple-100 text-purple-800' : ($u->role === 'petugas' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800')) }}">
                                    {{ $u->role_label }}
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $u->status_akun === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ ucfirst($u->status_akun) }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button"
                                            @click="editUser = {
                                                id: {{ $u->id_user }},
                                                nama: '{{ addslashes($u->nama) }}',
                                                email: '{{ addslashes($u->email) }}',
                                                nim_nip: '{{ addslashes((string) $u->nim_nip) }}',
                                                prodi_unit: '{{ addslashes($u->prodi_unit) }}',
                                                no_telepon: '{{ addslashes((string) $u->no_telepon) }}',
                                                role: '{{ $u->role }}',
                                                status_akun: '{{ $u->status_akun }}'
                                            }"
                                            class="px-2.5 py-1 rounded-lg border border-blue-200 text-blue-600 hover:bg-blue-50 font-bold text-[11px]">
                                        Edit
                                    </button>
                                    <button type="button"
                                            @click="resetUser = { id: {{ $u->id_user }}, nama: '{{ addslashes($u->nama) }}', email: '{{ addslashes($u->email) }}' }"
                                            class="px-2.5 py-1 rounded-lg border border-amber-200 text-amber-700 hover:bg-amber-50 font-bold text-[11px]">
                                        Reset Sandi
                                    </button>
                                    @if($u->id_user !== auth()->id())
                                        <form action="{{ route('admin.users.toggle', $u->id_user) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                    class="px-2.5 py-1 rounded-lg border {{ $u->status_akun === 'aktif' ? 'border-rose-200 text-rose-600 hover:bg-rose-50' : 'border-emerald-200 text-emerald-600 hover:bg-emerald-50' }} font-bold text-[11px]">
                                                {{ $u->status_akun === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">Tidak ada akun pengguna yang ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-2">
            {{ $users->links() }}
        </div>
    </div>

    <!-- Modal Tambah Pengguna -->
    <div x-show="showAddModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.outside="showAddModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-900">Tambah Akun Pengguna Baru</h3>
                <button @click="showAddModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-3.5">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap *</label>
                        <input type="text" name="nama" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">NIM / NIP *</label>
                        <input type="text" name="nim_nip" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Role Pengguna *</label>
                        <select name="role" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                            <option value="mahasiswa">Mahasiswa / Pengguna Lab</option>
                            <option value="petugas">Petugas Laboratorium</option>
                            <option value="kepala_lab">Kepala Laboratorium</option>
                            <option value="admin">Admin Sistem</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email *</label>
                        <input type="email" name="email" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">No. Telepon</label>
                        <input type="text" name="no_telepon" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Prodi / Unit Kerja *</label>
                        <input type="text" name="prodi_unit" value="Teknologi Informasi" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Password Awal (Min. 8 Karakter) *</label>
                        <input type="password" name="password" required minlength="8" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showAddModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 text-white text-xs font-bold">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Pengguna -->
    <div x-show="editUser !== null" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <template x-if="editUser">
            <div @click.outside="editUser = null" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-slate-900" x-text="'Edit Pengguna — ' + editUser.nama"></h3>
                    <button @click="editUser = null" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
                </div>
                <form :action="'/admin/pengguna/' + editUser.id" method="POST" class="space-y-3.5">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-2 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap *</label>
                            <input type="text" name="nama" x-model="editUser.nama" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">NIM / NIP *</label>
                            <input type="text" name="nim_nip" x-model="editUser.nim_nip" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Email *</label>
                            <input type="email" name="email" x-model="editUser.email" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Role *</label>
                            <select name="role" x-model="editUser.role" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                                <option value="mahasiswa">Mahasiswa / Pengguna Lab</option>
                                <option value="petugas">Petugas Laboratorium</option>
                                <option value="kepala_lab">Kepala Laboratorium</option>
                                <option value="admin">Admin Sistem</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Status Akun *</label>
                            <select name="status_akun" x-model="editUser.status_akun" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Prodi / Unit *</label>
                            <input type="text" name="prodi_unit" x-model="editUser.prodi_unit" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">No. Telepon</label>
                            <input type="text" name="no_telepon" x-model="editUser.no_telepon" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="editUser = null" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 text-white text-xs font-bold">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </template>
    </div>

    <!-- Modal Reset Password Aman -->
    <div x-show="resetUser !== null" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <template x-if="resetUser">
            <div @click.outside="resetUser = null" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
                <h3 class="text-base font-bold text-slate-900" x-text="'Atur Ulang Password — ' + resetUser.nama"></h3>
                <p class="text-xs text-slate-500">Password baru akan disimpan menggunakan hashing Bcrypt.</p>
                <form :action="'/admin/pengguna/' + resetUser.id + '/reset-password'" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Baru (Min. 8 Karakter) *</label>
                        <input type="password" name="password_baru" required minlength="8" placeholder="Masukkan password baru..."
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300">
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="resetUser = null" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold">Reset Password</button>
                    </div>
                </form>
            </div>
        </template>
    </div>
</div>
@endsection
