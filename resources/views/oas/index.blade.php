@extends('layouts.app')

@section('title', 'Modul OAS – Manajemen Dokumen Administrasi')

@section('breadcrumb')
    <span class="text-slate-800 font-semibold">Modul OAS &gt; Manajemen Dokumen</span>
@endsection

@section('content')
@php
    $canManageOas = in_array(auth()->user()->role, ['petugas', 'admin'], true);
    $activeKategori = request('kategori', 'semua');
@endphp
<div class="space-y-6" x-data="{ showUploadModal: false }">
    <!-- Banner -->
    <div class="banner-lab rounded-2xl p-6 border border-blue-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shrink-0 shadow-md">
                <i data-lucide="file-text" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Modul OAS – Manajemen Dokumen Administrasi</h1>
                <p class="text-xs text-slate-600 mt-0.5">
                    Arsip terpusat dokumen administrasi laboratorium, jadwal penggunaan laboratorium, SOP, serta bukti transaksi otomatis dari TPS.
                </p>
            </div>
        </div>
        @if($canManageOas)
            <button type="button" @click="showUploadModal = true"
                    class="px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold flex items-center gap-2 shadow-md shadow-blue-600/20 shrink-0 transition">
                <i data-lucide="upload" class="w-4 h-4"></i> Unggah Dokumen
            </button>
        @endif
    </div>

    <!-- Top Category Summary Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">
        <a href="{{ route('oas.index') }}"
           class="p-3.5 rounded-2xl border transition {{ $activeKategori === 'semua' ? 'bg-blue-50 border-blue-400' : 'bg-white border-slate-200 hover:bg-slate-50' }}">
            <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center mb-2">
                <i data-lucide="folder" class="w-4 h-4"></i>
            </div>
            <p class="text-[11px] font-bold text-slate-600 truncate">Semua Dokumen</p>
            <p class="text-xl font-extrabold text-slate-900">{{ $countsByKategori['semua'] }}</p>
            <p class="text-[10px] text-slate-400">Dokumen</p>
        </a>

        @foreach($daftarKategori as $katKey => $katLabel)
            <a href="{{ route('oas.index', ['kategori' => $katKey]) }}"
               class="p-3.5 rounded-2xl border transition {{ $activeKategori === $katKey ? 'bg-blue-50 border-blue-400' : 'bg-white border-slate-200 hover:bg-slate-50' }}">
                <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center mb-2">
                    <i data-lucide="file-check" class="w-4 h-4"></i>
                </div>
                <p class="text-[11px] font-bold text-slate-600 truncate" title="{{ $katLabel }}">{{ str_replace(['Formulir ', 'Dokumen '], '', $katLabel) }}</p>
                <p class="text-xl font-extrabold text-slate-900">{{ $countsByKategori[$katKey] ?? 0 }}</p>
                <p class="text-[10px] text-slate-400">Dokumen</p>
            </a>
        @endforeach
    </div>

    <!-- Main Grid: Left Category Sidebar (3 cols) & Right Documents Table (9 cols) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Category Sidebar -->
        <div class="lg:col-span-3 bg-white rounded-2xl border border-slate-200 p-4 shadow-xs space-y-2">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400 px-2 pb-1">Kategori Dokumen OAS</h3>
            <a href="{{ route('oas.index') }}"
               class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-bold transition {{ $activeKategori === 'semua' ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                <span class="flex items-center gap-2"><i data-lucide="folder-open" class="w-4 h-4"></i> Semua Dokumen</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] bg-blue-600 text-white">{{ $countsByKategori['semua'] }}</span>
            </a>
            @foreach($daftarKategori as $katKey => $katLabel)
                <a href="{{ route('oas.index', ['kategori' => $katKey]) }}"
                   class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold transition {{ $activeKategori === $katKey ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                    <span class="truncate">{{ $katLabel }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-slate-100 text-slate-700">{{ $countsByKategori[$katKey] ?? 0 }}</span>
                </a>
            @endforeach
        </div>

        <!-- Right Documents Table -->
        <div class="lg:col-span-9 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
            <form action="{{ route('oas.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
                @if($activeKategori !== 'semua')
                    <input type="hidden" name="kategori" value="{{ $activeKategori }}">
                @endif
                <div class="sm:col-span-5 relative">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama dokumen, kode, atau deskripsi..."
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
                </div>
                <div class="sm:col-span-3">
                    <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" onchange="this.form.submit()"
                           class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                </div>
                <div class="sm:col-span-3">
                    <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" onchange="this.form.submit()"
                           class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                </div>
                <div class="sm:col-span-1">
                    <a href="{{ route('oas.index') }}" class="w-full h-full py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-600 flex items-center justify-center">
                        Reset
                    </a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase text-slate-500">
                            <th class="py-3 px-3">Nama & Kode Dokumen</th>
                            <th class="py-3 px-3">Kategori</th>
                            <th class="py-3 px-3">Jenis File</th>
                            <th class="py-3 px-3">Transaksi TPS</th>
                            <th class="py-3 px-3">Tgl Dokumen</th>
                            <th class="py-3 px-3">Penanggung Jawab</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($dokumenList as $dok)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3 px-3">
                                    <div class="flex items-center gap-2.5">
                                        <span class="px-2 py-1 rounded-lg font-extrabold text-[10px]
                                            {{ $dok->tipe_file === 'PDF' ? 'bg-rose-100 text-rose-700' : ($dok->tipe_file === 'XLSX' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700') }}">
                                            {{ $dok->tipe_file }}
                                        </span>
                                        <div>
                                            <a href="{{ route('oas.show', $dok->id_dokumen) }}" class="font-bold text-slate-900 hover:text-blue-600">
                                                {{ $dok->judul_dokumen }}
                                            </a>
                                            <p class="text-[11px] text-slate-400">
                                                {{ $dok->kode_dokumen }} • {{ $dok->nama_file }}
                                                @if($dok->is_otomatis)
                                                    <span class="text-emerald-600 font-semibold">(Otomatis TPS)</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 font-semibold text-[11px]">
                                        {{ $dok->kategori_label }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-slate-600">{{ $dok->tipe_file }} ({{ $dok->ukuran_format }})</td>
                                <td class="py-3 px-3">
                                    @if($dok->peminjaman)
                                        <a href="{{ route('peminjaman.show', $dok->id_peminjaman) }}" class="font-bold text-blue-600 hover:underline">
                                            {{ $dok->peminjaman->kode_peminjaman }}
                                        </a>
                                    @elseif($dok->pemeliharaan)
                                        <span class="font-bold text-amber-700">{{ $dok->pemeliharaan->kode_pemeliharaan }}</span>
                                    @else
                                        <span class="text-slate-400">Umum / Non-Transaksi</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-slate-600">{{ $dok->tanggal_dokumen->format('d M Y') }}</td>
                                <td class="py-3 px-3 font-medium text-slate-700">{{ $dok->pengunggah->nama ?? '-' }}</td>
                                <td class="py-3 px-3 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('oas.show', $dok->id_dokumen) }}"
                                           class="p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100" title="Preview Dokumen">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                        </a>
                                        <a href="{{ route('oas.download', $dok->id_dokumen) }}"
                                           class="p-1.5 rounded-lg border border-blue-200 text-blue-600 hover:bg-blue-50" title="Unduh File">
                                            <i data-lucide="download" class="w-4 h-4"></i>
                                        </a>
                                        @if($canManageOas)
                                            <button type="button"
                                                    @click="openConfirm('Hapus Dokumen OAS', 'Apakah Anda yakin ingin menghapus dokumen {{ $dok->judul_dokumen }} ({{ $dok->kode_dokumen }})?', '{{ route('oas.destroy', $dok->id_dokumen) }}', 'DELETE', 'Ya, Hapus', 'bg-rose-600 hover:bg-rose-700')"
                                                    class="p-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50" title="Hapus">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-slate-400">Tidak ada dokumen administrasi pada filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-2">
                {{ $dokumenList->links() }}
            </div>
        </div>
    </div>

    <!-- Modal Unggah Dokumen OAS -->
    @if($canManageOas)
    <div x-show="showUploadModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.outside="showUploadModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-900">Unggah Dokumen Administrasi Baru (OAS)</h3>
                <button @click="showUploadModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form action="{{ route('oas.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Dokumen *</label>
                    <input type="text" name="judul_dokumen" required placeholder="Contoh: Jadwal Penggunaan Laboratorium Semester Gasal 2026"
                           class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Dokumen *</label>
                        <select name="kategori_dokumen" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                            @foreach($daftarKategori as $k => $v)
                                <option value="{{ $k }}">{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Dokumen *</label>
                        <input type="date" name="tanggal_dokumen" value="{{ now()->format('Y-m-d') }}" required
                               class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kaitkan dengan Transaksi Peminjaman (Opsional)</label>
                    <select name="id_peminjaman" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                        <option value="">-- Tidak Terkait Transaksi Tertentu --</option>
                        @foreach($peminjamanList as $p)
                            <option value="{{ $p->id_peminjaman }}">{{ $p->kode_peminjaman }} — {{ $p->peminjam->nama ?? '-' }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">File Dokumen (PDF, DOCX, XLSX, JPG, PNG • Maks 5 MB) *</label>
                    <input type="file" name="file_dokumen" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" required
                           class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi / Keterangan</label>
                    <textarea name="deskripsi" rows="2" placeholder="Ringkasan isi dokumen..."
                              class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showUploadModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold">Unggah & Simpan</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection
