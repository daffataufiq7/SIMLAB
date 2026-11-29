@extends('layouts.app')

@section('title', 'Tambah Perangkat Baru')

@section('breadcrumb')
    <a href="{{ route('inventaris.index') }}" class="hover:text-blue-600">Inventaris Perangkat</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
    <span class="text-slate-800 font-semibold">Tambah Unit Perangkat Fisik</span>
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="banner-lab rounded-2xl p-6 border border-blue-200 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shadow-md">
                <i data-lucide="plus-square" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Form Tambah Unit Perangkat Baru (TPS)</h1>
                <p class="text-xs text-slate-600 mt-0.5">Daftarkan 1 unit fisik perangkat laboratorium baru dengan Kode Inventaris unik.</p>
            </div>
        </div>
        <a href="{{ route('inventaris.index') }}" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50">
            ← Kembali
        </a>
    </div>

    <form action="{{ route('inventaris.store') }}" method="POST" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Inventaris Unit Fisik *</label>
                <input type="text" name="kode_inventaris" value="{{ old('kode_inventaris', $suggestedCode) }}" required
                       placeholder="Contoh: INV-PC-021"
                       class="w-full px-3.5 py-2.5 text-sm font-bold rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                <p class="text-[11px] text-slate-400 mt-1">Wajib unik untuk setiap 1 unit fisik perangkat.</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Perangkat *</label>
                <select name="id_kategori" required class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id_kategori }}" {{ old('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>
                            {{ $kat->kode_kategori }} — {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Perangkat *</label>
                <input type="text" name="nama_perangkat" value="{{ old('nama_perangkat') }}" required
                       placeholder="Contoh: PC Workstation Lab A-21"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Merk / Tipe / Seri</label>
                <input type="text" name="merk_tipe" value="{{ old('merk_tipe') }}"
                       placeholder="Contoh: Dell OptiPlex 7010 Core i7"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Lokasi Penempatan Laboratorium *</label>
                <input type="text" name="lokasi" value="{{ old('lokasi', 'Lab. Pemrograman A (R.101)') }}" required
                       list="lokasiOptions"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                <datalist id="lokasiOptions">
                    <option value="Lab. Pemrograman A (R.101)">
                    <option value="Lab. Jaringan Komputer (R.102)">
                    <option value="Lab. Multimedia & RPL (R.201)">
                    <option value="Lab. Sistem Cerdas (R.202)">
                    <option value="Ruang Inventaris Utama">
                </datalist>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tahun Pengadaan *</label>
                <input type="number" name="tahun_pengadaan" value="{{ old('tahun_pengadaan', 2025) }}" min="2015" max="2030" required
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kondisi Fisik Saat Ini *</label>
                <select name="kondisi" required class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                    <option value="baik" {{ old('kondisi', 'baik') === 'baik' ? 'selected' : '' }}>Baik (Normal & Layak Pakai)</option>
                    <option value="rusak_ringan" {{ old('kondisi') === 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan (Perlu Perbaikan)</option>
                    <option value="rusak_berat" {{ old('kondisi') === 'rusak_berat' ? 'selected' : '' }}>Rusak Berat (Tidak Dapat Digunakan)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Status Ketersediaan Awal *</label>
                <select name="status_ketersediaan" required class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                    <option value="tersedia" {{ old('status_ketersediaan', 'tersedia') === 'tersedia' ? 'selected' : '' }}>Tersedia (Dapat Dipinjam)</option>
                    <option value="dalam_perbaikan" {{ old('status_ketersediaan') === 'dalam_perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Spesifikasi Teknis</label>
                <textarea name="spesifikasi" rows="2" placeholder="Masukkan spesifikasi detail perangkat..."
                          class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">{{ old('spesifikasi') }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Keterangan Tambahan</label>
                <textarea name="keterangan" rows="2" placeholder="Catatan inventaris..."
                          class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">{{ old('keterangan') }}</textarea>
            </div>
        </div>

        <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-3">
            <a href="{{ route('inventaris.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                Batal
            </a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-600/20 flex items-center gap-2 transition">
                <i data-lucide="save" class="w-4 h-4"></i> Simpan ke Inventaris TPS
            </button>
        </div>
    </form>
</div>
@endsection
