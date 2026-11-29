@extends('layouts.app')

@section('title', 'Detail Transaksi Peminjaman - ' . $peminjaman->kode_peminjaman)

@section('breadcrumb')
    <a href="{{ auth()->user()->role === 'mahasiswa' ? route('peminjaman.my') : route('peminjaman.index') }}" class="hover:text-blue-600">Transaksi Peminjaman</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
    <span class="text-slate-800 font-semibold">{{ $peminjaman->kode_peminjaman }}</span>
@endsection

@section('content')
@php $currentUser = auth()->user(); @endphp
<div class="space-y-6">
    <!-- Top Header Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 border border-blue-200 flex items-center justify-center shrink-0">
                <i data-lucide="file-Spreadsheet" class="w-7 h-7"></i>
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-md bg-slate-900 text-white text-xs font-extrabold">{{ $peminjaman->kode_peminjaman }}</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold
                        {{ $peminjaman->status_peminjaman === 'selesai' ? 'bg-emerald-100 text-emerald-800' : ($peminjaman->status_peminjaman === 'dipinjam' ? 'bg-blue-100 text-blue-800' : ($peminjaman->status_peminjaman === 'ditolak' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800')) }}">
                        {{ $peminjaman->status_label }}
                    </span>
                    @if($peminjaman->is_terlambat)
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-600 text-white">
                            Terlambat {{ $peminjaman->hari_terlambat_berjalan }} Hari
                        </span>
                    @endif
                </div>
                <h1 class="text-xl font-extrabold text-slate-900 mt-1.5">{{ $peminjaman->keperluan }}</h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Peminjam: <strong>{{ $peminjaman->peminjam->nama ?? '-' }}</strong> ({{ $peminjaman->peminjam->nim_nip ?? '-' }}) •
                    Periode: <strong>{{ $peminjaman->tanggal_pinjam->format('d M Y') }} s.d. {{ $peminjaman->tanggal_rencana_kembali->format('d M Y') }}</strong>
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            @foreach($peminjaman->dokumen as $dok)
                <a href="{{ route('oas.show', $dok->id_dokumen) }}"
                   class="px-3.5 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-bold flex items-center gap-1.5">
                    <i data-lucide="file-text" class="w-4 h-4"></i> Preview {{ $dok->kategori_label }}
                </a>
                <a href="{{ route('oas.download', $dok->id_dokumen) }}"
                   class="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-bold flex items-center gap-1.5">
                    <i data-lucide="download" class="w-4 h-4 text-blue-600"></i> Unduh PDF
                </a>
            @endforeach

            @if($currentUser->role === 'petugas' || ($currentUser->role === 'mahasiswa' && $peminjaman->status_peminjaman === 'menunggu_verifikasi'))
                <a href="{{ route('peminjaman.edit', $peminjaman->id_peminjaman) }}"
                   class="px-3.5 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-bold flex items-center gap-1.5 shadow-xs">
                    <i data-lucide="edit-3" class="w-4 h-4"></i> Update Transaksi
                </a>
            @endif

            @if($currentUser->role === 'petugas' && $peminjaman->status_peminjaman === 'dipinjam')
                <a href="{{ route('pengembalian.index', ['id_peminjaman' => $peminjaman->id_peminjaman]) }}"
                   class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-sm">
                    <i data-lucide="corner-up-left" class="w-4 h-4"></i> Proses Pengembalian Unit
                </a>
            @endif
        </div>
    </div>

    <!-- Verification Controls for Petugas when status is menunggu_verifikasi -->
    @if($currentUser->role === 'petugas' && $peminjaman->status_peminjaman === 'menunggu_verifikasi')
        <div class="bg-amber-50/80 rounded-2xl border border-amber-200 p-5 space-y-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0">
                    <i data-lucide="clipboard-check" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Tindakan Verifikasi Petugas Laboratorium</h2>
                    <p class="text-xs text-slate-600">
                        Setujui pengajuan untuk menyerahkan fisik perangkat kepada mahasiswa (status perangkat berubah menjadi <strong>Dipinjam</strong> &amp; dokumen <strong>Bukti Peminjaman PDF</strong> dibuat di OAS).
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <form action="{{ route('peminjaman.approve', $peminjaman->id_peminjaman) }}" method="POST" class="bg-white p-4 rounded-xl border border-emerald-200 space-y-3">
                    @csrf
                    <label class="block text-xs font-bold text-emerald-800">Catatan Persetujuan & Penyerahan Perangkat</label>
                    <input type="text" name="catatan_petugas" value="Perangkat lengkap, berfungsi normal, dan diserahkan kepada peminjam."
                           class="w-full px-3 py-2 text-xs rounded-lg border border-slate-200">
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center justify-center gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i> Setujui & Serahkan Perangkat
                    </button>
                </form>

                <form action="{{ route('peminjaman.reject', $peminjaman->id_peminjaman) }}" method="POST" class="bg-white p-4 rounded-xl border border-rose-200 space-y-3">
                    @csrf
                    <label class="block text-xs font-bold text-rose-800">Alasan Penolakan (Wajib Diisi Jika Ditolak) *</label>
                    <input type="text" name="catatan_petugas" required placeholder="Contoh: Jadwal bentrok dengan kegiatan praktikum..."
                           class="w-full px-3 py-2 text-xs rounded-lg border border-slate-200">
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold flex items-center justify-center gap-2">
                        <i data-lucide="x-circle" class="w-4 h-4"></i> Tolak Pengajuan Peminjaman
                    </button>
                </form>
            </div>
        </div>
    @endif

    <!-- Detail Unit Perangkat & Status Pengembalian per Unit -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar Unit Perangkat Fisik dalam Transaksi ({{ $peminjaman->detailPeminjaman->count() }} Unit)</h2>
                <p class="text-xs text-slate-500">Setiap detail peminjaman memiliki maksimal 1 catatan pengembalian (relasi 1-to-0..1).</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase text-slate-500">
                        <th class="py-3 px-3">No</th>
                        <th class="py-3 px-3">Kode Inventaris</th>
                        <th class="py-3 px-3">Nama Perangkat</th>
                        <th class="py-3 px-3">Kategori & Lokasi</th>
                        <th class="py-3 px-3">Kondisi Awal</th>
                        <th class="py-3 px-3">Status Item</th>
                        <th class="py-3 px-3">Informasi Pengembalian & Pemeriksaan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @foreach($peminjaman->detailPeminjaman as $idx => $det)
                        @php $kembali = $det->pengembalian; @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-3 font-bold text-slate-500">{{ $idx + 1 }}</td>
                            <td class="py-3 px-3 font-extrabold text-slate-900">
                                <a href="{{ route('inventaris.show', $det->id_perangkat) }}" class="hover:text-blue-600">
                                    {{ $det->perangkat->kode_inventaris ?? '-' }}
                                </a>
                            </td>
                            <td class="py-3 px-3 font-bold text-slate-800">{{ $det->perangkat->nama_perangkat ?? '-' }}</td>
                            <td class="py-3 px-3 text-slate-600">
                                {{ $det->perangkat->kategori->nama_kategori ?? '-' }} • {{ $det->perangkat->lokasi ?? '-' }}
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[11px]">
                                    {{ ucfirst(str_replace('_', ' ', $det->kondisi_awal)) }}
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold
                                    {{ $det->status_item === 'dikembalikan' ? 'bg-emerald-100 text-emerald-800' : ($det->status_item === 'dipinjam' ? 'bg-blue-100 text-blue-800' : ($det->status_item === 'ditolak' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800')) }}">
                                    {{ $det->status_item_label }}
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                @if($kembali)
                                    <div class="p-2.5 rounded-xl border {{ $kembali->kondisi_kembali === 'baik' ? 'bg-emerald-50/60 border-emerald-200' : 'bg-rose-50/60 border-rose-200' }} space-y-1">
                                        <div class="flex items-center justify-between">
                                            <span class="font-extrabold text-slate-800">{{ $kembali->kode_pengembalian }}</span>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $kembali->kondisi_kembali === 'baik' ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white' }}">
                                                Kondisi Akhir: {{ $kembali->kondisi_kembali_label }}
                                            </span>
                                        </div>
                                        <p class="text-[11px] text-slate-600">
                                            Tgl Kembali: <strong>{{ $kembali->tanggal_kembali->format('d/m/Y') }}</strong> •
                                            Keterlambatan: <strong>{{ $kembali->keterlambatan_hari > 0 ? $kembali->keterlambatan_hari . ' Hari' : 'Tepat Waktu' }}</strong>
                                        </p>
                                        <p class="text-[11px] text-slate-600">Catatan: {{ $kembali->catatan_pemeriksaan }}</p>
                                    </div>
                                @elseif($det->status_item === 'dipinjam' && $currentUser->role === 'petugas')
                                    <a href="{{ route('pengembalian.index', ['id_peminjaman' => $peminjaman->id_peminjaman]) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px]">
                                        <i data-lucide="corner-up-left" class="w-3.5 h-3.5"></i> Catat Pengembalian Unit Ini
                                    </a>
                                @else
                                    <span class="text-slate-400">Belum ada data pengembalian</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
