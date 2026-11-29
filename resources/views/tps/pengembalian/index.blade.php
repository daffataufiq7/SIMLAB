@extends('layouts.app')

@section('title', 'Form Pengembalian Perangkat')

@section('breadcrumb')
    <a href="{{ route('peminjaman.index') }}" class="hover:text-blue-600">Transaksi</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
    <span class="text-slate-800 font-semibold">Form Pengembalian & Pemeriksaan Perangkat</span>
@endsection

@section('content')
@php
    $unreturnedDetails = $selectedPeminjaman
        ? $selectedPeminjaman->detailPeminjaman->where('status_item', 'dipinjam')
        : collect();
    $firstDetail = $unreturnedDetails->first();
@endphp
<div class="space-y-6"
     x-data="{
         selectedDetailId: '{{ old('id_detail', $firstDetail ? $firstDetail->id_detail : '') }}',
         kondisiKembali: '{{ old('kondisi_kembali', 'baik') }}',
         catatan: '{{ old('catatan_pemeriksaan', '') }}'
     }">

    <!-- Banner -->
    <div class="banner-lab rounded-2xl p-6 border border-blue-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shrink-0 shadow-md">
                <i data-lucide="corner-up-left" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Form Pengembalian Perangkat Laboratorium</h1>
                <p class="text-xs text-slate-600 mt-0.5">
                    Mencatat pengembalian unit perangkat fisik dari transaksi peminjaman aktif beserta hasil pemeriksaan kondisi.
                </p>
            </div>
        </div>
        <span class="px-3.5 py-1.5 rounded-xl bg-white border border-blue-200 text-blue-700 text-xs font-extrabold">
            {{ $transaksiAktif->count() }} Transaksi Aktif
        </span>
    </div>

    <!-- Top Grid: Left Return Form (8 cols) & Right Transaction Summary (4 cols) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left 8 cols: Data Pengembalian Form -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <i data-lucide="clipboard-pen" class="w-4 h-4 text-blue-600"></i> Data Pengembalian & Pemeriksaan Kondisi
                </h2>
            </div>

            <!-- Select Active Loan Transaction -->
            <form action="{{ route('pengembalian.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <div class="sm:col-span-9">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih ID Transaksi Peminjaman Aktif *</label>
                    <select name="id_peminjaman" onchange="this.form.submit()"
                            class="w-full px-3.5 py-2.5 text-sm font-bold rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                        @forelse($transaksiAktif as $trx)
                            <option value="{{ $trx->id_peminjaman }}" {{ ($selectedPeminjaman && $selectedPeminjaman->id_peminjaman == $trx->id_peminjaman) ? 'selected' : '' }}>
                                {{ $trx->kode_peminjaman }} — {{ $trx->peminjam->nama ?? '-' }} ({{ $trx->peminjam->nim_nip ?? '-' }}) • {{ $trx->detailPeminjaman->where('status_item', 'dipinjam')->count() }} Unit Belum Kembali
                            </option>
                        @empty
                            <option value="">-- Tidak ada transaksi peminjaman aktif --</option>
                        @endforelse
                    </select>
                </div>
                <div class="sm:col-span-3">
                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                        Muat Transaksi
                    </button>
                </div>
            </form>

            @if($selectedPeminjaman && $unreturnedDetails->isNotEmpty())
                <form action="{{ route('pengembalian.store') }}" method="POST" class="space-y-5 pt-2 border-t border-slate-100">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nama Peminjam</label>
                            <input type="text" value="{{ $selectedPeminjaman->peminjam->nama ?? '-' }}" disabled
                                   class="w-full px-3.5 py-2 text-sm font-semibold rounded-xl border border-slate-200 bg-slate-50 text-slate-700">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">NIM / NIP</label>
                            <input type="text" value="{{ $selectedPeminjaman->peminjam->nim_nip ?? '-' }}" disabled
                                   class="w-full px-3.5 py-2 text-sm font-semibold rounded-xl border border-slate-200 bg-slate-50 text-slate-700">
                        </div>
                    </div>

                    <!-- Pilih Unit Perangkat Fisik yang Dikembalikan -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Perangkat Fisik yang Dikembalikan (Pilih Unit) *</label>
                        <div class="overflow-x-auto border border-slate-200 rounded-xl">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase text-slate-500">
                                        <th class="py-2.5 px-3 w-10 text-center">Pilih</th>
                                        <th class="py-2.5 px-3">Kode Inventaris</th>
                                        <th class="py-2.5 px-3">Nama Perangkat</th>
                                        <th class="py-2.5 px-3">Kategori</th>
                                        <th class="py-2.5 px-3">Kondisi Saat Peminjaman</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs">
                                    @foreach($unreturnedDetails as $det)
                                        <tr @click="selectedDetailId = '{{ $det->id_detail }}'"
                                            :class="selectedDetailId == '{{ $det->id_detail }}' ? 'bg-blue-50/70' : 'hover:bg-slate-50'"
                                            class="cursor-pointer transition">
                                            <td class="py-2.5 px-3 text-center">
                                                <input type="radio" name="id_detail" value="{{ $det->id_detail }}"
                                                       x-model="selectedDetailId" required
                                                       class="w-4 h-4 text-blue-600 focus:ring-blue-500">
                                            </td>
                                            <td class="py-2.5 px-3 font-extrabold text-slate-900">{{ $det->perangkat->kode_inventaris ?? '-' }}</td>
                                            <td class="py-2.5 px-3 font-bold text-slate-800">{{ $det->perangkat->nama_perangkat ?? '-' }}</td>
                                            <td class="py-2.5 px-3 text-slate-600">{{ $det->perangkat->kategori->nama_kategori ?? '-' }}</td>
                                            <td class="py-2.5 px-3">
                                                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[10px]">
                                                    {{ ucfirst($det->kondisi_awal) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Pengembalian Aktual *</label>
                            <input type="date" name="tanggal_kembali"
                                   value="{{ old('tanggal_kembali', now()->format('Y-m-d')) }}"
                                   min="{{ $selectedPeminjaman->tanggal_pinjam->format('Y-m-d') }}" required
                                   class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Informasi Keterlambatan Saat Ini</label>
                            <div class="px-3.5 py-2.5 rounded-xl border {{ $selectedPeminjaman->is_terlambat ? 'bg-rose-50 border-rose-200 text-rose-700 font-bold' : 'bg-emerald-50 border-emerald-200 text-emerald-700 font-bold' }} text-xs">
                                @if($selectedPeminjaman->is_terlambat)
                                    ⚠ Terlambat {{ $selectedPeminjaman->hari_terlambat_berjalan }} Hari (Rencana: {{ $selectedPeminjaman->tanggal_rencana_kembali->format('d/m/Y') }})
                                @else
                                    ✓ Tepat Waktu (Rencana Kembali: {{ $selectedPeminjaman->tanggal_rencana_kembali->format('d/m/Y') }})
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Radio Card Kondisi Perangkat Saat Dikembalikan -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Kondisi Perangkat Saat Dikembalikan *</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <label @click="kondisiKembali = 'baik'"
                                   :class="kondisiKembali === 'baik' ? 'border-blue-600 bg-blue-50/60 ring-2 ring-blue-100' : 'border-slate-200 hover:bg-slate-50'"
                                   class="p-3.5 rounded-xl border cursor-pointer flex items-center gap-3 transition">
                                <input type="radio" name="kondisi_kembali" value="baik" x-model="kondisiKembali" class="text-blue-600">
                                <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                                    <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-extrabold text-slate-900">Baik</p>
                                    <p class="text-[11px] text-slate-500">Status → Tersedia</p>
                                </div>
                            </label>

                            <label @click="kondisiKembali = 'rusak_ringan'"
                                   :class="kondisiKembali === 'rusak_ringan' ? 'border-amber-500 bg-amber-50/60 ring-2 ring-amber-100' : 'border-slate-200 hover:bg-slate-50'"
                                   class="p-3.5 rounded-xl border cursor-pointer flex items-center gap-3 transition">
                                <input type="radio" name="kondisi_kembali" value="rusak_ringan" x-model="kondisiKembali" class="text-amber-600">
                                <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-extrabold text-slate-900">Rusak Ringan</p>
                                    <p class="text-[11px] text-slate-500">Status → Dalam Perbaikan</p>
                                </div>
                            </label>

                            <label @click="kondisiKembali = 'rusak_berat'"
                                   :class="kondisiKembali === 'rusak_berat' ? 'border-rose-600 bg-rose-50/60 ring-2 ring-rose-100' : 'border-slate-200 hover:bg-slate-50'"
                                   class="p-3.5 rounded-xl border cursor-pointer flex items-center gap-3 transition">
                                <input type="radio" name="kondisi_kembali" value="rusak_berat" x-model="kondisiKembali" class="text-rose-600">
                                <div class="w-8 h-8 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                                    <i data-lucide="x-circle" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-extrabold text-slate-900">Rusak Berat</p>
                                    <p class="text-[11px] text-slate-500">Status → Dalam Perbaikan</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Catatan Pemeriksaan / Keterangan Kerusakan
                            <span x-show="kondisiKembali !== 'baik'" class="text-rose-600 font-extrabold">(Wajib Diisi untuk Kondisi Rusak *)</span>
                        </label>
                        <textarea name="catatan_pemeriksaan" rows="3" x-model="catatan"
                                  :required="kondisiKembali !== 'baik'"
                                  placeholder="Masukkan catatan hasil pemeriksaan perangkat. Jika rusak, jelaskan gejala kerusakan untuk tiket pemeliharaan otomatis..."
                                  class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600"></textarea>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <button type="reset" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                            Reset Form
                        </button>
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-600/20 flex items-center gap-2 transition">
                            <i data-lucide="save" class="w-4 h-4"></i> Simpan Pengembalian
                        </button>
                    </div>
                </form>
            @else
                <div class="py-10 text-center text-xs text-slate-400 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                    Tidak ada unit perangkat yang menunggu pengembalian pada transaksi ini.
                </div>
            @endif
        </div>

        <!-- Right 4 cols: Ringkasan Transaksi -->
        <div class="lg:col-span-4 space-y-5">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i data-lucide="file-check-2" class="w-4 h-4 text-blue-600"></i> Ringkasan Transaksi
                </h3>

                @if($selectedPeminjaman)
                    <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-emerald-900">Transaksi Peminjaman Ditemukan</p>
                            <p class="text-[11px] text-emerald-700">Data peminjaman berhasil dimuat.</p>
                        </div>
                    </div>

                    <div class="text-xs space-y-2.5 divide-y divide-slate-100">
                        <div class="flex justify-between pt-1">
                            <span class="text-slate-500">ID Transaksi</span>
                            <span class="font-extrabold text-slate-900">{{ $selectedPeminjaman->kode_peminjaman }}</span>
                        </div>
                        <div class="flex justify-between pt-2">
                            <span class="text-slate-500">Nama Peminjam</span>
                            <span class="font-bold text-slate-800">{{ $selectedPeminjaman->peminjam->nama ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between pt-2">
                            <span class="text-slate-500">NIM / NIP</span>
                            <span class="font-semibold text-slate-700">{{ $selectedPeminjaman->peminjam->nim_nip ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between pt-2">
                            <span class="text-slate-500">Tanggal Peminjaman</span>
                            <span class="font-semibold text-slate-700">{{ $selectedPeminjaman->tanggal_pinjam->format('d/m/Y') }}</span>
                        </div>
                        <div class="flex justify-between pt-2">
                            <span class="text-slate-500">Rencana Pengembalian</span>
                            <span class="font-semibold text-slate-700">{{ $selectedPeminjaman->tanggal_rencana_kembali->format('d/m/Y') }}</span>
                        </div>
                        <div class="flex justify-between pt-2">
                            <span class="text-slate-500">Keperluan</span>
                            <span class="font-semibold text-slate-800">{{ $selectedPeminjaman->keperluan }}</span>
                        </div>
                    </div>
                @endif

                <div class="p-3.5 rounded-xl bg-blue-50/70 border border-blue-200 text-xs text-slate-700 space-y-1.5">
                    <p class="font-bold text-blue-900 flex items-center gap-1.5">
                        <i data-lucide="info" class="w-4 h-4 text-blue-600"></i> Aturan Otomasi Pengembalian
                    </p>
                    <ul class="list-disc list-inside text-[11px] space-y-1 text-slate-600">
                        <li>Jika kondisi <strong>Baik</strong>, status perangkat otomatis menjadi <strong>Tersedia</strong>.</li>
                        <li>Jika kondisi <strong>Rusak Ringan / Berat</strong>, status perangkat menjadi <strong>Dalam Perbaikan</strong> dan tiket pemeliharaan otomatis dibuat.</li>
                        <li>Status transaksi menjadi <strong>Selesai</strong> ketika seluruh unit perangkat telah dikembalikan.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Card: Riwayat Pengembalian Perangkat -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                <i data-lucide="history" class="w-4 h-4 text-blue-600"></i> Riwayat Pengembalian Unit Perangkat
            </h2>
            <form action="{{ route('pengembalian.index') }}" method="GET" class="flex items-center gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode kembali, transaksi, perangkat..."
                       class="px-3 py-1.5 text-xs rounded-xl border border-slate-200">
                <select name="kondisi" onchange="this.form.submit()" class="px-3 py-1.5 text-xs rounded-xl border border-slate-200">
                    <option value="">Semua Kondisi</option>
                    <option value="baik" {{ request('kondisi') === 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak_ringan" {{ request('kondisi') === 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                    <option value="rusak_berat" {{ request('kondisi') === 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                </select>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase text-slate-500">
                        <th class="py-2.5 px-3">Kode Kembali</th>
                        <th class="py-2.5 px-3">Kode Transaksi</th>
                        <th class="py-2.5 px-3">Peminjam</th>
                        <th class="py-2.5 px-3">Unit Perangkat</th>
                        <th class="py-2.5 px-3">Tgl Kembali</th>
                        <th class="py-2.5 px-3">Kondisi Akhir</th>
                        <th class="py-2.5 px-3">Keterlambatan</th>
                        <th class="py-2.5 px-3">Catatan Pemeriksaan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($riwayatPengembalian as $k)
                        @php
                            $p = $k->detailPeminjaman->peminjaman ?? null;
                            $pr = $k->detailPeminjaman->perangkat ?? null;
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="py-2.5 px-3 font-extrabold text-slate-900">{{ $k->kode_pengembalian }}</td>
                            <td class="py-2.5 px-3 font-bold text-blue-600">
                                @if($p)
                                    <a href="{{ route('peminjaman.show', $p->id_peminjaman) }}" class="hover:underline">{{ $p->kode_peminjaman }}</a>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $p->peminjam->nama ?? '-' }}</td>
                            <td class="py-2.5 px-3">
                                <strong>{{ $pr->kode_inventaris ?? '-' }}</strong> — {{ $pr->nama_perangkat ?? '-' }}
                            </td>
                            <td class="py-2.5 px-3 text-slate-600">{{ $k->tanggal_kembali->format('d M Y') }}</td>
                            <td class="py-2.5 px-3">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold
                                    {{ $k->kondisi_kembali === 'baik' ? 'bg-emerald-100 text-emerald-800' : ($k->kondisi_kembali === 'rusak_ringan' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                    {{ $k->kondisi_kembali_label }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3">
                                @if($k->keterlambatan_hari > 0)
                                    <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 font-bold text-[11px]">{{ $k->keterlambatan_hari }} Hari</span>
                                @else
                                    <span class="text-emerald-600 font-semibold">Tepat Waktu</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-slate-600 max-w-xs truncate">{{ $k->catatan_pemeriksaan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">Belum ada riwayat pengembalian perangkat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pt-2">
            {{ $riwayatPengembalian->links() }}
        </div>
    </div>
</div>
@endsection
