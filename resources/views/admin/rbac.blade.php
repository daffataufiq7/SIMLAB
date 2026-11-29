@extends('layouts.app')

@section('title', 'Pembagian Hak Akses (RBAC)')

@section('breadcrumb')
    <span class="text-slate-800 font-semibold">Administrasi &gt; Hak Akses (RBAC)</span>
@endsection

@section('content')
<div class="space-y-6">
    <div class="banner-lab rounded-2xl p-6 border border-blue-200 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shrink-0 shadow-md">
                <i data-lucide="shield-check" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Matriks Pembagian Hak Akses (Role-Based Access Control)</h1>
                <p class="text-xs text-slate-600 mt-0.5">
                    Dokumentasi otorisasi keempat role SIMLAB yang ditegakkan pada antarmuka Blade dan dilindungi melalui <code>RoleMiddleware</code> pada route &amp; endpoint backend.
                </p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-[#142B49] text-white text-[11px] font-bold uppercase">
                    <th class="py-3 px-4">Modul &amp; Fitur Sistem</th>
                    <th class="py-3 px-4 text-center">Mahasiswa ({{ $roleCounts['mahasiswa'] }})</th>
                    <th class="py-3 px-4 text-center">Petugas Lab ({{ $roleCounts['petugas'] }})</th>
                    <th class="py-3 px-4 text-center">Kepala Lab ({{ $roleCounts['kepala_lab'] }})</th>
                    <th class="py-3 px-4 text-center">Admin Sistem ({{ $roleCounts['admin'] }})</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @php
                    $matrix = [
                        ['TPS: Lihat Katalog & Ketersediaan Perangkat', '✓ Penuh', '✓ Penuh', '✓ Monitoring', '✓ Lihat'],
                        ['TPS: Kelola Inventaris (Tambah/Edit/Nonaktif)', '✕ Ditolak (403)', '✓ Penuh', '✕ Hanya Pantau', '✕ Fokus Admin'],
                        ['TPS: Ajukan Peminjaman Perangkat Fisik', '✓ Penuh', '✓ Input Langsung', '✕ Ditolak', '✕ Ditolak'],
                        ['TPS: Verifikasi (Setujui/Tolak) Peminjaman', '✕ Ditolak (403)', '✓ Penuh', '✕ Hanya Pantau', '✕ Ditolak'],
                        ['TPS: Konfirmasi & Pemeriksaan Pengembalian', '✓ Ajukan Kembali', '✓ Penuh', '✕ Hanya Pantau', '✕ Ditolak'],
                        ['TPS: Pencatatan Kerusakan & Pemeliharaan', '✕ Ditolak (403)', '✓ Penuh', '✓ Monitoring', '✕ Ditolak'],
                        ['OAS: Bukti Transaksi PDF & Dokumen Internal', '✓ Bukti Milik Sendiri & SOP', '✓ Kelola Penuh', '✓ Akses Semua', '✓ Kelola'],
                        ['KMS: Baca Panduan, SOP & Troubleshooting', '✓ Baca Publik', '✓ Baca & Kelola', '✓ Baca Semua', '✓ Baca & Kelola'],
                        ['KMS: Tambah, Edit & Publikasi Artikel KMS', '✕ Ditolak (403)', '✓ Penuh', '✕ Monitoring', '✓ Penuh'],
                        ['MIS: Dashboard Eksekutif, DSS & 8 Grafik', '✕ Ditolak (403)', '✕ Operasional', '✓ Penuh', '✕ Admin Sistem'],
                        ['MIS: Cetak & Ekspor 7 Laporan (PDF & CSV)', '✕ Ditolak (403)', '✕ Ditolak', '✓ Penuh', '✕ Ditolak'],
                        ['Admin: Manajemen Pengguna, Role & Data Master', '✕ Ditolak (403)', '✕ Ditolak', '✕ Ditolak', '✓ Penuh'],
                    ];
                @endphp
                @foreach($matrix as $row)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3 px-4 font-bold text-slate-900">{{ $row[0] }}</td>
                        @for($i = 1; $i <= 4; $i++)
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ str_starts_with($row[$i], '✓') ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $row[$i] }}
                                </span>
                            </td>
                        @endfor
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
