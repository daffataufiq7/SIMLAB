@extends('layouts.app')

@section('title', 'Pemberitahuan Sistem')

@section('breadcrumb')
    <span class="text-slate-800 font-semibold">Pemberitahuan Sistem (OAS)</span>
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-5">
    <div class="banner-lab rounded-2xl p-6 border border-blue-200 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center shadow-md">
                <i data-lucide="bell-ring" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Pusat Pemberitahuan Sistem (OAS)</h1>
                <p class="text-xs text-slate-600 mt-0.5">Notifikasi otomatis yang dihasilkan secara real-time berdasarkan status transaksi peminjaman, pengembalian, keterlambatan, dan pemeliharaan perangkat.</p>
            </div>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-bold bg-white text-blue-700 border border-blue-200 shadow-2xs">
            {{ count($notifikasi) }} Pemberitahuan
        </span>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 divide-y divide-slate-100 shadow-xs overflow-hidden">
        @forelse($notifikasi as $item)
            <a href="{{ $item['url'] }}" class="p-4 sm:p-5 flex items-start justify-between gap-4 hover:bg-slate-50 transition">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0
                        {{ $item['tipe'] === 'danger' ? 'bg-rose-100 text-rose-600' : ($item['tipe'] === 'warning' ? 'bg-amber-100 text-amber-600' : ($item['tipe'] === 'success' ? 'bg-emerald-100 text-emerald-600' : 'bg-blue-100 text-blue-600')) }}">
                        <i data-lucide="{{ $item['ikon'] }}" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-bold text-slate-900">{{ $item['judul'] }}</h3>
                            <span class="text-[11px] text-slate-400">• {{ \Carbon\Carbon::parse($item['waktu'])->format('d M Y, H:i') }}</span>
                        </div>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $item['pesan'] }}</p>
                    </div>
                </div>
                <span class="text-xs font-semibold text-blue-600 shrink-0 flex items-center gap-1">
                    Detail <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </span>
            </a>
        @empty
            <div class="py-14 text-center space-y-2">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                    <i data-lucide="bell-off" class="w-6 h-6"></i>
                </div>
                <p class="text-sm font-bold text-slate-700">Tidak Ada Pemberitahuan</p>
                <p class="text-xs text-slate-500">Seluruh aktivitas transaksi Anda akan muncul secara otomatis di halaman ini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
