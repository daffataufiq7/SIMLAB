@extends('layouts.app')

@section('title', 'Verifikasi Pengajuan Peminjaman')

@section('breadcrumb')
    <a href="{{ route('peminjaman.index') }}" class="hover:text-blue-600">Transaksi</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
    <span class="text-slate-800 font-semibold">Verifikasi Pengajuan Peminjaman</span>
@endsection

@section('content')
@php
    $firstItem = $pengajuanList->first();
@endphp
<div class="space-y-6" x-data="{ activeId: {{ $firstItem ? $firstItem->id_peminjaman : 'null' }}, rejectNote: '' }">
    <!-- Banner -->
    <div class="banner-lab rounded-2xl p-6 border border-blue-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shrink-0 shadow-md">
                <i data-lucide="clipboard-check" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Verifikasi Pengajuan Peminjaman</h1>
                <p class="text-xs text-slate-600 mt-0.5">
                    Kelola dan verifikasi permintaan peminjaman perangkat laboratorium. Persetujuan akan otomatis mengubah status perangkat menjadi Dipinjam dan menghasilkan dokumen Bukti Peminjaman pada OAS.
                </p>
            </div>
        </div>
        <a href="{{ route('peminjaman.create') }}" class="px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold flex items-center gap-2 shadow-sm shrink-0">
            <i data-lucide="plus" class="w-4 h-4"></i> Catat Peminjaman Baru
        </a>
    </div>

    <!-- 4 KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('peminjaman.verifikasi', ['status' => 'menunggu_verifikasi']) }}" class="bg-white rounded-2xl p-5 border {{ $statusFilter === 'menunggu_verifikasi' ? 'border-blue-500 ring-2 ring-blue-100' : 'border-slate-200' }} shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <i data-lucide="clock" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500">Menunggu Verifikasi</p>
                <p class="text-2xl font-extrabold text-slate-900">{{ $menungguCount }}</p>
            </div>
        </a>

        <a href="{{ route('peminjaman.verifikasi', ['status' => 'dipinjam']) }}" class="bg-white rounded-2xl p-5 border {{ $statusFilter === 'dipinjam' ? 'border-emerald-500 ring-2 ring-emerald-100' : 'border-slate-200' }} shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <i data-lucide="check-circle-2" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500">Disetujui (Dipinjam/Selesai)</p>
                <p class="text-2xl font-extrabold text-slate-900">{{ $disetujuiCount }}</p>
            </div>
        </a>

        <a href="{{ route('peminjaman.verifikasi', ['status' => 'ditolak']) }}" class="bg-white rounded-2xl p-5 border {{ $statusFilter === 'ditolak' ? 'border-rose-500 ring-2 ring-rose-100' : 'border-slate-200' }} shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <i data-lucide="x-circle" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500">Ditolak</p>
                <p class="text-2xl font-extrabold text-slate-900">{{ $ditolakCount }}</p>
            </div>
        </a>

        <a href="{{ route('peminjaman.verifikasi', ['status' => 'semua']) }}" class="bg-white rounded-2xl p-5 border {{ $statusFilter === 'semua' ? 'border-blue-500 ring-2 ring-blue-100' : 'border-slate-200' }} shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <i data-lucide="calendar" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500">Total Pengajuan (Bulan Ini)</p>
                <p class="text-2xl font-extrabold text-slate-900">{{ $totalBulanIni }}</p>
            </div>
        </a>
    </div>

    <!-- Main Split Layout: Left Table (8 cols) & Right Detail Verification Panel (4 cols) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Table -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <i data-lucide="list-checks" class="w-4 h-4 text-blue-600"></i> Daftar Pengajuan Peminjaman
                </h2>

                <form action="{{ route('peminjaman.verifikasi') }}" method="GET" class="flex items-center gap-2">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, NIM, kode..."
                           class="px-3 py-1.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
                    <select name="status" onchange="this.form.submit()" class="px-3 py-1.5 text-xs rounded-xl border border-slate-200">
                        <option value="menunggu_verifikasi" {{ $statusFilter === 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="semua" {{ $statusFilter === 'semua' ? 'selected' : '' }}>Semua Status</option>
                        <option value="dipinjam" {{ $statusFilter === 'dipinjam' ? 'selected' : '' }}>Sedang Dipinjam</option>
                        <option value="ditolak" {{ $statusFilter === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase text-slate-500">
                            <th class="py-3 px-3">Kode</th>
                            <th class="py-3 px-3">Nama Peminjam</th>
                            <th class="py-3 px-3">Unit Perangkat</th>
                            <th class="py-3 px-3">Periode Peminjaman</th>
                            <th class="py-3 px-3">Keperluan</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($pengajuanList as $item)
                            <tr @click="activeId = {{ $item->id_peminjaman }}"
                                :class="activeId === {{ $item->id_peminjaman }} ? 'bg-blue-50/70' : 'hover:bg-slate-50'"
                                class="cursor-pointer transition">
                                <td class="py-3 px-3 font-extrabold text-slate-900">{{ $item->kode_peminjaman }}</td>
                                <td class="py-3 px-3">
                                    <p class="font-bold text-slate-800">{{ $item->peminjam->nama ?? '-' }}</p>
                                    <p class="text-[11px] text-slate-400">({{ $item->peminjam->nim_nip ?? '-' }})</p>
                                </td>
                                <td class="py-3 px-3">
                                    @foreach($item->detailPeminjaman as $det)
                                        <div class="text-[11px] font-semibold text-slate-700">
                                            • <span class="font-bold text-blue-700">{{ $det->perangkat->kode_inventaris ?? '' }}</span> — {{ $det->perangkat->nama_perangkat ?? '' }}
                                        </div>
                                    @endforeach
                                </td>
                                <td class="py-3 px-3 text-slate-600">
                                    {{ $item->tanggal_pinjam->format('d M Y') }} –<br>{{ $item->tanggal_rencana_kembali->format('d M Y') }}
                                </td>
                                <td class="py-3 px-3 text-slate-700">{{ $item->keperluan }}</td>
                                <td class="py-3 px-3">
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold
                                        {{ $item->status_peminjaman === 'menunggu_verifikasi' ? 'bg-amber-100 text-amber-800' : ($item->status_peminjaman === 'dipinjam' ? 'bg-blue-100 text-blue-800' : ($item->status_peminjaman === 'selesai' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800')) }}">
                                        {{ $item->status_label }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-right" @click.stop>
                                    <div class="inline-flex items-center gap-1.5">
                                        @if($item->status_peminjaman === 'menunggu_verifikasi')
                                            <form action="{{ route('peminjaman.approve', $item->id_peminjaman) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px]">
                                                    ✓ Setujui
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('peminjaman.show', $item->id_peminjaman) }}"
                                           class="px-2.5 py-1 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-700 font-bold text-[11px]">
                                            Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-slate-400">Tidak ada data pengajuan peminjaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-2">
                {{ $pengajuanList->links() }}
            </div>
        </div>

        <!-- Right Detail Pengajuan Inspector Panel -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2 pb-3 border-b border-slate-100">
                <i data-lucide="info" class="w-4 h-4 text-blue-600"></i> Detail Pengajuan &amp; Cek Ketersediaan
            </h3>

            @forelse($pengajuanList as $item)
                <div x-show="activeId === {{ $item->id_peminjaman }}" x-cloak class="space-y-4 pt-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-full bg-blue-600 text-white font-extrabold text-sm flex items-center justify-center">
                                {{ strtoupper(substr($item->peminjam->nama ?? 'M', 0, 2)) }}
                            </div>
                            <div>
                                <p class="text-sm font-extrabold text-slate-900">{{ $item->peminjam->nama ?? '-' }}</p>
                                <p class="text-xs text-slate-500">NIM: {{ $item->peminjam->nim_nip ?? '-' }}</p>
                                <p class="text-[11px] text-slate-400">Prodi: {{ $item->peminjam->prodi_unit ?? '-' }}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">
                            {{ $item->status_label }}
                        </span>
                    </div>

                    <div class="text-xs space-y-2 border-t border-b border-slate-100 py-3">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Kode Transaksi:</span>
                            <span class="font-extrabold text-slate-900">{{ $item->kode_peminjaman }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Tanggal Pengajuan:</span>
                            <span class="font-semibold text-slate-700">{{ $item->tanggal_pengajuan->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Periode Peminjaman:</span>
                            <span class="font-semibold text-slate-700">{{ $item->tanggal_pinjam->format('d M Y') }} – {{ $item->tanggal_rencana_kembali->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Keperluan:</span>
                            <span class="font-semibold text-slate-800">{{ $item->keperluan }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Catatan Peminjam:</span>
                            <p class="mt-0.5 p-2 rounded-lg bg-slate-50 text-slate-700 border border-slate-200/70">
                                {{ $item->catatan_peminjam ?: 'Tidak ada catatan tambahan.' }}
                            </p>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <p class="text-xs font-bold text-slate-800">Daftar Unit Perangkat &amp; Ketersediaan Terkini:</p>
                        @foreach($item->detailPeminjaman as $det)
                            @php $pr = $det->perangkat; @endphp
                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between text-xs">
                                <div>
                                    <p class="font-bold text-slate-900">{{ $pr->kode_inventaris ?? '-' }} — {{ $pr->nama_perangkat ?? '-' }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $pr->lokasi ?? '-' }} • Kondisi: {{ $pr->kondisi_label ?? '-' }}</p>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold
                                    {{ ($pr && $pr->status_ketersediaan === 'tersedia') ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $pr->status_label ?? '-' }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    @if($item->status_peminjaman === 'menunggu_verifikasi')
                        <div class="space-y-3 pt-2">
                            <form action="{{ route('peminjaman.approve', $item->id_peminjaman) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm flex items-center justify-center gap-2 transition">
                                    <i data-lucide="check-circle" class="w-4 h-4"></i> Setujui Pengajuan &amp; Serahkan Perangkat
                                </button>
                            </form>

                            <form action="{{ route('peminjaman.reject', $item->id_peminjaman) }}" method="POST" class="space-y-2 pt-2 border-t border-slate-100">
                                @csrf
                                <input type="text" name="catatan_petugas" required
                                       placeholder="Isi alasan penolakan jika ditolak..."
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-rose-500">
                                <button type="submit"
                                        class="w-full py-2 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold flex items-center justify-center gap-2 transition">
                                    <i data-lucide="x-circle" class="w-4 h-4"></i> Tolak Pengajuan
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('peminjaman.show', $item->id_peminjaman) }}"
                           class="w-full py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold flex items-center justify-center gap-2">
                            Buka Halaman Detail Transaksi →
                        </a>
                    @endif
                </div>
            @empty
                <div class="py-10 text-center text-xs text-slate-400">
                    Pilih salah satu baris pengajuan untuk melihat detail.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
