@extends('layouts.app')

@section('title', 'Data Inventaris Perangkat Laboratorium')

@section('breadcrumb')
    <span class="text-slate-800 font-semibold">Inventaris Perangkat Laboratorium</span>
@endsection

@section('content')
@php $isPetugas = auth()->user()->role === 'petugas'; @endphp
<div class="space-y-6">
    <!-- Header Banner -->
    <div class="banner-lab rounded-2xl p-6 border border-blue-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shrink-0 shadow-md">
                <i data-lucide="database" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Data Inventaris Perangkat Laboratorium</h1>
                <p class="text-xs text-slate-600 mt-0.5">
                    Kelola data perangkat fisik laboratorium secara terstruktur. Setiap 1 baris record mewakili 1 unit fisik dengan Kode Inventaris unik.
                </p>
            </div>
        </div>
        @if($isPetugas)
            <a href="{{ route('inventaris.create') }}"
               class="px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold flex items-center gap-2 shadow-md shadow-blue-600/20 shrink-0 transition">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah Unit Perangkat
            </a>
        @endif
    </div>

    <!-- 4 KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('inventaris.index') }}" class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs flex items-center gap-4 hover:border-blue-400 transition">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <i data-lucide="monitor" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500">Total Perangkat</p>
                <p class="text-2xl font-extrabold text-slate-900">{{ $totalPerangkat }}</p>
                <p class="text-[11px] text-slate-500">100% Unit Fisik Aktif</p>
            </div>
        </a>

        <a href="{{ route('inventaris.index', ['status' => 'tersedia']) }}" class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs flex items-center gap-4 hover:border-emerald-400 transition">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <i data-lucide="check-circle-2" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500">Tersedia</p>
                <p class="text-2xl font-extrabold text-slate-900">{{ $tersediaCount }}</p>
                <p class="text-[11px] font-semibold text-emerald-600">
                    ({{ $totalPerangkat > 0 ? round(($tersediaCount / $totalPerangkat) * 100, 1) : 0 }}%)
                </p>
            </div>
        </a>

        <a href="{{ route('inventaris.index', ['status' => 'dipinjam']) }}" class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs flex items-center gap-4 hover:border-purple-400 transition">
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                <i data-lucide="arrow-left-right" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500">Dipinjam</p>
                <p class="text-2xl font-extrabold text-slate-900">{{ $dipinjamCount }}</p>
                <p class="text-[11px] font-semibold text-purple-600">
                    ({{ $totalPerangkat > 0 ? round(($dipinjamCount / $totalPerangkat) * 100, 1) : 0 }}%)
                </p>
            </div>
        </a>

        <a href="{{ route('inventaris.index', ['status' => 'dalam_perbaikan']) }}" class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs flex items-center gap-4 hover:border-amber-400 transition">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <i data-lucide="wrench" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500">Dalam Perbaikan</p>
                <p class="text-2xl font-extrabold text-slate-900">{{ $perbaikanCount }}</p>
                <p class="text-[11px] font-semibold text-amber-600">
                    ({{ $totalPerangkat > 0 ? round(($perbaikanCount / $totalPerangkat) * 100, 1) : 0 }}%)
                </p>
            </div>
        </a>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                <i data-lucide="list-filter" class="w-4 h-4 text-blue-600"></i> Daftar Inventaris Unit Perangkat
            </h2>
            <span class="text-xs text-slate-500">Menampilkan {{ $perangkatList->firstItem() ?? 0 }}–{{ $perangkatList->lastItem() ?? 0 }} dari {{ $perangkatList->total() }} unit fisik</span>
        </div>

        <!-- Filter & Search Form -->
        <form action="{{ route('inventaris.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5">
            <div class="lg:col-span-3 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Cari kode inventaris, nama, merk..."
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
            </div>

            <div class="lg:col-span-2">
                <select name="kategori" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id_kategori }}" {{ request('kategori') == $kat->id_kategori ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <select name="lokasi" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
                    <option value="">Semua Lokasi Lab</option>
                    @foreach($lokasiList as $lok)
                        <option value="{{ $lok }}" {{ request('lokasi') === $lok ? 'selected' : '' }}>{{ $lok }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <select name="kondisi" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
                    <option value="">Semua Kondisi</option>
                    <option value="baik" {{ request('kondisi') === 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak_ringan" {{ request('kondisi') === 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                    <option value="rusak_berat" {{ request('kondisi') === 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                </select>
            </div>

            <div class="lg:col-span-2">
                <select name="status" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
                    <option value="">Semua Status Aktif</option>
                    <option value="tersedia" {{ request('status') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="dipinjam" {{ request('status') === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="dalam_perbaikan" {{ request('status') === 'dalam_perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="lg:col-span-1 flex items-center gap-1.5">
                <a href="{{ route('inventaris.index') }}" class="w-full py-2 px-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-600 flex items-center justify-center gap-1" title="Reset Filter">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> Reset
                </a>
            </div>
        </form>

        <!-- Data Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/90 text-[11px] font-bold uppercase text-slate-500">
                        <th class="py-3 px-3">Kode Inventaris</th>
                        <th class="py-3 px-3">Nama Perangkat Fisik</th>
                        <th class="py-3 px-3">Kategori</th>
                        <th class="py-3 px-3">Kondisi</th>
                        <th class="py-3 px-3">Status Ketersediaan</th>
                        <th class="py-3 px-3">Lokasi</th>
                        <th class="py-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($perangkatList as $item)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3 px-3 font-extrabold text-slate-900">{{ $item->kode_inventaris }}</td>
                            <td class="py-3 px-3">
                                <a href="{{ route('inventaris.show', $item->id_perangkat) }}" class="font-bold text-slate-800 hover:text-blue-600">
                                    {{ $item->nama_perangkat }}
                                </a>
                                <p class="text-[11px] text-slate-400">{{ $item->merk_tipe ?: 'Unit Standar Lab' }} • Pengadaan {{ $item->tahun_pengadaan }}</p>
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-0.5 rounded-md bg-blue-50 text-blue-700 font-semibold text-[11px]">
                                    {{ $item->kategori->nama_kategori ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold
                                    {{ $item->kondisi === 'baik' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($item->kondisi === 'rusak_ringan' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-rose-50 text-rose-700 border border-rose-200') }}">
                                    {{ $item->kondisi_label }}
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold
                                    {{ $item->status_ketersediaan === 'tersedia' ? 'bg-emerald-100 text-emerald-800' : ($item->status_ketersediaan === 'dipinjam' ? 'bg-purple-100 text-purple-800' : ($item->status_ketersediaan === 'dalam_perbaikan' ? 'bg-amber-100 text-amber-800' : 'bg-slate-200 text-slate-700')) }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $item->status_ketersediaan === 'tersedia' ? 'bg-emerald-600' : ($item->status_ketersediaan === 'dipinjam' ? 'bg-purple-600' : 'bg-amber-600') }}"></span>
                                    {{ $item->status_label }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-slate-600 font-medium">
                                <span class="inline-flex items-center gap-1">
                                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-400"></i> {{ $item->lokasi }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('inventaris.show', $item->id_perangkat) }}"
                                       class="p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100" title="Detail & Riwayat">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>
                                    @if($isPetugas)
                                        <a href="{{ route('inventaris.edit', $item->id_perangkat) }}"
                                           class="p-1.5 rounded-lg border border-blue-200 text-blue-600 hover:bg-blue-50" title="Edit Perangkat">
                                            <i data-lucide="pencil" class="w-4 h-4"></i>
                                        </a>
                                        @if($item->status_ketersediaan !== 'dipinjam')
                                            <button type="button"
                                                    @click="openConfirm('Hapus / Nonaktifkan Perangkat', 'Apakah Anda yakin ingin menghapus atau menonaktifkan perangkat {{ $item->kode_inventaris }} ({{ $item->nama_perangkat }})? Jika perangkat sudah memiliki riwayat transaksi, sistem akan menonaktifkannya agar data historis tetap utuh.', '{{ route('inventaris.destroy', $item->id_perangkat) }}', 'DELETE', 'Ya, Proses', 'bg-rose-600 hover:bg-rose-700')"
                                                    class="p-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50" title="Hapus / Nonaktifkan">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                Tidak ada data perangkat yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-2">
            {{ $perangkatList->links() }}
        </div>
    </div>
</div>
@endsection
