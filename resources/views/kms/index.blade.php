@extends('layouts.app')

@section('title', 'Pusat Pengetahuan (KMS) SIMLAB')

@section('breadcrumb')
    <span class="text-slate-800 font-semibold">Knowledge Base (KMS) &gt; Pusat Pengetahuan</span>
@endsection

@section('content')
@php $activeKat = request('kategori', 'semua'); @endphp
<div class="space-y-6">
    <!-- Hero KMS Banner -->
    <div class="banner-lab rounded-2xl p-6 lg:p-7 border border-blue-200 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shrink-0 shadow-md">
                <i data-lucide="book-open" class="w-8 h-8"></i>
            </div>
            <div>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-600/10 text-blue-700 border border-blue-300">
                    Knowledge Management System (KMS) SIMLAB
                </span>
                <h1 class="text-xl lg:text-2xl font-extrabold text-slate-900 mt-1">
                    Pusat Pengetahuan &amp; SOP Laboratorium Komputer
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 mt-0.5">
                    Temukan SOP peminjaman, pengembalian, panduan penggunaan perangkat, prosedur pemeliharaan, serta solusi troubleshooting teknis.
                </p>
            </div>
        </div>
        @if($canManage)
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('kms.create') }}"
                   class="px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold flex items-center gap-2 shadow-md shadow-blue-600/20 transition">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i> Tambah Artikel Pengetahuan
                </a>
            </div>
        @endif
    </div>

    <!-- Search & Category Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form action="{{ route('kms.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-7 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Cari judul artikel, SOP, panduan proyektor, troubleshooting komputer..."
                       class="w-full pl-10 pr-4 py-2.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
            </div>
            <div class="sm:col-span-4">
                <select name="kategori" onchange="this.form.submit()" class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200">
                    <option value="semua">Semua Kategori Pengetahuan ({{ $countsByKategori['semua'] }})</option>
                    @foreach($daftarKategori as $k => $v)
                        <option value="{{ $k }}" {{ $activeKat === $k ? 'selected' : '' }}>{{ $v }} ({{ $countsByKategori[$k] ?? 0 }})</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-1">
                <button type="submit" class="w-full h-full py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold">
                    Cari
                </button>
            </div>
        </form>
    </div>

    <!-- 7 Kategori Pengetahuan Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">
        @php
            $icons = [
                'sop_penggunaan_laboratorium' => 'shield-check',
                'sop_peminjaman' => 'clipboard-list',
                'sop_pengembalian' => 'corner-up-left',
                'panduan_penggunaan_perangkat' => 'monitor',
                'troubleshooting' => 'wrench',
                'panduan_pemeliharaan' => 'settings',
                'keselamatan_laboratorium' => 'alert-triangle',
            ];
        @endphp
        @foreach($daftarKategori as $katKey => $katLabel)
            <a href="{{ route('kms.index', ['kategori' => $katKey]) }}"
               class="p-3.5 rounded-2xl border transition flex flex-col justify-between {{ $activeKat === $katKey ? 'bg-blue-600 text-white border-blue-600 shadow-md' : 'bg-white text-slate-800 border-slate-200 hover:border-blue-400' }}">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center mb-2 {{ $activeKat === $katKey ? 'bg-white/20 text-white' : 'bg-blue-50 text-blue-600' }}">
                    <i data-lucide="{{ $icons[$katKey] ?? 'book' }}" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-xs font-extrabold leading-snug">{{ $katLabel }}</p>
                    <p class="text-[11px] mt-1 {{ $activeKat === $katKey ? 'text-blue-100' : 'text-slate-400' }}">
                        {{ $countsByKategori[$katKey] ?? 0 }} Artikel
                    </p>
                </div>
            </a>
        @endforeach
    </div>

    <!-- Main Grid: Left Articles List (8 cols) & Right Popular + SOP Documents (4 cols) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left 8 cols: Daftar Artikel Panduan -->
        <div class="lg:col-span-8 space-y-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <i data-lucide="library" class="w-4 h-4 text-blue-600"></i>
                        {{ $activeKat !== 'semua' ? ($daftarKategori[$activeKat] ?? 'Daftar Artikel') : 'Semua Artikel & Panduan KMS' }}
                    </h2>
                    @if($activeKat !== 'semua')
                        <a href="{{ route('kms.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Tampilkan Semua</a>
                    @endif
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($artikelList as $art)
                        <div class="py-4 first:pt-1 last:pb-1 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1.5 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2.5 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[11px] font-bold">
                                        {{ $art->kategori_label }}
                                    </span>
                                    <span class="text-[11px] text-slate-400">{{ $art->kode_artikel }}</span>
                                    @if($art->tag_perangkat)
                                        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-semibold">
                                            Tag: {{ $art->tag_perangkat }}
                                        </span>
                                    @endif
                                    @if($canManage && $art->status_publikasi === 'draft')
                                        <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-bold">DRAFT</span>
                                    @endif
                                </div>

                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900">
                                    <a href="{{ route('kms.show', $art->id_artikel) }}" class="hover:text-blue-600 transition">
                                        {{ $art->judul_artikel }}
                                    </a>
                                </h3>
                                <p class="text-xs text-slate-600 leading-relaxed line-clamp-2">{{ $art->ringkasan }}</p>

                                <div class="flex flex-wrap items-center gap-3 text-[11px] text-slate-400 pt-1">
                                    <span class="flex items-center gap-1"><i data-lucide="user" class="w-3.5 h-3.5"></i> {{ $art->penulis->nama ?? 'Tim Laboratorium' }}</span>
                                    <span class="flex items-center gap-1"><i data-lucide="calendar" class="w-3.5 h-3.5"></i> {{ $art->tanggal_publikasi->format('d M Y') }}</span>
                                    <span class="flex items-center gap-1"><i data-lucide="eye" class="w-3.5 h-3.5"></i> {{ $art->jumlah_dibaca }} kali dibaca</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-1.5 shrink-0">
                                <a href="{{ route('kms.show', $art->id_artikel) }}"
                                   class="px-3.5 py-2 rounded-xl bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white text-xs font-bold flex items-center gap-1.5 transition">
                                    Baca Panduan <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                </a>
                                @if($canManage)
                                    <a href="{{ route('kms.edit', $art->id_artikel) }}"
                                       class="p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100" title="Edit Artikel">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </a>
                                    <button type="button"
                                            @click="openConfirm('Hapus Artikel KMS', 'Apakah Anda yakin ingin menghapus artikel {{ addslashes($art->judul_artikel) }}?', '{{ route('kms.destroy', $art->id_artikel) }}', 'DELETE', 'Ya, Hapus', 'bg-rose-600 hover:bg-rose-700')"
                                            class="p-2 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50" title="Hapus Artikel">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center text-xs text-slate-400">
                            Tidak ditemukan artikel pengetahuan yang sesuai pencarian Anda.
                        </div>
                    @endforelse
                </div>

                <div class="pt-2">
                    {{ $artikelList->links() }}
                </div>
            </div>
        </div>

        <!-- Right 4 cols: Artikel Paling Banyak Dibaca & Dokumen SOP OAS -->
        <div class="lg:col-span-4 space-y-5">
            <!-- Artikel Terpopuler -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3.5">
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i data-lucide="flame" class="w-4 h-4 text-amber-500"></i> Artikel Paling Banyak Dibaca
                </h3>
                <div class="divide-y divide-slate-100">
                    @foreach($artikelPopuler as $pop)
                        <a href="{{ route('kms.show', $pop->id_artikel) }}" class="block py-2.5 hover:bg-slate-50 px-2 -mx-2 rounded-lg transition">
                            <p class="text-xs font-bold text-slate-800">{{ $pop->judul_artikel }}</p>
                            <div class="flex items-center justify-between text-[11px] text-slate-400 mt-1">
                                <span>{{ $pop->kategori_label }}</span>
                                <span class="font-semibold text-blue-600">{{ $pop->jumlah_dibaca }}x dilihat</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Dokumen SOP Resmi dari OAS -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3.5">
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i data-lucide="file-check-2" class="w-4 h-4 text-blue-600"></i> Unduh Dokumen SOP (Integrasi OAS)
                </h3>
                <div class="space-y-2.5">
                    @forelse($dokumenSop as $sop)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-800 truncate">{{ $sop->judul_dokumen }}</p>
                                <p class="text-[10px] text-slate-400">{{ $sop->tipe_file }} • {{ $sop->ukuran_format }}</p>
                            </div>
                            <a href="{{ route('oas.download', $sop->id_dokumen) }}"
                               class="p-2 rounded-lg bg-white border border-slate-200 text-blue-600 hover:bg-blue-50 shrink-0" title="Unduh SOP">
                                <i data-lucide="download" class="w-4 h-4"></i>
                            </a>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada file dokumen SOP.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
