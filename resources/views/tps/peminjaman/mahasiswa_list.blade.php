@extends('layouts.app')

@section('title', $judulHalaman)

@section('breadcrumb')
    <span class="text-slate-800 font-semibold">{{ $judulHalaman }}</span>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Banner -->
    <div class="banner-lab rounded-2xl p-6 border border-blue-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shrink-0 shadow-md">
                <i data-lucide="layers" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">{{ $judulHalaman }}</h1>
                <p class="text-xs text-slate-600 mt-0.5">{{ $subJudul }}</p>
            </div>
        </div>
        <a href="{{ route('peminjaman.create') }}" class="px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold flex items-center gap-2 shadow-sm shrink-0">
            <i data-lucide="calendar-plus" class="w-4 h-4"></i> Ajukan Peminjaman Baru
        </a>
    </div>

    <!-- Filter Pills -->
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ url()->current() }}"
           class="px-3.5 py-2 rounded-xl text-xs font-bold border {{ !request('status') ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-200' }}">
            Semua Transaksi
        </a>
        <a href="{{ url()->current() }}?status=menunggu_verifikasi"
           class="px-3.5 py-2 rounded-xl text-xs font-bold border {{ request('status') === 'menunggu_verifikasi' ? 'bg-amber-500 text-white border-amber-500' : 'bg-white text-slate-700 border-slate-200' }}">
            Menunggu Verifikasi
        </a>
        <a href="{{ url()->current() }}?status=dipinjam"
           class="px-3.5 py-2 rounded-xl text-xs font-bold border {{ request('status') === 'dipinjam' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-200' }}">
            Sedang Dipinjam
        </a>
        <a href="{{ url()->current() }}?status=selesai"
           class="px-3.5 py-2 rounded-xl text-xs font-bold border {{ request('status') === 'selesai' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-200' }}">
            Selesai Dikembalikan
        </a>
        <a href="{{ url()->current() }}?status=ditolak"
           class="px-3.5 py-2 rounded-xl text-xs font-bold border {{ request('status') === 'ditolak' ? 'bg-rose-600 text-white border-rose-600' : 'bg-white text-slate-700 border-slate-200' }}">
            Ditolak
        </a>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase text-slate-500">
                        <th class="py-3 px-3">Kode Transaksi</th>
                        <th class="py-3 px-3">Unit Perangkat Dipinjam</th>
                        <th class="py-3 px-3">Keperluan</th>
                        <th class="py-3 px-3">Periode Pinjam</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3">Dokumen OAS</th>
                        <th class="py-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($peminjamanList as $item)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3 px-3 font-extrabold text-slate-900">{{ $item->kode_peminjaman }}</td>
                            <td class="py-3 px-3">
                                @foreach($item->detailPeminjaman as $det)
                                    <div class="font-semibold text-slate-800">
                                        • <span class="text-blue-700 font-bold">{{ $det->perangkat->kode_inventaris ?? '' }}</span> — {{ $det->perangkat->nama_perangkat ?? '' }}
                                    </div>
                                @endforeach
                            </td>
                            <td class="py-3 px-3 text-slate-700">{{ $item->keperluan }}</td>
                            <td class="py-3 px-3 text-slate-600">
                                {{ $item->tanggal_pinjam->format('d M Y') }} – {{ $item->tanggal_rencana_kembali->format('d M Y') }}
                                @if($item->is_terlambat)
                                    <span class="block text-[10px] font-bold text-rose-600">Terlambat {{ $item->hari_terlambat_berjalan }} Hari</span>
                                @endif
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold
                                    {{ $item->status_peminjaman === 'selesai' ? 'bg-emerald-100 text-emerald-800' : ($item->status_peminjaman === 'dipinjam' ? 'bg-blue-100 text-blue-800' : ($item->status_peminjaman === 'ditolak' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800')) }}">
                                    {{ $item->status_label }}
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                @if($item->dokumen->isNotEmpty())
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($item->dokumen as $dok)
                                            <a href="{{ route('oas.download', $dok->id_dokumen) }}"
                                               class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-blue-50 text-blue-700 hover:bg-blue-100 font-bold text-[10px]">
                                                <i data-lucide="file-down" class="w-3 h-3"></i> {{ $dok->kategori_dokumen === 'formulir_peminjaman' ? 'Bukti Pinjam PDF' : 'Bukti Kembali PDF' }}
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-slate-400 text-[11px]">Menunggu Verifikasi</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-right">
                                <div class="inline-flex items-center gap-1.5 justify-end">
                                    @if($item->status_peminjaman === 'menunggu_verifikasi')
                                        <a href="{{ route('peminjaman.edit', $item->id_peminjaman) }}"
                                           class="px-2.5 py-1.5 rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-[11px] inline-flex items-center gap-1">
                                            <i data-lucide="edit-2" class="w-3 h-3"></i> Ubah
                                        </a>
                                    @endif
                                    <a href="{{ route('peminjaman.show', $item->id_peminjaman) }}"
                                       class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-[11px]">
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400">Belum ada transaksi peminjaman pada filter ini.</td>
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
