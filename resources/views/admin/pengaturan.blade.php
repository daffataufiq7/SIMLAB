@extends('layouts.app')

@section('title', 'Pengaturan & Konfigurasi Sistem')

@section('breadcrumb')
    <span class="text-slate-800 font-semibold">Administrasi &gt; Pengaturan Sistem</span>
@endsection

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="banner-lab rounded-2xl p-6 border border-blue-200 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shrink-0 shadow-md">
                <i data-lucide="settings" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Pengaturan Sistem &amp; Status Integrasi Database SIMLAB</h1>
                <p class="text-xs text-slate-600 mt-0.5">
                    Informasi parameter operasional laboratorium, arsitektur 9 tabel utama BAB V, dan integrasi 4 komponen Sistem Informasi.
                </p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <i data-lucide="building-2" class="w-4 h-4 text-blue-600"></i> Identitas Institusi &amp; Parameter Laboratorium
            </h2>
            <div class="space-y-2.5 text-xs divide-y divide-slate-100">
                <div class="flex justify-between pt-2">
                    <span class="text-slate-500">Nama Aplikasi</span>
                    <span class="font-bold text-slate-900">SIMLAB – Sistem Informasi Manajemen Laboratorium Komputer</span>
                </div>
                <div class="flex justify-between pt-2">
                    <span class="text-slate-500">Institusi Akademik</span>
                    <span class="font-bold text-slate-800">Program Studi Teknologi Informasi, FT UNY</span>
                </div>
                <div class="flex justify-between pt-2">
                    <span class="text-slate-500">Mata Kuliah</span>
                    <span class="font-semibold text-slate-800">Manajemen Sistem Informasi (PBL 2026)</span>
                </div>
                <div class="flex justify-between pt-2">
                    <span class="text-slate-500">Aturan Unit Inventaris</span>
                    <span class="font-bold text-emerald-700">1 Record = 1 Unit Fisik Unik</span>
                </div>
                <div class="flex justify-between pt-2">
                    <span class="text-slate-500">Kebijakan Keterlambatan</span>
                    <span class="font-semibold text-slate-700">Tracking Hari Keterlambatan (Tanpa Denda Finansial)</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <i data-lucide="database" class="w-4 h-4 text-blue-600"></i> Status 9 Tabel Utama Database MySQL (BAB V)
            </h2>
            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="text-slate-500">1. users</p>
                    <p class="text-lg font-extrabold text-slate-900">{{ $stats['users'] }} Record</p>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="text-slate-500">2. kategori_perangkat</p>
                    <p class="text-lg font-extrabold text-slate-900">{{ $stats['kategori'] }} Record</p>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="text-slate-500">3. perangkat</p>
                    <p class="text-lg font-extrabold text-slate-900">{{ $stats['perangkat'] }} Unit Fisik</p>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="text-slate-500">4–6. Transaksi TPS</p>
                    <p class="text-lg font-extrabold text-slate-900">{{ $stats['peminjaman'] }} Transaksi</p>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="text-slate-500">8. dokumen (OAS)</p>
                    <p class="text-lg font-extrabold text-slate-900">{{ $stats['dokumen'] }} Dokumen</p>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="text-slate-500">9. artikel_kms (KMS)</p>
                    <p class="text-lg font-extrabold text-slate-900">{{ $stats['artikel'] }} Artikel</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
