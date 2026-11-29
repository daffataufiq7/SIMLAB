@extends('layouts.app')

@section('title', $judulLaporan . ' — Laporan MIS SIMLAB')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard MIS</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
    <span class="text-slate-800 font-semibold">{{ $judulLaporan }}</span>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header Banner with Print, PDF, and CSV Export Buttons -->
    <div class="banner-lab rounded-2xl p-6 border border-blue-200 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shrink-0 shadow-md">
                <i data-lucide="file-spreadsheet" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">{{ $judulLaporan }}</h1>
                <p class="text-xs text-slate-600 mt-0.5">
                    Periode Laporan: <strong>{{ $periodeLabel }}</strong> • Tanggal Pembuatan: <strong>{{ now()->format('d/m/Y H:i') }} WIB</strong>
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <button type="button" onclick="window.print()"
                    class="px-3.5 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-bold flex items-center gap-1.5 shadow-2xs">
                <i data-lucide="printer" class="w-4 h-4 text-slate-600"></i> Cetak Laporan
            </button>
            <a href="{{ route('mis.laporan.pdf', request()->query()) }}"
               class="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-sm">
                <i data-lucide="file-down" class="w-4 h-4"></i> Export PDF
            </a>
            <a href="{{ route('mis.laporan.csv', request()->query()) }}"
               class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-sm">
                <i data-lucide="sheet" class="w-4 h-4"></i> Export CSV
            </a>
        </div>
    </div>

    <!-- 7 Report Type Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1">
        @foreach($daftarJenis as $key => $label)
            <a href="{{ route('mis.laporan', ['jenis' => $key, 'dari' => $dari, 'sampai' => $sampai]) }}"
               class="px-3.5 py-2 rounded-xl text-xs font-bold shrink-0 border transition {{ $jenis === $key ? 'bg-[#2563EB] text-white border-blue-600 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form action="{{ route('mis.laporan') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <input type="hidden" name="jenis" value="{{ $jenis }}">
            <div class="sm:col-span-3">
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Tanggal Mulai</label>
                <input type="date" name="dari" value="{{ $dari }}" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
            </div>
            <div class="sm:col-span-3">
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Tanggal Akhir</label>
                <input type="date" name="sampai" value="{{ $sampai }}" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
            </div>
            <div class="sm:col-span-4">
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Filter Kategori Perangkat</label>
                <select name="kategori" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                    <option value="">Semua Kategori Perangkat</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id_kategori }}" {{ $kategoriId == $kat->id_kategori ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold">
                    Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Summary Cards for the Selected Report -->
    @if(!empty($ringkasan))
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach($ringkasan as $label => $val)
                <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
                    <p class="text-xs font-semibold text-slate-500">{{ $label }}</p>
                    <p class="text-xl font-extrabold text-slate-900 mt-1">{{ $val }}</p>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Report Table -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-900">{{ $judulLaporan }}</h2>
            <span class="text-xs text-slate-500">Total {{ count($rows) }} baris data</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-[#142B49] text-white text-[11px] font-bold uppercase">
                        @foreach($headers as $h)
                            <th class="py-3 px-3">{{ $h }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($rows as $row)
                        <tr class="hover:bg-slate-50">
                            @foreach($row as $idx => $cell)
                                <td class="py-2.5 px-3 {{ $idx === 1 ? 'font-bold text-slate-900' : 'text-slate-700' }}">
                                    {{ $cell }}
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($headers) }}" class="py-10 text-center text-slate-400">
                                Tidak ada data laporan pada rentang filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
