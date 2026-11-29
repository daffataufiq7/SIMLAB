@extends('layouts.app')

@section('title', 'Daftar Transaksi Peminjaman')

@section('breadcrumb')
    <span class="text-slate-800 font-semibold">Transaksi Peminjaman & Riwayat Operasional</span>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Banner -->
    <div class="banner-lab rounded-2xl p-6 border border-blue-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shrink-0 shadow-md">
                <i data-lucide="arrow-left-right" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Daftar Transaksi & Riwayat Peminjaman Perangkat</h1>
                <p class="text-xs text-slate-600 mt-0.5">
                    Pantau seluruh aktivitas pengajuan, peminjaman aktif, keterlambatan, serta transaksi yang telah selesai dikembalikan.
                </p>
            </div>
        </div>
        @if(auth()->user()->role === 'petugas')
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('peminjaman.verifikasi') }}" class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 text-xs font-bold hover:bg-slate-50">
                    Verifikasi Pengajuan ({{ $menungguCount }})
                </a>
                <a href="{{ route('peminjaman.create') }}" class="px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-sm">
                    <i data-lucide="plus" class="w-4 h-4"></i> Input Peminjaman
                </a>
            </div>
        @endif
    </div>

    <!-- 5 KPI Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        <a href="{{ route('peminjaman.index') }}" class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
            <p class="text-xs font-semibold text-slate-500">Total Transaksi</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalTransaksi }}</p>
        </a>
        <a href="{{ route('peminjaman.index', ['status' => 'menunggu_verifikasi']) }}" class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
            <p class="text-xs font-semibold text-amber-600">Menunggu Verifikasi</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $menungguCount }}</p>
        </a>
        <a href="{{ route('peminjaman.index', ['status' => 'dipinjam']) }}" class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
            <p class="text-xs font-semibold text-blue-600">Sedang Dipinjam</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $dipinjamCount }}</p>
        </a>
        <a href="{{ route('peminjaman.index', ['status' => 'selesai']) }}" class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
            <p class="text-xs font-semibold text-emerald-600">Selesai Dikembalikan</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $selesaiCount }}</p>
        </a>
        <a href="{{ route('peminjaman.index', ['status' => 'terlambat']) }}" class="bg-white rounded-2xl p-4 border border-rose-200 bg-rose-50/40 shadow-xs">
            <p class="text-xs font-semibold text-rose-600">Terlambat Aktif</p>
            <p class="text-2xl font-extrabold text-rose-700 mt-1">{{ $terlambatCount }}</p>
        </a>
    </div>

    <!-- Filter & Table -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
        <form action="{{ route('peminjaman.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
            <div class="sm:col-span-4 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode transaksi, peminjam, NIM, atau kode perangkat..."
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
            </div>
            <div class="sm:col-span-3">
                <select name="status" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                    <option value="">Semua Status Transaksi</option>
                    <option value="menunggu_verifikasi" {{ request('status') === 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="dipinjam" {{ request('status') === 'dipinjam' ? 'selected' : '' }}>Sedang Dipinjam</option>
                    <option value="terlambat" {{ request('status') === 'terlambat' ? 'selected' : '' }}>Terlambat Pengembalian</option>
                    <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai Dikembalikan</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <input type="date" name="dari" value="{{ request('dari') }}" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
            </div>
            <div class="sm:col-span-2">
                <input type="date" name="sampai" value="{{ request('sampai') }}" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
            </div>
            <div class="sm:col-span-1">
                <a href="{{ route('peminjaman.index') }}" class="w-full h-full py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-600 flex items-center justify-center">
                    Reset
                </a>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase text-slate-500">
                        <th class="py-3 px-3">Kode Transaksi</th>
                        <th class="py-3 px-3">Peminjam</th>
                        <th class="py-3 px-3">Daftar Unit Perangkat</th>
                        <th class="py-3 px-3">Tgl Pinjam</th>
                        <th class="py-3 px-3">Rencana Kembali</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($peminjamanList as $item)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3 px-3 font-extrabold text-slate-900">{{ $item->kode_peminjaman }}</td>
                            <td class="py-3 px-3">
                                <p class="font-bold text-slate-800">{{ $item->peminjam->nama ?? '-' }}</p>
                                <p class="text-[11px] text-slate-400">{{ $item->peminjam->nim_nip ?? '-' }} • {{ $item->keperluan }}</p>
                            </td>
                            <td class="py-3 px-3">
                                @foreach($item->detailPeminjaman as $det)
                                    <span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold text-[11px] mr-1 mb-1">
                                        <strong>{{ $det->perangkat->kode_inventaris ?? '' }}</strong> ({{ $det->perangkat->nama_perangkat ?? '' }})
                                    </span>
                                @endforeach
                            </td>
                            <td class="py-3 px-3 text-slate-600">{{ $item->tanggal_pinjam->format('d M Y') }}</td>
                            <td class="py-3 px-3 text-slate-600">
                                {{ $item->tanggal_rencana_kembali->format('d M Y') }}
                                @if($item->is_terlambat)
                                    <span class="block text-[10px] font-bold text-rose-600">Terlambat {{ $item->hari_terlambat_berjalan }} hari</span>
                                @endif
                            </td>
                            <td class="py-3 px-3">
                                @if($item->is_terlambat)
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800">
                                        ⚠ Terlambat
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold
                                        {{ $item->status_peminjaman === 'selesai' ? 'bg-emerald-100 text-emerald-800' : ($item->status_peminjaman === 'dipinjam' ? 'bg-blue-100 text-blue-800' : ($item->status_peminjaman === 'ditolak' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800')) }}">
                                        {{ $item->status_label }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    @if(auth()->user()->role === 'petugas' && $item->status_peminjaman === 'dipinjam')
                                        <a href="{{ route('pengembalian.index', ['id_peminjaman' => $item->id_peminjaman]) }}"
                                           class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px]">
                                            Pengembalian
                                        </a>
                                    @endif
                                    @if(auth()->user()->role === 'petugas' || (auth()->user()->role === 'mahasiswa' && $item->status_peminjaman === 'menunggu_verifikasi'))
                                        <a href="{{ route('peminjaman.edit', $item->id_peminjaman) }}"
                                           class="px-2.5 py-1 rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-[11px] flex items-center gap-1">
                                            <i data-lucide="edit-2" class="w-3 h-3"></i> Edit
                                        </a>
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
                            <td colspan="7" class="py-10 text-center text-slate-400">Tidak ada data transaksi peminjaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-2">
            {{ $peminjamanList->links() }}
        </div>
    </div>
</div>
@endsection
