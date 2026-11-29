@extends('layouts.app')

@section('title', $artikel->judul_artikel . ' — KMS SIMLAB')

@section('breadcrumb')
    <a href="{{ route('kms.index') }}" class="hover:text-blue-600">Knowledge Base (KMS)</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
    <span class="text-slate-800 font-semibold truncate max-w-xs">{{ $artikel->judul_artikel }}</span>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Left 8 cols: Article Full Content -->
    <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-6 lg:p-8 shadow-xs space-y-6">
        <div class="space-y-3 border-b border-slate-200 pb-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 text-xs font-bold">{{ $artikel->kategori_label }}</span>
                    <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-xs font-bold">{{ $artikel->kode_artikel }}</span>
                    @if($artikel->tag_perangkat)
                        <span class="px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 text-xs font-semibold">Perangkat: {{ $artikel->tag_perangkat }}</span>
                    @endif
                </div>

                @if($canManage)
                    <div class="flex items-center gap-2">
                        <a href="{{ route('kms.edit', $artikel->id_artikel) }}"
                           class="px-3 py-1.5 rounded-xl border border-blue-200 text-blue-600 hover:bg-blue-50 text-xs font-bold flex items-center gap-1">
                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i> Edit Artikel
                        </a>
                    </div>
                @endif
            </div>

            <h1 class="text-xl lg:text-2xl font-extrabold text-slate-900 leading-snug">{{ $artikel->judul_artikel }}</h1>

            <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500">
                <span class="flex items-center gap-1.5"><i data-lucide="user-check" class="w-4 h-4 text-blue-600"></i> Penulis: <strong>{{ $artikel->penulis->nama ?? 'Petugas Laboratorium' }}</strong></span>
                <span class="flex items-center gap-1.5"><i data-lucide="calendar" class="w-4 h-4 text-blue-600"></i> Dipublikasikan: <strong>{{ $artikel->tanggal_publikasi->format('d F Y') }}</strong></span>
                <span class="flex items-center gap-1.5"><i data-lucide="eye" class="w-4 h-4 text-blue-600"></i> <strong>{{ $artikel->jumlah_dibaca }}</strong> kali dibaca</span>
            </div>
        </div>

        <!-- Ringkasan Box -->
        <div class="p-4 rounded-xl bg-blue-50/70 border border-blue-200 text-xs sm:text-sm text-slate-800 leading-relaxed">
            <strong class="text-blue-900 block mb-1">Ringkasan Panduan:</strong>
            {{ $artikel->ringkasan }}
        </div>

        <!-- Isi Artikel -->
        <div class="prose prose-slate max-w-none text-sm text-slate-700 leading-relaxed space-y-3 whitespace-pre-line">
{{ $artikel->isi_artikel }}
        </div>

        <div class="pt-6 border-t border-slate-200 flex items-center justify-between">
            <a href="{{ route('kms.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 flex items-center gap-1.5">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Pusat Pengetahuan
            </a>
            @if(auth()->user()->role === 'petugas')
                <a href="{{ route('pemeliharaan.index') }}" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold flex items-center gap-1.5">
                    <i data-lucide="wrench" class="w-4 h-4"></i> Buka Modul Pemeliharaan TPS
                </a>
            @endif
        </div>
    </div>

    <!-- Right 4 cols: Related Articles -->
    <div class="lg:col-span-4 space-y-5">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3.5">
            <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <i data-lucide="book-marked" class="w-4 h-4 text-blue-600"></i> Artikel & Panduan Terkait
            </h3>
            <div class="divide-y divide-slate-100">
                @forelse($artikelTerkait as $rel)
                    <a href="{{ route('kms.show', $rel->id_artikel) }}" class="block py-3 hover:bg-slate-50 px-2 -mx-2 rounded-lg transition">
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-blue-50 text-blue-700">{{ $rel->kategori_label }}</span>
                        <p class="text-xs font-bold text-slate-800 mt-1">{{ $rel->judul_artikel }}</p>
                        <p class="text-[11px] text-slate-500 line-clamp-2 mt-0.5">{{ $rel->ringkasan }}</p>
                    </a>
                @empty
                    <p class="text-xs text-slate-400 py-4">Tidak ada artikel lain dalam kategori ini.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
