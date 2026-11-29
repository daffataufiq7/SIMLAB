@extends('layouts.app')

@section('title', 'Profil Saya')

@section('breadcrumb')
    <span class="text-slate-800 font-semibold">Profil & Keamanan Akun</span>
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-blue-600 text-white font-extrabold text-xl flex items-center justify-center shadow-md">
                {{ strtoupper(substr($user->nama, 0, 2)) }}
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-xl font-extrabold text-slate-900">{{ $user->nama }}</h1>
                    <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                        {{ $user->role_label }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-1">NIM/NIP: <strong>{{ $user->nim_nip ?? '-' }}</strong> • Email: <strong>{{ $user->email }}</strong></p>
                <p class="text-xs text-slate-500">Program Studi / Unit: {{ $user->prodi_unit }}</p>
            </div>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1.5">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Status Akun: {{ ucfirst($user->status_akun) }}
        </span>
    </div>

    <form action="{{ route('profil.update') }}" method="POST" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-6">
        @csrf
        @method('PUT')

        <div>
            <h2 class="text-base font-bold text-slate-900">Informasi Identitas Pengguna</h2>
            <p class="text-xs text-slate-500">Perbarui data profil dan informasi kontak Anda untuk keperluan administrasi laboratorium.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap *</label>
                <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" required
                       class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">NIM / NIP (Terdaftar)</label>
                <input type="text" value="{{ $user->nim_nip }}" disabled
                       class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-200 bg-slate-100 text-slate-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Email</label>
                <input type="email" value="{{ $user->email }}" disabled
                       class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-200 bg-slate-100 text-slate-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Telepon / WhatsApp</label>
                <input type="text" name="no_telepon" value="{{ old('no_telepon', $user->no_telepon) }}"
                       placeholder="0812xxxxxxxx"
                       class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Program Studi / Unit Kerja *</label>
                <input type="text" name="prodi_unit" value="{{ old('prodi_unit', $user->prodi_unit) }}" required
                       class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
            </div>
        </div>

        <div class="pt-4 border-t border-slate-200">
            <h3 class="text-sm font-bold text-slate-900">Ubah Kata Sandi (Opsional)</h3>
            <p class="text-xs text-slate-500 mb-4">Kosongkan apabila Anda tidak ingin mengubah kata sandi saat ini.</p>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Password Saat Ini</label>
                    <input type="password" name="password_lama"
                           class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Password Baru (Min. 8 Karakter)</label>
                    <input type="password" name="password_baru"
                           class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_baru_confirmation"
                           class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm flex items-center gap-2 transition">
                <i data-lucide="save" class="w-4 h-4"></i> Simpan Perubahan Profil
            </button>
        </div>
    </form>
</div>
@endsection
