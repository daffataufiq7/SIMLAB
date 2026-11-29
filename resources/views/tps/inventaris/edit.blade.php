@extends('layouts.app')

@section('title', 'Edit Perangkat - ' . $perangkat->kode_inventaris)

@section('breadcrumb')
    <a href="{{ route('inventaris.index') }}" class="hover:text-blue-600">Inventaris Perangkat</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
    <span class="text-slate-800 font-semibold">Edit {{ $perangkat->kode_inventaris }}</span>
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="banner-lab rounded-2xl p-6 border border-blue-200 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shadow-md">
                <i data-lucide="pencil" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Edit Unit Perangkat — {{ $perangkat->kode_inventaris }}</h1>
                <p class="text-xs text-slate-600 mt-0.5">Perbarui informasi inventaris, lokasi, kondisi, atau status perangkat fisik.</p>
            </div>
        </div>
        <a href="{{ route('inventaris.show', $perangkat->id_perangkat) }}" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50">
            ← Detail Perangkat
        </a>
    </div>

    <form action="{{ route('inventaris.update', $perangkat->id_perangkat) }}" method="POST" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Inventaris Unit Fisik *</label>
                <input type="text" name="kode_inventaris" value="{{ old('kode_inventaris', $perangkat->kode_inventaris) }}" required
                       class="w-full px-3.5 py-2.5 text-sm font-bold rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Perangkat *</label>
                <select name="id_kategori" required class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id_kategori }}" {{ old('id_kategori', $perangkat->id_kategori) == $kat->id_kategori ? 'selected' : '' }}>
                            {{ $kat->kode_kategori }} — {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Perangkat *</label>
                <input type="text" name="nama_perangkat" value="{{ old('nama_perangkat', $perangkat->nama_perangkat) }}" required
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Merk / Tipe / Seri</label>
                <input type="text" name="merk_tipe" value="{{ old('merk_tipe', $perangkat->merk_tipe) }}"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Lokasi Penempatan Laboratorium *</label>
                <input type="text" name="lokasi" value="{{ old('lokasi', $perangkat->lokasi) }}" required
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tahun Pengadaan *</label>
                <input type="number" name="tahun_pengadaan" value="{{ old('tahun_pengadaan', $perangkat->tahun_pengadaan) }}" min="2015" max="2030" required
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kondisi Fisik *</label>
                <select name="kondisi" required class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                    <option value="baik" {{ old('kondisi', $perangkat->kondisi) === 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak_ringan" {{ old('kondisi', $perangkat->kondisi) === 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                    <option value="rusak_berat" {{ old('kondisi', $perangkat->kondisi) === 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Status Ketersediaan *</label>
                <select name="status_ketersediaan" required class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                    <option value="tersedia" {{ old('status_ketersediaan', $perangkat->status_ketersediaan) === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="dipinjam" {{ old('status_ketersediaan', $perangkat->status_ketersediaan) === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="dalam_perbaikan" {{ old('status_ketersediaan', $perangkat->status_ketersediaan) === 'dalam_perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                    <option value="nonaktif" {{ old('status_ketersediaan', $perangkat->status_ketersediaan) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Spesifikasi Teknis</label>
                <textarea name="spesifikasi" rows="2"
                          class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">{{ old('spesifikasi', $perangkat->spesifikasi) }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Keterangan Tambahan</label>
                <textarea name="keterangan" rows="2"
                          class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">{{ old('keterangan', $perangkat->keterangan) }}</textarea>
            </div>
        </div>

        <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-3">
            <a href="{{ route('inventaris.show', $perangkat->id_perangkat) }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                Batal
            </a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-600/20 flex items-center gap-2 transition">
                <i data-lucide="save" class="w-4 h-4"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
