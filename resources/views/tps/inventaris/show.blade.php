@extends('layouts.app')

@section('title', 'Detail Perangkat - ' . $perangkat->kode_inventaris)

@section('breadcrumb')
    <a href="{{ auth()->user()->role === 'mahasiswa' ? route('katalog.index') : route('inventaris.index') }}" class="hover:text-blue-600">Inventaris / Katalog</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
    <span class="text-slate-800 font-semibold">{{ $perangkat->kode_inventaris }}</span>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Top Info Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 border border-blue-200 flex items-center justify-center shrink-0">
                <i data-lucide="monitor" class="w-7 h-7"></i>
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-md bg-slate-900 text-white text-xs font-extrabold">{{ $perangkat->kode_inventaris }}</span>
                    <span class="px-2.5 py-0.5 rounded-md bg-blue-50 text-blue-700 text-xs font-bold">{{ $perangkat->kategori->nama_kategori ?? '-' }}</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold
                        {{ $perangkat->status_ketersediaan === 'tersedia' ? 'bg-emerald-100 text-emerald-800' : ($perangkat->status_ketersediaan === 'dipinjam' ? 'bg-purple-100 text-purple-800' : 'bg-amber-100 text-amber-800') }}">
                        {{ $perangkat->status_label }}
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold
                        {{ $perangkat->kondisi === 'baik' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                        Kondisi: {{ $perangkat->kondisi_label }}
                    </span>
                </div>
                <h1 class="text-xl font-extrabold text-slate-900 mt-1.5">{{ $perangkat->nama_perangkat }}</h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Merk/Tipe: <strong>{{ $perangkat->merk_tipe ?: '-' }}</strong> • Lokasi: <strong>{{ $perangkat->lokasi }}</strong> • Pengadaan: <strong>{{ $perangkat->tahun_pengadaan }}</strong>
                </p>
                @if($perangkat->spesifikasi)
                    <p class="text-xs text-slate-600 mt-2 bg-slate-50 px-3 py-2 rounded-xl border border-slate-200">
                        <strong>Spesifikasi:</strong> {{ $perangkat->spesifikasi }}
                    </p>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            @if(auth()->user()->role === 'petugas')
                <a href="{{ route('inventaris.edit', $perangkat->id_perangkat) }}"
                   class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold flex items-center gap-1.5">
                    <i data-lucide="pencil" class="w-4 h-4"></i> Edit Perangkat
                </a>
            @elseif($perangkat->status_ketersediaan === 'tersedia' && $perangkat->kondisi === 'baik')
                <a href="{{ route('peminjaman.create', ['perangkat_id' => $perangkat->id_perangkat]) }}"
                   class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold flex items-center gap-1.5">
                    <i data-lucide="calendar-plus" class="w-4 h-4"></i> Ajukan Peminjaman
                </a>
            @endif
        </div>
    </div>

    <!-- History Grid: Riwayat Penggunaan & Riwayat Pemeliharaan -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Riwayat Penggunaan Perangkat -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <i data-lucide="history" class="w-4 h-4 text-blue-600"></i> Riwayat Penggunaan / Peminjaman Unit ({{ $perangkat->detailPeminjaman->count() }})
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase text-slate-500">
                            <th class="py-2.5 px-3">Kode Transaksi</th>
                            <th class="py-2.5 px-3">Peminjam</th>
                            <th class="py-2.5 px-3">Periode Pinjam</th>
                            <th class="py-2.5 px-3">Status Item</th>
                            <th class="py-2.5 px-3">Kondisi Kembali</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($perangkat->detailPeminjaman->sortByDesc('id_detail') as $det)
                            <tr class="hover:bg-slate-50">
                                <td class="py-2.5 px-3 font-bold text-blue-600">
                                    <a href="{{ route('peminjaman.show', $det->id_peminjaman) }}" class="hover:underline">
                                        {{ $det->peminjaman->kode_peminjaman ?? '-' }}
                                    </a>
                                </td>
                                <td class="py-2.5 px-3">
                                    <p class="font-semibold text-slate-800">{{ $det->peminjaman->peminjam->nama ?? '-' }}</p>
                                    <p class="text-[10px] text-slate-400">{{ $det->peminjaman->peminjam->nim_nip ?? '-' }}</p>
                                </td>
                                <td class="py-2.5 px-3 text-slate-600">
                                    {{ $det->peminjaman && $det->peminjaman->tanggal_pinjam ? $det->peminjaman->tanggal_pinjam->format('d/m/Y') : '-' }}
                                </td>
                                <td class="py-2.5 px-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                                        {{ $det->status_item_label }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-3">
                                    @if($det->pengembalian)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $det->pengembalian->kondisi_kembali === 'baik' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                            {{ $det->pengembalian->kondisi_kembali_label }} ({{ $det->pengembalian->tanggal_kembali->format('d/m/Y') }})
                                        </span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400">Belum ada riwayat penggunaan untuk unit perangkat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Riwayat Pemeliharaan Perangkat -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <i data-lucide="wrench" class="w-4 h-4 text-amber-600"></i> Riwayat Kerusakan &amp; Pemeliharaan ({{ $perangkat->pemeliharaan->count() }})
            </h2>
            <div class="space-y-3">
                @forelse($perangkat->pemeliharaan->sortByDesc('id_pemeliharaan') as $mnt)
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold text-slate-900">{{ $mnt->kode_pemeliharaan }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold
                                {{ $mnt->status_pemeliharaan === 'selesai' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $mnt->status_label }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-700"><strong>Kerusakan:</strong> {{ $mnt->deskripsi_kerusakan }}</p>
                        <p class="text-xs text-slate-600"><strong>Tindakan:</strong> {{ $mnt->tindakan_perbaikan ?: '-' }}</p>
                        <div class="flex items-center justify-between text-[11px] text-slate-400 pt-1 border-t border-slate-200/70">
                            <span>Tgl Periksa: {{ $mnt->tanggal_pemeriksaan->format('d/m/Y') }}</span>
                            <span>Petugas: {{ $mnt->petugas->nama ?? '-' }}</span>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-slate-400">
                        Unit perangkat ini belum pernah mengalami kerusakan / pemeliharaan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
