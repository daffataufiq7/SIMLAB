@extends('layouts.app')

@section('title', 'Dashboard Administrasi Sistem')

@section('content')
<div class="space-y-6">
    <!-- Hero Admin Banner -->
    <div class="banner-lab rounded-2xl p-6 lg:p-7 border border-blue-200 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-2xl bg-[#142B49] text-white flex items-center justify-center shrink-0 shadow-md">
                <i data-lucide="shield-check" class="w-8 h-8 text-blue-300"></i>
            </div>
            <div>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-600/10 text-blue-700 border border-blue-300">
                    Panel Administrasi Sistem &amp; RBAC SIMLAB
                </span>
                <h1 class="text-xl lg:text-2xl font-extrabold text-slate-900 mt-1">
                    Dashboard Admin Sistem — {{ $user->nama }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 mt-0.5">
                    Kelola akun pengguna, pembagian hak akses empat role (RBAC), data master kategori perangkat, basis pengetahuan KMS, serta konfigurasi sistem.
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold flex items-center gap-2 shadow-md shadow-blue-600/20 transition">
                <i data-lucide="user-plus" class="w-4 h-4"></i> Manajemen Pengguna
            </a>
            <a href="{{ route('admin.kategori.index') }}" class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-bold flex items-center gap-2 transition">
                <i data-lucide="boxes" class="w-4 h-4 text-blue-600"></i> Data Master Kategori
            </a>
        </div>
    </div>

    <!-- 4 KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.users.index') }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-blue-400 transition shadow-xs flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Total Akun Pengguna</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $totalUsers }}</p>
                    <p class="text-[11px] font-semibold text-blue-600 mt-0.5">4 Role Terdaftar</p>
                </div>
            </div>
            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
        </a>

        <a href="{{ route('admin.users.index', ['status' => 'aktif']) }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-emerald-400 transition shadow-xs flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <i data-lucide="user-check" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Akun Aktif</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $akunAktif }}</p>
                    <p class="text-[11px] font-semibold text-emerald-600 mt-0.5">{{ $akunNonaktif }} akun nonaktif</p>
                </div>
            </div>
            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
        </a>

        <a href="{{ route('admin.kategori.index') }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-purple-400 transition shadow-xs flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                    <i data-lucide="boxes" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Master Kategori</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $totalKategori }}</p>
                    <p class="text-[11px] font-semibold text-purple-700 mt-0.5">{{ $totalPerangkat }} unit perangkat fisik</p>
                </div>
            </div>
            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
        </a>

        <a href="{{ route('kms.index') }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-amber-400 transition shadow-xs flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <i data-lucide="book-open" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Artikel KMS & Dokumen</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $totalArtikel }}</p>
                    <p class="text-[11px] font-semibold text-amber-700 mt-0.5">{{ $totalDokumen }} dokumen OAS</p>
                </div>
            </div>
            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
        </a>
    </div>

    <!-- Distribusi Pengguna Berdasarkan Role & Ringkasan Data Master -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i data-lucide="shield" class="w-4 h-4 text-blue-600"></i> Distribusi Pengguna Berdasarkan Role
                </h2>
                <a href="{{ route('admin.rbac') }}" class="text-xs font-bold text-blue-600 hover:underline">Matriks RBAC →</a>
            </div>
            <div class="space-y-3">
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-slate-800">1. Mahasiswa / Pengguna Laboratorium</p>
                        <p class="text-[11px] text-slate-500">Pengajuan peminjaman, katalog, riwayat &amp; baca KMS</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-blue-100 text-blue-800">{{ $usersByRole['mahasiswa'] }} Akun</span>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-slate-800">2. Petugas Laboratorium</p>
                        <p class="text-[11px] text-slate-500">Operasional TPS, verifikasi, pengembalian, pemeliharaan, OAS, KMS</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800">{{ $usersByRole['petugas'] }} Akun</span>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-slate-800">3. Kepala Laboratorium</p>
                        <p class="text-[11px] text-slate-500">Dashboard MIS, monitoring eksekutif, DSS &amp; ekspor 7 laporan</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-purple-100 text-purple-800">{{ $usersByRole['kepala_lab'] }} Akun</span>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-slate-800">4. Admin Sistem</p>
                        <p class="text-[11px] text-slate-500">Manajemen akun, reset password, RBAC, data master &amp; konfigurasi</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-amber-100 text-amber-800">{{ $usersByRole['admin'] }} Akun</span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i data-lucide="boxes" class="w-4 h-4 text-blue-600"></i> Ringkasan Data Master Kategori Perangkat
                </h2>
                <a href="{{ route('admin.kategori.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Kelola Kategori →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase text-slate-500">
                            <th class="py-2.5 px-3">Kode</th>
                            <th class="py-2.5 px-3">Nama Kategori</th>
                            <th class="py-2.5 px-3">Deskripsi</th>
                            <th class="py-2.5 px-3 text-right">Jumlah Unit Fisik</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($kategoriSummary as $kat)
                            <tr class="hover:bg-slate-50">
                                <td class="py-2.5 px-3 font-bold text-slate-900">{{ $kat->kode_kategori }}</td>
                                <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $kat->nama_kategori }}</td>
                                <td class="py-2.5 px-3 text-slate-500 truncate max-w-xs">{{ $kat->deskripsi }}</td>
                                <td class="py-2.5 px-3 text-right font-bold text-blue-700">{{ $kat->perangkat_count }} Unit</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
