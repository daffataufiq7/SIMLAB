@extends('layouts.app')

@section('title', 'Dashboard Pengguna Laboratorium')

@section('content')
<div class="space-y-6">
    <!-- Hero Welcome Banner -->
    <div class="banner-lab rounded-2xl p-6 lg:p-7 border border-blue-200 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shrink-0 shadow-md">
                <i data-lucide="monitor-check" class="w-8 h-8"></i>
            </div>
            <div>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-600/10 text-blue-700 border border-blue-300">
                    Portal Pengguna Laboratorium SIMLAB
                </span>
                <h1 class="text-xl lg:text-2xl font-extrabold text-slate-900 mt-1">
                    Selamat Datang, {{ $user->nama }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 mt-0.5">
                    NIM: <strong>{{ $user->nim_nip }}</strong> • {{ $user->prodi_unit }} — Ajukan peminjaman perangkat fisik, pantau status verifikasi, dan akses panduan SOP laboratorium.
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('katalog.index') }}" class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-bold flex items-center gap-2 shadow-2xs transition">
                <i data-lucide="search" class="w-4 h-4 text-blue-600"></i> Lihat Katalog
            </a>
            <a href="{{ route('peminjaman.create') }}" class="px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold flex items-center gap-2 shadow-md shadow-blue-600/20 transition">
                <i data-lucide="calendar-plus" class="w-4 h-4"></i> Ajukan Peminjaman
            </a>
        </div>
    </div>

    <!-- 4 KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('katalog.index', ['status' => 'tersedia']) }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-blue-400 transition shadow-xs flex items-center justify-between group">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <i data-lucide="monitor" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Perangkat Tersedia</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $totalTersedia }} <span class="text-sm font-bold text-slate-500">Unit</span></p>
                    <p class="text-[11px] font-semibold text-emerald-600 mt-0.5">
                        {{ $totalPerangkat > 0 ? round(($totalTersedia / $totalPerangkat) * 100) : 0 }}% dari {{ $totalPerangkat }} total unit
                    </p>
                </div>
            </div>
            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:text-blue-600"></i>
        </a>

        <a href="{{ route('peminjaman.my', ['status' => 'dipinjam']) }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-emerald-400 transition shadow-xs flex items-center justify-between group">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <i data-lucide="calendar-check-2" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Peminjaman Aktif Saya</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $aktifList->count() }} <span class="text-sm font-bold text-slate-500">Aktif</span></p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Sedang digunakan</p>
                </div>
            </div>
            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:text-emerald-600"></i>
        </a>

        <a href="{{ route('peminjaman.my', ['status' => 'menunggu_verifikasi']) }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-amber-400 transition shadow-xs flex items-center justify-between group">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <i data-lucide="clock" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Menunggu Verifikasi</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $menungguCount }} <span class="text-sm font-bold text-slate-500">Pengajuan</span></p>
                    <p class="text-[11px] text-amber-700 mt-0.5">{{ $menungguCount > 0 ? 'Sedang diperiksa petugas' : 'Tidak ada antrean' }}</p>
                </div>
            </div>
            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:text-amber-600"></i>
        </a>

        <a href="{{ route('peminjaman.riwayat') }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-purple-400 transition shadow-xs flex items-center justify-between group">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                    <i data-lucide="history" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Total Riwayat Saya</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $totalRiwayat }} <span class="text-sm font-bold text-slate-500">Transaksi</span></p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Sepanjang periode</p>
                </div>
            </div>
            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:text-purple-600"></i>
        </a>
    </div>

    <!-- Main Grid: Left Catalog Table (1 row = 1 physical unit) & Right Active Loans + SOP -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left 8 cols: Daftar Perangkat Laboratorium -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i data-lucide="cpu" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Daftar Perangkat Laboratorium (Unit Fisik)</h2>
                        <p class="text-xs text-slate-500">Setiap baris mewakili 1 unit fisik unik dengan kode inventaris tersendiri.</p>
                    </div>
                </div>
                <a href="{{ route('katalog.index') }}" class="text-xs font-bold text-blue-600 hover:underline flex items-center gap-1">
                    Lihat Semua Katalog <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <!-- Filter Bar -->
            <form action="{{ route('dashboard') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
                <div class="sm:col-span-5 relative">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode inventaris atau nama perangkat..."
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
                </div>
                <div class="sm:col-span-4">
                    <select name="kategori" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat->id_kategori }}" {{ request('kategori') == $kat->id_kategori ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-3">
                    <select name="status" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
                        <option value="">Semua Status</option>
                        <option value="tersedia" {{ request('status') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="dipinjam" {{ request('status') === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="dalam_perbaikan" {{ request('status') === 'dalam_perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                    </select>
                </div>
            </form>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-bold uppercase text-slate-500">
                            <th class="py-3 px-3">Kode Inventaris</th>
                            <th class="py-3 px-3">Nama Perangkat</th>
                            <th class="py-3 px-3">Kategori</th>
                            <th class="py-3 px-3">Lokasi</th>
                            <th class="py-3 px-3">Kondisi</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($katalogPreview as $item)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3 px-3 font-bold text-slate-900">{{ $item->kode_inventaris }}</td>
                                <td class="py-3 px-3">
                                    <a href="{{ route('inventaris.show', $item->id_perangkat) }}" class="font-semibold text-slate-800 hover:text-blue-600">
                                        {{ $item->nama_perangkat }}
                                    </a>
                                    <p class="text-[11px] text-slate-400">{{ $item->merk_tipe }}</p>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 font-semibold text-[11px]">
                                        {{ $item->kategori->nama_kategori ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-slate-600">{{ $item->lokasi }}</td>
                                <td class="py-3 px-3">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold
                                        {{ $item->kondisi === 'baik' ? 'bg-emerald-50 text-emerald-700' : ($item->kondisi === 'rusak_ringan' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">
                                        {{ $item->kondisi_label }}
                                    </span>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold
                                        {{ $item->status_ketersediaan === 'tersedia' ? 'bg-emerald-100 text-emerald-800' : ($item->status_ketersediaan === 'dipinjam' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $item->status_ketersediaan === 'tersedia' ? 'bg-emerald-600' : ($item->status_ketersediaan === 'dipinjam' ? 'bg-amber-600' : 'bg-rose-600') }}"></span>
                                        {{ $item->status_label }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-right">
                                    @if($item->status_ketersediaan === 'tersedia' && $item->kondisi === 'baik')
                                        <a href="{{ route('peminjaman.create', ['perangkat_id' => $item->id_perangkat]) }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#2563EB] hover:bg-blue-700 text-white font-bold text-[11px] shadow-2xs transition">
                                            <i data-lucide="calendar-plus" class="w-3.5 h-3.5"></i> Ajukan Peminjaman
                                        </a>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-slate-100 text-slate-400 font-semibold text-[11px] cursor-not-allowed">
                                            Tidak Tersedia
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400">Tidak ada perangkat yang sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right 4 cols: Status Peminjaman Saat Ini & SOP KMS -->
        <div class="lg:col-span-4 space-y-6">
            <!-- Status Peminjaman Saat Ini & Pengingat Pengembalian -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                        <i data-lucide="calendar-clock" class="w-4 h-4 text-blue-600"></i> Status Peminjaman Saat Ini
                    </h3>
                    <a href="{{ route('peminjaman.my') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat Detail</a>
                </div>

                @forelse($aktifList as $pinjam)
                    <div class="p-3.5 rounded-xl border {{ $pinjam->is_terlambat ? 'bg-rose-50/70 border-rose-200' : 'bg-slate-50 border-slate-200' }} space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold text-slate-900">{{ $pinjam->kode_peminjaman }}</span>
                            @if($pinjam->is_terlambat)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-600 text-white">
                                    Terlambat {{ $pinjam->hari_terlambat_berjalan }} Hari
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                    Aktif Dipinjam
                                </span>
                            @endif
                        </div>
                        <div class="text-xs text-slate-700 font-medium">
                            @foreach($pinjam->detailPeminjaman as $det)
                                <div class="flex items-center justify-between py-0.5">
                                    <span>• {{ $det->perangkat->nama_perangkat ?? '-' }} ({{ $det->perangkat->kode_inventaris ?? '-' }})</span>
                                    <span class="text-[10px] font-semibold text-slate-500">{{ $det->status_item_label }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-[11px] text-slate-500 flex items-center justify-between pt-1 border-t border-slate-200/70">
                            <span>Pinjam: {{ $pinjam->tanggal_pinjam->format('d M Y') }}</span>
                            <span class="font-bold {{ $pinjam->is_terlambat ? 'text-rose-700' : 'text-slate-700' }}">
                                Batas Kembali: {{ $pinjam->tanggal_rencana_kembali->format('d M Y') }}
                            </span>
                        </div>
                        <div class="pt-1 flex items-center justify-end gap-2">
                            <a href="{{ route('peminjaman.show', $pinjam->id_peminjaman) }}" class="text-[11px] font-bold text-blue-600 hover:underline">
                                Bukti OAS & Detail →
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="py-6 text-center text-xs text-slate-400 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                        Anda tidak memiliki peminjaman aktif yang sedang berlangsung.
                    </div>
                @endforelse
            </div>

            <!-- SOP & Panduan KMS Terbaru -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3.5">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                        <i data-lucide="book-open" class="w-4 h-4 text-blue-600"></i> SOP & Panduan KMS Terbaru
                    </h3>
                    <a href="{{ route('kms.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Semua Panduan</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($artikelTerbaru as $art)
                        <a href="{{ route('kms.show', $art->id_artikel) }}" class="block py-2.5 hover:bg-slate-50 rounded-lg px-2 -mx-2 transition">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-blue-50 text-blue-700">{{ $art->kategori_label }}</span>
                                <span class="text-[10px] text-slate-400">{{ $art->jumlah_dibaca }}x dibaca</span>
                            </div>
                            <p class="text-xs font-bold text-slate-800 mt-1 line-clamp-1">{{ $art->judul_artikel }}</p>
                            <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $art->ringkasan }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
