@extends('layouts.app')

@section('title', 'Pengembalian Perangkat Saya')

@section('breadcrumb')
    <span class="text-slate-800 font-semibold">Pengembalian Perangkat</span>
@endsection

@section('content')
<div class="space-y-6">
    <div class="banner-lab rounded-2xl p-6 border border-blue-200 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shrink-0 shadow-md">
                <i data-lucide="corner-up-left" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Pengembalian Perangkat Laboratorium</h1>
                <p class="text-xs text-slate-600 mt-0.5">
                    Lihat perangkat yang sedang Anda pinjam, sampaikan kesiapan pengembalian kepada petugas, dan pantau bukti pemeriksaan pengembalian.
                </p>
            </div>
        </div>
    </div>

    <!-- Active Borrowed Items -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
        <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
            <i data-lucide="clock" class="w-4 h-4 text-blue-600"></i> Perangkat yang Sedang Dipinjam ({{ $peminjamanAktif->count() }} Transaksi Aktif)
        </h2>

        @forelse($peminjamanAktif as $trx)
            <div class="p-4 rounded-2xl border {{ $trx->is_terlambat ? 'bg-rose-50/40 border-rose-200' : 'bg-slate-50 border-slate-200' }} space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <span class="text-sm font-extrabold text-slate-900">{{ $trx->kode_peminjaman }}</span>
                        <span class="text-xs text-slate-500 ml-2">• {{ $trx->keperluan }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="text-slate-600">Batas Kembali: <strong>{{ $trx->tanggal_rencana_kembali->format('d M Y') }}</strong></span>
                        @if($trx->is_terlambat)
                            <span class="px-2.5 py-0.5 rounded-full bg-rose-600 text-white font-bold text-[11px]">
                                Terlambat {{ $trx->hari_terlambat_berjalan }} Hari
                            </span>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
                    @foreach($trx->detailPeminjaman as $det)
                        <div class="p-3 rounded-xl bg-white border border-slate-200 flex items-center justify-between text-xs">
                            <div>
                                <p class="font-extrabold text-slate-900">{{ $det->perangkat->kode_inventaris ?? '-' }}</p>
                                <p class="text-slate-600">{{ $det->perangkat->nama_perangkat ?? '-' }}</p>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $det->status_item === 'dikembalikan' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $det->status_item_label }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <form action="{{ route('pengembalian.ajukan', $trx->id_peminjaman) }}" method="POST" class="flex flex-col sm:flex-row items-center gap-2 pt-2 border-t border-slate-200/70">
                    @csrf
                    <input type="text" name="catatan_pengembalian" placeholder="Tambahkan pesan kesiapan pengembalian untuk petugas (opsional)..."
                           class="w-full sm:flex-1 px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white">
                    <button type="submit" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold flex items-center justify-center gap-1.5 shrink-0">
                        <i data-lucide="send" class="w-3.5 h-3.5"></i> Ajukan Pemeriksaan Pengembalian ke Petugas
                    </button>
                </form>
            </div>
        @empty
            <div class="py-8 text-center text-xs text-slate-400">
                Tidak ada perangkat yang sedang Anda pinjam saat ini.
            </div>
        @endforelse
    </div>

    <!-- Riwayat Pengembalian Saya -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
        <h2 class="text-base font-bold text-slate-900">Riwayat Unit Perangkat yang Telah Dikembalikan</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase text-slate-500">
                        <th class="py-2.5 px-3">Kode Kembali</th>
                        <th class="py-2.5 px-3">Kode Transaksi</th>
                        <th class="py-2.5 px-3">Unit Perangkat</th>
                        <th class="py-2.5 px-3">Tanggal Kembali</th>
                        <th class="py-2.5 px-3">Kondisi Saat Kembali</th>
                        <th class="py-2.5 px-3">Keterlambatan</th>
                        <th class="py-2.5 px-3">Catatan Petugas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($riwayatKembali as $k)
                        <tr class="hover:bg-slate-50">
                            <td class="py-2.5 px-3 font-extrabold text-slate-900">{{ $k->kode_pengembalian }}</td>
                            <td class="py-2.5 px-3 font-bold text-blue-600">
                                <a href="{{ route('peminjaman.show', $k->detailPeminjaman->id_peminjaman) }}" class="hover:underline">
                                    {{ $k->detailPeminjaman->peminjaman->kode_peminjaman ?? '-' }}
                                </a>
                            </td>
                            <td class="py-2.5 px-3 font-semibold text-slate-800">
                                {{ $k->detailPeminjaman->perangkat->kode_inventaris ?? '-' }} — {{ $k->detailPeminjaman->perangkat->nama_perangkat ?? '-' }}
                            </td>
                            <td class="py-2.5 px-3 text-slate-600">{{ $k->tanggal_kembali->format('d M Y') }}</td>
                            <td class="py-2.5 px-3">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $k->kondisi_kembali === 'baik' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $k->kondisi_kembali_label }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3">
                                {{ $k->keterlambatan_hari > 0 ? $k->keterlambatan_hari . ' Hari' : 'Tepat Waktu' }}
                            </td>
                            <td class="py-2.5 px-3 text-slate-600">{{ $k->catatan_pemeriksaan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Belum ada riwayat pengembalian perangkat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
