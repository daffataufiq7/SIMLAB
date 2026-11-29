@extends('layouts.app')

@section('title', 'Dashboard Operasional Petugas Laboratorium')

@section('content')
<div class="space-y-6">
    <!-- Hero Operational Banner -->
    <div class="banner-lab rounded-2xl p-6 lg:p-7 border border-blue-200 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shrink-0 shadow-md">
                <i data-lucide="cpu" class="w-8 h-8"></i>
            </div>
            <div>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-600/10 text-blue-700 border border-blue-300">
                    Dashboard Operasional TPS • OAS • KMS
                </span>
                <h1 class="text-xl lg:text-2xl font-extrabold text-slate-900 mt-1">
                    Selamat Datang di SIMLAB, {{ $user->nama }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 mt-0.5">
                    Kelola inventaris unit fisik, verifikasi pengajuan peminjaman, catat pengembalian &amp; pemeriksaan kondisi, serta kelola dokumen OAS.
                </p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('inventaris.create') }}" class="px-3.5 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-800 border border-slate-200 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition">
                <i data-lucide="plus-circle" class="w-4 h-4 text-blue-600"></i> Tambah Perangkat
            </a>
            <a href="{{ route('peminjaman.verifikasi') }}" class="px-3.5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-md shadow-blue-600/20 transition">
                <i data-lucide="clipboard-check" class="w-4 h-4"></i> Verifikasi ({{ $menungguVerifikasi->count() }})
            </a>
            <a href="{{ route('pengembalian.index') }}" class="px-3.5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-sm transition">
                <i data-lucide="corner-up-left" class="w-4 h-4"></i> Proses Pengembalian
            </a>
        </div>
    </div>

    <!-- 4 Main Inventory & Transaction KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('inventaris.index') }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-blue-400 transition shadow-xs flex items-center justify-between group">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <i data-lucide="monitor" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Total Perangkat</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $totalPerangkat }}</p>
                    <p class="text-[11px] font-semibold text-blue-600 mt-0.5">Unit fisik terdaftar</p>
                </div>
            </div>
            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:text-blue-600"></i>
        </a>

        <a href="{{ route('inventaris.index', ['status' => 'tersedia']) }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-emerald-400 transition shadow-xs flex items-center justify-between group">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Perangkat Tersedia</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $perangkatTersedia }}</p>
                    <p class="text-[11px] font-semibold text-emerald-600 mt-0.5">
                        {{ $totalPerangkat > 0 ? round(($perangkatTersedia / $totalPerangkat) * 100, 1) : 0 }}% siap dipinjam
                    </p>
                </div>
            </div>
            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:text-emerald-600"></i>
        </a>

        <a href="{{ route('inventaris.index', ['status' => 'dipinjam']) }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-purple-400 transition shadow-xs flex items-center justify-between group">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                    <i data-lucide="calendar-clock" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Perangkat Dipinjam</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $perangkatDipinjam }}</p>
                    <p class="text-[11px] text-purple-700 font-semibold mt-0.5">{{ $peminjamanAktifCount }} transaksi aktif</p>
                </div>
            </div>
            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:text-purple-600"></i>
        </a>

        <a href="{{ route('pemeliharaan.index') }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-amber-400 transition shadow-xs flex items-center justify-between group">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <i data-lucide="wrench" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Dalam Perbaikan</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $perangkatPerbaikan }}</p>
                    <p class="text-[11px] text-amber-700 font-semibold mt-0.5">Tidak dapat dipinjam</p>
                </div>
            </div>
            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:text-amber-600"></i>
        </a>
    </div>

    <!-- Quick Access & 7-Day Activity Chart -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Akses Cepat Operasional -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i data-lucide="zap" class="w-4 h-4 text-blue-600"></i> Akses Cepat Operasional
                </h2>
                <span class="text-[11px] text-slate-400">Modul Terintegrasi</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                <a href="{{ route('inventaris.index') }}" class="p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/40 text-center space-y-2 transition group">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto group-hover:bg-blue-600 group-hover:text-white transition">
                        <i data-lucide="database" class="w-5 h-5"></i>
                    </div>
                    <p class="text-xs font-bold text-slate-800">Data Inventaris</p>
                </a>

                <a href="{{ route('peminjaman.verifikasi') }}" class="p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/40 text-center space-y-2 transition group">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto group-hover:bg-amber-500 group-hover:text-white transition">
                        <i data-lucide="clipboard-check" class="w-5 h-5"></i>
                    </div>
                    <p class="text-xs font-bold text-slate-800">Verifikasi Pinjam</p>
                </a>

                <a href="{{ route('pengembalian.index') }}" class="p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/40 text-center space-y-2 transition group">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto group-hover:bg-emerald-600 group-hover:text-white transition">
                        <i data-lucide="corner-up-left" class="w-5 h-5"></i>
                    </div>
                    <p class="text-xs font-bold text-slate-800">Pengembalian</p>
                </a>

                <a href="{{ route('pemeliharaan.index') }}" class="p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/40 text-center space-y-2 transition group">
                    <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto group-hover:bg-rose-600 group-hover:text-white transition">
                        <i data-lucide="wrench" class="w-5 h-5"></i>
                    </div>
                    <p class="text-xs font-bold text-slate-800">Pemeliharaan</p>
                </a>

                <a href="{{ route('oas.index') }}" class="p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/40 text-center space-y-2 transition group">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto group-hover:bg-indigo-600 group-hover:text-white transition">
                        <i data-lucide="file-text" class="w-5 h-5"></i>
                    </div>
                    <p class="text-xs font-bold text-slate-800">Dokumen OAS</p>
                </a>

                <a href="{{ route('kms.index') }}" class="p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/40 text-center space-y-2 transition group">
                    <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center mx-auto group-hover:bg-teal-600 group-hover:text-white transition">
                        <i data-lucide="book-open" class="w-5 h-5"></i>
                    </div>
                    <p class="text-xs font-bold text-slate-800">Panduan KMS</p>
                </a>
            </div>

            <!-- Alert Keterlambatan -->
            <div class="p-4 rounded-xl border {{ $transaksiTerlambat->count() > 0 ? 'bg-rose-50 border-rose-200' : 'bg-emerald-50 border-emerald-200' }} flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg {{ $transaksiTerlambat->count() > 0 ? 'bg-rose-600 text-white' : 'bg-emerald-600 text-white' }} flex items-center justify-center shrink-0">
                        <i data-lucide="{{ $transaksiTerlambat->count() > 0 ? 'alert-triangle' : 'shield-check' }}" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-900">
                            {{ $transaksiTerlambat->count() }} Transaksi Melewati Batas Pengembalian
                        </p>
                        <p class="text-[11px] text-slate-600">
                            {{ $transaksiTerlambat->count() > 0 ? 'Perlu tindak lanjut pengembalian segera.' : 'Seluruh peminjaman aktif tepat waktu.' }}
                        </p>
                    </div>
                </div>
                <a href="{{ route('peminjaman.index', ['status' => 'terlambat']) }}" class="text-xs font-bold text-blue-600 hover:underline shrink-0">Cek →</a>
            </div>
        </div>

        <!-- Grafik Aktivitas Laboratorium 7 Hari Terakhir -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                        <i data-lucide="bar-chart-2" class="w-4 h-4 text-blue-600"></i> Grafik Aktivitas Laboratorium (7 Hari Terakhir)
                    </h2>
                    <p class="text-xs text-slate-500">Perbandingan transaksi peminjaman dan pengembalian perangkat harian</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-[11px] font-semibold">Real-time Database</span>
            </div>
            <div class="h-56">
                <canvas id="petugasActivityChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Bottom Grid: Pengajuan Menunggu Verifikasi & Aktivitas Operasional Terbaru -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                        <i data-lucide="clock" class="w-4 h-4 text-amber-500"></i> Antrean Pengajuan Menunggu Verifikasi ({{ $menungguVerifikasi->count() }})
                    </h2>
                    <p class="text-xs text-slate-500">Verifikasi ketersediaan perangkat fisik sebelum menyerahkan perangkat ke peminjam</p>
                </div>
                <a href="{{ route('peminjaman.verifikasi') }}" class="text-xs font-bold text-blue-600 hover:underline">Buka Halaman Verifikasi →</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase text-slate-500">
                            <th class="py-2.5 px-3">Kode</th>
                            <th class="py-2.5 px-3">Peminjam</th>
                            <th class="py-2.5 px-3">Perangkat</th>
                            <th class="py-2.5 px-3">Periode</th>
                            <th class="py-2.5 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($menungguVerifikasi->take(5) as $item)
                            <tr class="hover:bg-slate-50">
                                <td class="py-2.5 px-3 font-bold text-slate-900">{{ $item->kode_peminjaman }}</td>
                                <td class="py-2.5 px-3">
                                    <p class="font-bold text-slate-800">{{ $item->peminjam->nama ?? '-' }}</p>
                                    <p class="text-[10px] text-slate-500">{{ $item->peminjam->nim_nip ?? '-' }}</p>
                                </td>
                                <td class="py-2.5 px-3">
                                    @foreach($item->detailPeminjaman as $det)
                                        <span class="inline-block px-2 py-0.5 rounded bg-blue-50 text-blue-700 font-semibold text-[11px] mr-1 mb-0.5">
                                            {{ $det->perangkat->kode_inventaris ?? '' }} ({{ $det->perangkat->nama_perangkat ?? '' }})
                                        </span>
                                    @endforeach
                                </td>
                                <td class="py-2.5 px-3 text-slate-600">
                                    {{ $item->tanggal_pinjam->format('d M') }} – {{ $item->tanggal_rencana_kembali->format('d M Y') }}
                                </td>
                                <td class="py-2.5 px-3 text-right">
                                    <a href="{{ route('peminjaman.show', $item->id_peminjaman) }}"
                                       class="px-2.5 py-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold text-[11px]">
                                        Periksa
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400">Tidak ada pengajuan yang menunggu verifikasi saat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i data-lucide="activity" class="w-4 h-4 text-blue-600"></i> Aktivitas Transaksi Terbaru
                </h2>
                <a href="{{ route('peminjaman.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Lihat Semua</a>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach($aktivitasTerbaru as $akt)
                    <a href="{{ route('peminjaman.show', $akt->id_peminjaman) }}" class="py-2.5 flex items-center justify-between gap-3 hover:bg-slate-50 px-2 -mx-2 rounded-lg transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0
                                {{ $akt->status_peminjaman === 'selesai' ? 'bg-emerald-100 text-emerald-600' : ($akt->status_peminjaman === 'dipinjam' ? 'bg-blue-100 text-blue-600' : ($akt->status_peminjaman === 'ditolak' ? 'bg-rose-100 text-rose-600' : 'bg-amber-100 text-amber-600')) }}">
                                <i data-lucide="{{ $akt->status_peminjaman === 'selesai' ? 'check-circle' : 'arrow-right-left' }}" class="w-4 h-4"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-800 truncate">
                                    {{ $akt->kode_peminjaman }} • {{ $akt->peminjam->nama ?? '-' }}
                                </p>
                                <p class="text-[11px] text-slate-500 truncate">
                                    {{ $akt->detailPeminjaman->pluck('perangkat.nama_perangkat')->implode(', ') }}
                                </p>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold shrink-0
                            {{ $akt->status_peminjaman === 'selesai' ? 'bg-emerald-50 text-emerald-700' : ($akt->status_peminjaman === 'dipinjam' ? 'bg-blue-50 text-blue-700' : ($akt->status_peminjaman === 'ditolak' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700')) }}">
                            {{ $akt->status_label }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('petugasActivityChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($labels7Hari),
                    datasets: [
                        {
                            label: 'Peminjaman',
                            data: @json($dataPinjam7Hari),
                            borderColor: '#2563EB',
                            backgroundColor: 'rgba(37, 99, 235, 0.12)',
                            fill: true,
                            tension: 0.35,
                            pointRadius: 4
                        },
                        {
                            label: 'Pengembalian',
                            data: @json($dataKembali7Hari),
                            borderColor: '#16A34A',
                            backgroundColor: 'rgba(22, 163, 74, 0.1)',
                            fill: true,
                            tension: 0.35,
                            pointRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'top' } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });
        }
    });
</script>
@endpush
