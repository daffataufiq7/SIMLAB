@extends('layouts.app')

@section('title', 'Dashboard MIS – Kepala Laboratorium')

@section('content')
<div class="space-y-6" x-data="{ customRange: '{{ $periodInfo['periode'] === 'custom' ? 'true' : 'false' }}' === 'true' }">
    <!-- Top Executive Header & Period Filter -->
    <div class="banner-lab rounded-2xl p-6 border border-blue-200 flex flex-col xl:flex-row items-start xl:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shrink-0 shadow-md">
                <i data-lucide="bar-chart-3" class="w-8 h-8"></i>
            </div>
            <div>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-600/10 text-blue-700 border border-blue-300">
                    Management Information System (MIS) • Kepala Laboratorium
                </span>
                <h1 class="text-xl lg:text-2xl font-extrabold text-slate-900 mt-1">
                    Dashboard MIS &amp; Analitik Eksekutif SIMLAB
                </h1>
                <p class="text-xs text-slate-600 mt-0.5">
                    Periode Analisis Transaksi: <strong>{{ $periodInfo['label'] }}</strong> • Kartu inventaris menampilkan kondisi fisik terkini secara real-time.
                </p>
            </div>
        </div>

        <!-- 10.3 Filter Dashboard Periode -->
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <form action="{{ route('dashboard') }}" method="GET" class="flex flex-wrap items-center gap-2">
                <select name="periode" onchange="if(this.value==='custom'){ document.getElementById('customDateBox').classList.remove('hidden'); } else { this.form.submit(); }"
                        class="px-3.5 py-2 text-xs font-bold rounded-xl bg-white border border-slate-300 text-slate-800 shadow-2xs focus:outline-none focus:border-blue-600">
                    <option value="hari_ini" {{ $periodInfo['periode'] === 'hari_ini' ? 'selected' : '' }}>📅 Hari Ini</option>
                    <option value="7_hari" {{ $periodInfo['periode'] === '7_hari' ? 'selected' : '' }}>📅 7 Hari Terakhir</option>
                    <option value="30_hari" {{ $periodInfo['periode'] === '30_hari' ? 'selected' : '' }}>📅 30 Hari Terakhir</option>
                    <option value="bulan_ini" {{ $periodInfo['periode'] === 'bulan_ini' ? 'selected' : '' }}>📅 Bulan Ini</option>
                    <option value="tahun_ini" {{ $periodInfo['periode'] === 'tahun_ini' ? 'selected' : '' }}>📅 Tahun Ini</option>
                    <option value="custom" {{ $periodInfo['periode'] === 'custom' ? 'selected' : '' }}>📅 Rentang Tanggal Khusus</option>
                </select>

                <div id="customDateBox" class="{{ $periodInfo['periode'] === 'custom' ? 'flex' : 'hidden' }} items-center gap-1.5">
                    <input type="date" name="dari" value="{{ request('dari', $periodInfo['start']->format('Y-m-d')) }}"
                           class="px-2.5 py-1.5 text-xs rounded-xl bg-white border border-slate-300">
                    <span class="text-xs text-slate-500">s.d.</span>
                    <input type="date" name="sampai" value="{{ request('sampai', $periodInfo['end']->format('Y-m-d')) }}"
                           class="px-2.5 py-1.5 text-xs rounded-xl bg-white border border-slate-300">
                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-blue-600 text-white text-xs font-bold">Terapkan</button>
                </div>
            </form>

            <a href="{{ route('mis.laporan') }}"
               class="px-4 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-md shadow-blue-600/20">
                <i data-lucide="file-spreadsheet" class="w-4 h-4"></i> Pusat 7 Laporan Manajerial
            </a>
        </div>
    </div>

    <!-- 10.1 8 KPI Cards (Clickable to open related monitoring lists) -->
    <div class="space-y-2">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Indikator Kinerja Utama (KPI) Inventaris Terkini &amp; Operasional</span>
            <span class="text-[11px] text-slate-400">Klik kartu untuk membuka daftar data terkait</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- 1. Total Perangkat -->
            <a href="{{ route('mis.inventaris') }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-blue-400 transition shadow-xs flex items-center justify-between group">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <i data-lucide="monitor" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500">1. Total Perangkat (Saat Ini)</p>
                        <p class="text-2xl font-extrabold text-slate-900">{{ $kpi['total_perangkat'] }}</p>
                        <p class="text-[11px] text-blue-600 font-semibold">Unit fisik aktif terdaftar</p>
                    </div>
                </div>
                <i data-lucide="arrow-up-right" class="w-4 h-4 text-slate-300 group-hover:text-blue-600"></i>
            </a>

            <!-- 2. Perangkat Tersedia -->
            <a href="{{ route('mis.inventaris', ['status' => 'tersedia']) }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-emerald-400 transition shadow-xs flex items-center justify-between group">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500">2. Perangkat Tersedia (Saat Ini)</p>
                        <p class="text-2xl font-extrabold text-slate-900">{{ $kpi['perangkat_tersedia'] }}</p>
                        <p class="text-[11px] text-emerald-600 font-semibold">
                            {{ $kpi['total_perangkat'] > 0 ? round(($kpi['perangkat_tersedia'] / $kpi['total_perangkat']) * 100, 1) : 0 }}% siap digunakan
                        </p>
                    </div>
                </div>
                <i data-lucide="arrow-up-right" class="w-4 h-4 text-slate-300 group-hover:text-emerald-600"></i>
            </a>

            <!-- 3. Perangkat Dipinjam -->
            <a href="{{ route('mis.inventaris', ['status' => 'dipinjam']) }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-purple-400 transition shadow-xs flex items-center justify-between group">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                        <i data-lucide="arrow-left-right" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500">3. Perangkat Dipinjam (Saat Ini)</p>
                        <p class="text-2xl font-extrabold text-slate-900">{{ $kpi['perangkat_dipinjam'] }}</p>
                        <p class="text-[11px] text-purple-600 font-semibold">Sedang digunakan</p>
                    </div>
                </div>
                <i data-lucide="arrow-up-right" class="w-4 h-4 text-slate-300 group-hover:text-purple-600"></i>
            </a>

            <!-- 4. Perangkat Dalam Perbaikan -->
            <a href="{{ route('mis.inventaris', ['status' => 'dalam_perbaikan']) }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-amber-400 transition shadow-xs flex items-center justify-between group">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <i data-lucide="wrench" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500">4. Dalam Perbaikan (Saat Ini)</p>
                        <p class="text-2xl font-extrabold text-slate-900">{{ $kpi['perangkat_perbaikan'] }}</p>
                        <p class="text-[11px] text-amber-600 font-semibold">Diblokir dari peminjaman</p>
                    </div>
                </div>
                <i data-lucide="arrow-up-right" class="w-4 h-4 text-slate-300 group-hover:text-amber-600"></i>
            </a>

            <!-- 5. Total Transaksi Peminjaman -->
            <a href="{{ route('mis.transaksi') }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-blue-400 transition shadow-xs flex items-center justify-between group">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                        <i data-lucide="layers" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500">5. Transaksi Peminjaman</p>
                        <p class="text-2xl font-extrabold text-slate-900">{{ $kpi['total_transaksi_periode'] }} <span class="text-xs font-semibold text-slate-400">/ {{ $kpi['total_transaksi_all'] }} total</span></p>
                        <p class="text-[11px] text-indigo-600 font-semibold">Pada periode filter terpilih</p>
                    </div>
                </div>
                <i data-lucide="arrow-up-right" class="w-4 h-4 text-slate-300 group-hover:text-indigo-600"></i>
            </a>

            <!-- 6. Transaksi Terlambat -->
            <a href="{{ route('mis.transaksi', ['status' => 'terlambat']) }}" class="bg-white rounded-2xl p-5 border border-rose-200 hover:border-rose-400 transition shadow-xs flex items-center justify-between group">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                        <i data-lucide="clock-alert" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500">6. Transaksi Terlambat</p>
                        <p class="text-2xl font-extrabold text-rose-700">{{ $kpi['transaksi_terlambat'] }}</p>
                        <p class="text-[11px] text-rose-600 font-semibold">Melewati batas kembali</p>
                    </div>
                </div>
                <i data-lucide="arrow-up-right" class="w-4 h-4 text-slate-300 group-hover:text-rose-600"></i>
            </a>

            <!-- 7. Perangkat Rusak -->
            <a href="{{ route('mis.laporan', ['jenis' => 'kerusakan']) }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-rose-400 transition shadow-xs flex items-center justify-between group">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                        <i data-lucide="alert-triangle" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500">7. Perangkat Kondisi Rusak</p>
                        <p class="text-2xl font-extrabold text-slate-900">{{ $kpi['perangkat_rusak'] }}</p>
                        <p class="text-[11px] text-orange-600 font-semibold">Rusak ringan &amp; rusak berat</p>
                    </div>
                </div>
                <i data-lucide="arrow-up-right" class="w-4 h-4 text-slate-300 group-hover:text-orange-600"></i>
            </a>

            <!-- 8. Pemeliharaan Aktif -->
            <a href="{{ route('mis.pemeliharaan') }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-teal-400 transition shadow-xs flex items-center justify-between group">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                        <i data-lucide="settings" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500">8. Pemeliharaan Aktif</p>
                        <p class="text-2xl font-extrabold text-slate-900">{{ $kpi['pemeliharaan_aktif'] }}</p>
                        <p class="text-[11px] text-teal-600 font-semibold">Sedang ditangani petugas</p>
                    </div>
                </div>
                <i data-lucide="arrow-up-right" class="w-4 h-4 text-slate-300 group-hover:text-teal-600"></i>
            </a>
        </div>
    </div>

    <!-- 10.2 Visualisasi Data (8 Grafik Chart.js Aktual dari Database) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Chart 1 & 2: Tren Peminjaman & Tren Pengembalian Berdasarkan Periode -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                        <i data-lucide="trending-up" class="w-4 h-4 text-blue-600"></i> Tren Peminjaman &amp; Pengembalian Berdasarkan Periode
                    </h2>
                    <p class="text-xs text-slate-500">Periode: {{ $periodInfo['label'] }}</p>
                </div>
                <span class="px-2.5 py-0.5 rounded bg-blue-50 text-blue-700 text-[11px] font-bold">Line Chart</span>
            </div>
            <div class="h-64">
                <canvas id="chartTrenTransaksi"></canvas>
            </div>
        </div>

        <!-- Chart 3: Distribusi Status Perangkat -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Distribusi Status Perangkat</h2>
                    <p class="text-xs text-slate-500">Kondisi inventaris saat ini ({{ $kpi['total_perangkat'] }} unit)</p>
                </div>
                <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-bold">Donut Chart</span>
            </div>
            <div class="h-52">
                <canvas id="chartDistribusiStatus"></canvas>
            </div>
        </div>

        <!-- Chart 4: Distribusi Kondisi Perangkat -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Distribusi Kondisi Fisik</h2>
                    <p class="text-xs text-slate-500">Baik, Rusak Ringan &amp; Rusak Berat</p>
                </div>
                <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 text-[10px] font-bold">Donut Chart</span>
            </div>
            <div class="h-52">
                <canvas id="chartDistribusiKondisi"></canvas>
            </div>
        </div>

        <!-- Chart 5: Jumlah Perangkat Berdasarkan Kategori -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Jumlah Unit per Kategori</h2>
                    <p class="text-xs text-slate-500">Distribusi 8 kategori perangkat</p>
                </div>
                <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 text-[10px] font-bold">Bar Chart</span>
            </div>
            <div class="h-52">
                <canvas id="chartPerangkatKategori"></canvas>
            </div>
        </div>

        <!-- Chart 6: Jumlah Kerusakan Berdasarkan Kategori -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Frekuensi Kerusakan per Kategori</h2>
                    <p class="text-xs text-slate-500">Agregasi riwayat pemeliharaan</p>
                </div>
                <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 text-[10px] font-bold">Bar Chart</span>
            </div>
            <div class="h-52">
                <canvas id="chartKerusakanKategori"></canvas>
            </div>
        </div>

        <!-- Chart 7: Perangkat yang Paling Sering Dipinjam -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Unit Perangkat yang Paling Sering Dipinjam (Top 8 Unit Fisik)</h2>
                    <p class="text-xs text-slate-500">Berdasarkan frekuensi peminjaman pada tabel detail_peminjaman</p>
                </div>
                <span class="px-2.5 py-0.5 rounded bg-purple-50 text-purple-700 text-[11px] font-bold">Horizontal Bar</span>
            </div>
            <div class="h-56">
                <canvas id="chartTopPerangkat"></canvas>
            </div>
        </div>

        <!-- Chart 8: Status Pemeliharaan Perangkat -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Status Pemeliharaan Perangkat</h2>
                    <p class="text-xs text-slate-500">Menunggu, Dalam Proses &amp; Selesai</p>
                </div>
                <span class="px-2 py-0.5 rounded bg-teal-50 text-teal-700 text-[10px] font-bold">Donut Chart</span>
            </div>
            <div class="h-56">
                <canvas id="chartStatusPemeliharaan"></canvas>
            </div>
        </div>
    </div>

    <!-- 10.5 Informasi Pendukung Keputusan (Decision Support Information - Rule Based) -->
    <div class="bg-white rounded-2xl border border-blue-200 p-6 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#142B49] text-blue-300 flex items-center justify-center shrink-0">
                    <i data-lucide="lightbulb" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Informasi Pendukung Keputusan (Decision Support Information)</h2>
                    <p class="text-xs text-slate-500">
                        Dihasilkan secara otomatis menggunakan aturan analitik (rule-based) dari data operasional TPS, OAS, dan KMS. Keputusan kebijakan tetap berada pada Kepala Laboratorium.
                    </p>
                </div>
            </div>
            <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold shrink-0">Data Aktual Database</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($dssInsights as $ins)
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-extrabold text-slate-800 flex items-center gap-2">
                            <i data-lucide="{{ $ins['ikon'] }}" class="w-4 h-4 text-blue-600"></i> {{ $ins['judul'] }}
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 shrink-0">{{ $ins['kategori_badge'] }}</span>
                    </div>
                    <p class="text-sm font-extrabold text-blue-700">{{ $ins['nilai_utama'] }}</p>
                    <p class="text-xs text-slate-700 leading-relaxed"><strong>Alasan & Data:</strong> {{ $ins['alasan'] }}</p>
                    <p class="text-[11px] text-slate-500 italic">{{ $ins['data_pendukung'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 10.4 Tabel Monitoring & Ringkasan OAS/KMS/Laporan -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Transaksi Peminjaman Terbaru & Daftar Terlambat -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i data-lucide="activity" class="w-4 h-4 text-blue-600"></i> Monitoring Transaksi Peminjaman Terbaru &amp; Keterlambatan
                </h3>
                <a href="{{ route('mis.transaksi') }}" class="text-xs font-bold text-blue-600 hover:underline">Semua Transaksi →</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase text-slate-500">
                            <th class="py-2.5 px-3">Kode</th>
                            <th class="py-2.5 px-3">Peminjam</th>
                            <th class="py-2.5 px-3">Unit Perangkat</th>
                            <th class="py-2.5 px-3">Batas Kembali</th>
                            <th class="py-2.5 px-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($transaksiTerbaru as $trx)
                            <tr class="hover:bg-slate-50">
                                <td class="py-2.5 px-3 font-bold text-blue-600">
                                    <a href="{{ route('peminjaman.show', $trx->id_peminjaman) }}" class="hover:underline">{{ $trx->kode_peminjaman }}</a>
                                </td>
                                <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $trx->peminjam->nama ?? '-' }}</td>
                                <td class="py-2.5 px-3 text-slate-600 truncate max-w-[180px]">
                                    {{ $trx->detailPeminjaman->pluck('perangkat.kode_inventaris')->implode(', ') }}
                                </td>
                                <td class="py-2.5 px-3 text-slate-600">{{ $trx->tanggal_rencana_kembali->format('d M Y') }}</td>
                                <td class="py-2.5 px-3">
                                    @if($trx->is_terlambat)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Terlambat ({{ $trx->hari_terlambat_berjalan }} hr)</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">{{ $trx->status_label }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pintasan 7 Laporan Manajerial & Ringkasan OAS/KMS -->
        <div class="lg:col-span-5 space-y-5">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                        <i data-lucide="file-spreadsheet" class="w-4 h-4 text-blue-600"></i> Akses Cepat 7 Laporan Manajerial (PDF &amp; CSV)
                    </h3>
                    <a href="{{ route('mis.laporan') }}" class="text-xs font-bold text-blue-600 hover:underline">Buka Laporan</a>
                </div>
                <div class="divide-y divide-slate-100 text-xs">
                    @php
                        $jenisLap = [
                            'inventaris' => '1. Laporan Inventaris Perangkat',
                            'peminjaman' => '2. Laporan Transaksi Peminjaman',
                            'pengembalian' => '3. Laporan Transaksi Pengembalian',
                            'keterlambatan' => '4. Laporan Keterlambatan Pengembalian',
                            'kerusakan' => '5. Laporan Kerusakan Perangkat',
                            'pemeliharaan' => '6. Laporan Pemeliharaan Perangkat',
                            'penggunaan' => '7. Laporan Penggunaan Perangkat',
                        ];
                    @endphp
                    @foreach($jenisLap as $k => $lbl)
                        <div class="py-2 flex items-center justify-between">
                            <a href="{{ route('mis.laporan', ['jenis' => $k]) }}" class="font-semibold text-slate-800 hover:text-blue-600">{{ $lbl }}</a>
                            <div class="flex items-center gap-1.5">
                                <a href="{{ route('mis.laporan.pdf', ['jenis' => $k]) }}" class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 font-bold text-[10px] hover:bg-rose-100">PDF</a>
                                <a href="{{ route('mis.laporan.csv', ['jenis' => $k]) }}" class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold text-[10px] hover:bg-emerald-100">CSV</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Ringkasan OAS & KMS -->
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('oas.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs hover:border-blue-400 transition">
                    <p class="text-xs font-bold text-slate-500">Ringkasan Dokumen OAS</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $ringkasanOas['total_dokumen'] }} <span class="text-xs font-semibold text-slate-500">Dokumen</span></p>
                    <p class="text-[11px] text-emerald-600 font-semibold mt-0.5">{{ $ringkasanOas['dokumen_otomatis'] }} bukti otomatis TPS</p>
                </a>
                <a href="{{ route('kms.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs hover:border-blue-400 transition">
                    <p class="text-xs font-bold text-slate-500">Ringkasan Pengetahuan KMS</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $ringkasanKms['total_artikel'] }} <span class="text-xs font-semibold text-slate-500">Artikel</span></p>
                    <p class="text-[11px] text-blue-600 font-semibold mt-0.5">{{ $ringkasanKms['total_dibaca'] }} total pembacaan</p>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1 & 2. Line Chart Tren Peminjaman & Pengembalian
    new Chart(document.getElementById('chartTrenTransaksi'), {
        type: 'line',
        data: {
            labels: @json($trendLabels),
            datasets: [
                {
                    label: 'Tren Peminjaman',
                    data: @json($trendPinjam),
                    borderColor: '#2563EB',
                    backgroundColor: 'rgba(37, 99, 235, 0.12)',
                    fill: true,
                    tension: 0.35
                },
                {
                    label: 'Tren Pengembalian',
                    data: @json($trendKembali),
                    borderColor: '#16A34A',
                    backgroundColor: 'rgba(22, 163, 74, 0.1)',
                    fill: true,
                    tension: 0.35
                }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    // 3. Donut Chart Distribusi Status Perangkat
    new Chart(document.getElementById('chartDistribusiStatus'), {
        type: 'doughnut',
        data: {
            labels: @json(array_keys($distribusiStatus)),
            datasets: [{
                data: @json(array_values($distribusiStatus)),
                backgroundColor: ['#16A34A', '#2563EB', '#D97706']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });

    // 4. Donut Chart Distribusi Kondisi Perangkat
    new Chart(document.getElementById('chartDistribusiKondisi'), {
        type: 'doughnut',
        data: {
            labels: @json(array_keys($distribusiKondisi)),
            datasets: [{
                data: @json(array_values($distribusiKondisi)),
                backgroundColor: ['#16A34A', '#D97706', '#DC2626']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });

    // 5. Bar Chart Jumlah Perangkat Berdasarkan Kategori
    new Chart(document.getElementById('chartPerangkatKategori'), {
        type: 'bar',
        data: {
            labels: @json($kategoriStats->pluck('nama_kategori')),
            datasets: [{
                label: 'Unit Fisik',
                data: @json($kategoriStats->pluck('total_unit')),
                backgroundColor: '#2563EB',
                borderRadius: 6
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    // 6. Bar Chart Jumlah Kerusakan Berdasarkan Kategori
    new Chart(document.getElementById('chartKerusakanKategori'), {
        type: 'bar',
        data: {
            labels: @json($kerusakanPerKategori->pluck('nama_kategori')),
            datasets: [{
                label: 'Kasus Kerusakan',
                data: @json($kerusakanPerKategori->pluck('total_kerusakan')),
                backgroundColor: '#DC2626',
                borderRadius: 6
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    // 7. Horizontal Bar Chart Perangkat Paling Sering Dipinjam
    new Chart(document.getElementById('chartTopPerangkat'), {
        type: 'bar',
        data: {
            labels: @json($topPerangkat->map(fn($p) => $p->kode_inventaris . ' (' . $p->nama_perangkat . ')')),
            datasets: [{
                label: 'Frekuensi Dipinjam',
                data: @json($topPerangkat->pluck('total_dipinjam')),
                backgroundColor: '#4F46E5',
                borderRadius: 6
            }]
        },
        options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    // 8. Donut Chart Status Pemeliharaan Perangkat
    new Chart(document.getElementById('chartStatusPemeliharaan'), {
        type: 'doughnut',
        data: {
            labels: @json(array_keys($distribusiPemeliharaan)),
            datasets: [{
                data: @json(array_values($distribusiPemeliharaan)),
                backgroundColor: ['#D97706', '#0284C7', '#16A34A']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });
});
</script>
@endpush
