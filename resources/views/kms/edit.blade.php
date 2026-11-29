@extends('layouts.app')

@section('title', 'Edit Artikel KMS - ' . $artikel->kode_artikel)

@section('breadcrumb')
    <a href="{{ route('kms.index') }}" class="hover:text-blue-600">Knowledge Base (KMS)</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
    <span class="text-slate-800 font-semibold">Edit {{ $artikel->kode_artikel }}</span>
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="banner-lab rounded-2xl p-6 border border-blue-200 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shadow-md">
                <i data-lucide="pencil" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Edit Artikel KMS — {{ $artikel->kode_artikel }}</h1>
                <p class="text-xs text-slate-600 mt-0.5">Perbarui isi SOP, panduan perangkat, atau langkah troubleshooting.</p>
            </div>
        </div>
        <a href="{{ route('kms.show', $artikel->id_artikel) }}" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700">← Batal</a>
    </div>

    <form action="{{ route('kms.update', $artikel->id_artikel) }}" method="POST" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Artikel / Panduan *</label>
                <input type="text" name="judul_artikel" value="{{ old('judul_artikel', $artikel->judul_artikel) }}" required
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Pengetahuan *</label>
                <select name="kategori_artikel" required class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300">
                    @foreach($daftarKategori as $k => $v)
                        <option value="{{ $k }}" {{ old('kategori_artikel', $artikel->kategori_artikel) === $k ? 'selected' : '' }}>{{ $v }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tag Kategori Perangkat Terkait</label>
                <input type="text" name="tag_perangkat" value="{{ old('tag_perangkat', $artikel->tag_perangkat) }}"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Status Publikasi *</label>
                <select name="status_publikasi" required class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300">
                    <option value="dipublikasikan" {{ $artikel->status_publikasi === 'dipublikasikan' ? 'selected' : '' }}>Dipublikasikan</option>
                    <option value="draft" {{ $artikel->status_publikasi === 'draft' ? 'selected' : '' }}>Draft Internal</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Publikasi *</label>
                <input type="date" name="tanggal_publikasi" value="{{ old('tanggal_publikasi', $artikel->tanggal_publikasi->format('Y-m-d')) }}" required
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan Artikel *</label>
                <textarea name="ringkasan" rows="2" required class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300">{{ old('ringkasan', $artikel->ringkasan) }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Isi Lengkap Panduan *</label>
                <textarea name="isi_artikel" rows="10" required class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300">{{ old('isi_artikel', $artikel->isi_artikel) }}</textarea>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-3 border-t border-slate-200">
            <a href="{{ route('kms.show', $artikel->id_artikel) }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
