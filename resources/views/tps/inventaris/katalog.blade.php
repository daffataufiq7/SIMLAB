@extends('layouts.app')

@section('title', 'Katalog Perangkat Laboratorium')

@section('breadcrumb')
    <span class="text-slate-800 font-semibold">Katalog & Ketersediaan Perangkat Laboratorium</span>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header Banner -->
    <div class="banner-lab rounded-2xl p-6 border border-blue-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shrink-0 shadow-md">
                <i data-lucide="monitor" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Katalog Perangkat Laboratorium Komputer</h1>
                <p class="text-xs text-slate-600 mt-0.5">
                    Periksa kondisi dan ketersediaan perangkat fisik laboratorium. Pilih perangkat berstatus <strong>Tersedia</strong> untuk mengajukan peminjaman.
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <span class="px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold">
                {{ $totalTersedia }} Tersedia
            </span>
            <span class="px-3 py-1.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 text-xs font-bold">
                {{ $totalDipinjam }} Dipinjam
            </span>
            <a href="{{ route('peminjaman.create') }}" class="px-4 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-sm">
                <i data-lucide="calendar-plus" class="w-4 h-4"></i> Form Peminjaman Multi-Unit
            </a>
        </div>
    </div>

    <!-- Category Pills -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1">
        <a href="{{ route('katalog.index') }}"
           class="px-3.5 py-2 rounded-xl text-xs font-bold shrink-0 border transition {{ !request('kategori') ? 'bg-[#2563EB] text-white border-blue-600 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
            Semua Kategori
        </a>
        @foreach($kategoriList as $kat)
            <a href="{{ route('katalog.index', ['kategori' => $kat->id_kategori]) }}"
               class="px-3.5 py-2 rounded-xl text-xs font-bold shrink-0 border transition flex items-center gap-2 {{ request('kategori') == $kat->id_kategori ? 'bg-[#2563EB] text-white border-blue-600 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                <span>{{ $kat->nama_kategori }}</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ request('kategori') == $kat->id_kategori ? 'bg-white/20 text-white' : 'bg-emerald-50 text-emerald-700' }}">
                    {{ $kat->tersedia_count }} tersedia
                </span>
            </a>
        @endforeach
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form action="{{ route('katalog.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            @if(request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif
            <div class="sm:col-span-5 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode inventaris, nama perangkat, merk, atau spesifikasi..."
                       class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
            </div>
            <div class="sm:col-span-3">
                <select name="lokasi" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                    <option value="">Semua Lokasi Lab</option>
                    @foreach($lokasiList as $lok)
                        <option value="{{ $lok }}" {{ request('lokasi') === $lok ? 'selected' : '' }}>{{ $lok }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-3">
                <select name="status" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                    <option value="">Semua Status Ketersediaan</option>
                    <option value="tersedia" {{ request('status') === 'tersedia' ? 'selected' : '' }}>Tersedia (Siap Dipinjam)</option>
                    <option value="dipinjam" {{ request('status') === 'dipinjam' ? 'selected' : '' }}>Sedang Dipinjam</option>
                    <option value="dalam_perbaikan" {{ request('status') === 'dalam_perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                </select>
            </div>
            <div class="sm:col-span-1">
                <a href="{{ route('katalog.index') }}" class="w-full h-full py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-600 flex items-center justify-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Cards Grid (1 card = 1 unit fisik) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @forelse($perangkatList as $unit)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs hover:shadow-md transition flex flex-col justify-between space-y-4">
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-0.5 rounded-md bg-slate-900 text-white text-[11px] font-extrabold">
                            {{ $unit->kode_inventaris }}
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold
                            {{ $unit->status_ketersediaan === 'tersedia' ? 'bg-emerald-100 text-emerald-800' : ($unit->status_ketersediaan === 'dipinjam' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $unit->status_ketersediaan === 'tersedia' ? 'bg-emerald-600' : ($unit->status_ketersediaan === 'dipinjam' ? 'bg-amber-600' : 'bg-rose-600') }}"></span>
                            {{ $unit->status_label }}
                        </span>
                    </div>

                    <div>
                        <span class="text-[11px] font-bold text-blue-600">{{ $unit->kategori->nama_kategori ?? '-' }}</span>
                        <h3 class="text-sm font-extrabold text-slate-900 mt-0.5">
                            <a href="{{ route('inventaris.show', $unit->id_perangkat) }}" class="hover:text-blue-600">
                                {{ $unit->nama_perangkat }}
                            </a>
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $unit->merk_tipe ?: 'Standar Laboratorium' }}</p>
                    </div>

                    <div class="pt-2 border-t border-slate-100 space-y-1 text-xs text-slate-600">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400">Lokasi:</span>
                            <span class="font-semibold text-slate-700">{{ $unit->lokasi }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400">Kondisi Fisik:</span>
                            <span class="font-bold {{ $unit->kondisi === 'baik' ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $unit->kondisi_label }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="pt-2 flex items-center gap-2">
                    <a href="{{ route('inventaris.show', $unit->id_perangkat) }}"
                       class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-600">
                        Detail
                    </a>
                    @if($unit->status_ketersediaan === 'tersedia' && $unit->kondisi === 'baik')
                        <a href="{{ route('peminjaman.create', ['perangkat_id' => $unit->id_perangkat]) }}"
                           class="flex-1 py-2 px-3 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold text-center shadow-2xs transition">
                            Ajukan Peminjaman
                        </a>
                    @else
                        <button disabled class="flex-1 py-2 px-3 rounded-xl bg-slate-100 text-slate-400 text-xs font-bold text-center cursor-not-allowed">
                            Tidak Dapat Dipinjam
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 py-12 text-center text-slate-400">
                Tidak ada unit perangkat yang sesuai kriteria pencarian.
            </div>
        @endforelse
    </div>

    <div>
        {{ $perangkatList->links() }}
    </div>
</div>
@endsection
