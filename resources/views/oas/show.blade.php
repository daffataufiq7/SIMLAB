@extends('layouts.app')

@section('title', 'Preview Dokumen OAS - ' . $dokumen->kode_dokumen)

@section('breadcrumb')
    @if(in_array(auth()->user()->role, ['petugas', 'kepala_lab', 'admin'], true))
        <a href="{{ route('oas.index') }}" class="hover:text-blue-600">Modul OAS</a>
        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
    @endif
    <span class="text-slate-800 font-semibold">Preview Dokumen {{ $dokumen->kode_dokumen }}</span>
@endsection

@section('content')
@php $canEdit = in_array(auth()->user()->role, ['petugas', 'admin'], true); @endphp
<div class="max-w-5xl mx-auto space-y-6" x-data="{ editMode: false }">
    <!-- Header Action Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center shrink-0 font-extrabold text-sm">
                {{ $dokumen->tipe_file }}
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-md bg-slate-900 text-white text-xs font-extrabold">{{ $dokumen->kode_dokumen }}</span>
                    <span class="px-2.5 py-0.5 rounded-md bg-blue-50 text-blue-700 text-xs font-bold">{{ $dokumen->kategori_label }}</span>
                    @if($dokumen->is_otomatis)
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">Dokumen Otomatis TPS</span>
                    @endif
                </div>
                <h1 class="text-xl font-extrabold text-slate-900 mt-1.5">{{ $dokumen->judul_dokumen }}</h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    File: <strong>{{ $dokumen->nama_file }}</strong> ({{ $dokumen->ukuran_format }}) •
                    Tanggal: <strong>{{ $dokumen->tanggal_dokumen->format('d M Y') }}</strong> •
                    Pengunggah: <strong>{{ $dokumen->pengunggah->nama ?? '-' }}</strong>
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            @if($canEdit)
                <button type="button" @click="editMode = !editMode"
                        class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center gap-1.5">
                    <i data-lucide="pencil" class="w-4 h-4"></i> Edit Metadata
                </button>
            @endif
            <a href="{{ route('oas.download', $dokumen->id_dokumen) }}"
               class="px-5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-600/20 flex items-center gap-2 transition">
                <i data-lucide="download" class="w-4 h-4"></i> Unduh File ({{ $dokumen->tipe_file }})
            </a>
        </div>
    </div>

    <!-- Edit Metadata Form -->
    @if($canEdit)
        <form x-show="editMode" x-cloak action="{{ route('oas.update', $dokumen->id_dokumen) }}" method="POST"
              class="bg-white rounded-2xl border border-blue-200 p-5 shadow-xs space-y-4">
            @csrf
            @method('PUT')
            <h3 class="text-sm font-bold text-slate-900">Edit Informasi Dokumen OAS</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Dokumen *</label>
                    <input type="text" name="judul_dokumen" value="{{ $dokumen->judul_dokumen }}" required
                           class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kategori *</label>
                    <select name="kategori_dokumen" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                        @foreach(\App\Models\Dokumen::daftarKategori() as $k => $v)
                            <option value="{{ $k }}" {{ $dokumen->kategori_dokumen === $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Dokumen *</label>
                    <input type="date" name="tanggal_dokumen" value="{{ $dokumen->tanggal_dokumen->format('Y-m-d') }}" required
                           class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi</label>
                    <input type="text" name="deskripsi" value="{{ $dokumen->deskripsi }}"
                           class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                </div>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" @click="editMode = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 text-white text-xs font-bold">Simpan Perubahan</button>
            </div>
        </form>
    @endif

    <!-- Live Document Paper Preview -->
    <div class="bg-white rounded-2xl border border-slate-300 p-8 lg:p-10 shadow-md space-y-6">
        <!-- Kop Surat Laboratorium -->
        <div class="border-b-2 border-[#142B49] pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-extrabold text-[#142B49]">SIMLAB – SISTEM INFORMASI MANAJEMEN LABORATORIUM KOMPUTER</h2>
                <p class="text-xs text-slate-600">Program Studi Teknologi Informasi, Fakultas Teknik, Universitas Negeri Yogyakarta</p>
                <p class="text-[11px] text-slate-500">Modul Office Automation System (OAS) — Pratinjau Dokumen Resmi</p>
            </div>
            <div class="text-right text-xs">
                <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-800 font-extrabold">{{ $dokumen->kode_dokumen }}</span>
            </div>
        </div>

        @if($dokumen->peminjaman)
            @php $p = $dokumen->peminjaman; @endphp
            <div class="text-center space-y-1">
                <h3 class="text-sm font-extrabold uppercase underline text-slate-900">
                    {{ $dokumen->kategori_dokumen === 'formulir_pengembalian' ? 'BUKTI PENGEMBALIAN & PEMERIKSAAN PERANGKAT' : 'BUKTI PEMINJAMAN PERANGKAT LABORATORIUM' }}
                </h3>
                <p class="text-xs text-slate-500">Identitas Transaksi TPS: <strong>{{ $p->kode_peminjaman }}</strong></p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs bg-slate-50 p-4 rounded-xl border border-slate-200">
                <div><strong>Nama Peminjam:</strong> {{ $p->peminjam->nama ?? '-' }}</div>
                <div><strong>Tanggal Peminjaman:</strong> {{ $p->tanggal_pinjam->format('d/m/Y') }}</div>
                <div><strong>NIM / NIP:</strong> {{ $p->peminjam->nim_nip ?? '-' }}</div>
                <div><strong>Rencana Pengembalian:</strong> {{ $p->tanggal_rencana_kembali->format('d/m/Y') }}</div>
                <div><strong>Keperluan:</strong> {{ $p->keperluan }}</div>
                <div><strong>Status Transaksi TPS:</strong> <span class="font-bold text-blue-700">{{ $p->status_label }}</span></div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse border border-slate-200 text-xs">
                    <thead>
                        <tr class="bg-[#142B49] text-white">
                            <th class="py-2.5 px-3 border border-slate-300">No</th>
                            <th class="py-2.5 px-3 border border-slate-300">Kode Inventaris</th>
                            <th class="py-2.5 px-3 border border-slate-300">Nama Perangkat</th>
                            <th class="py-2.5 px-3 border border-slate-300">Kategori</th>
                            <th class="py-2.5 px-3 border border-slate-300">Lokasi</th>
                            <th class="py-2.5 px-3 border border-slate-300">Status / Kondisi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($p->detailPeminjaman as $idx => $det)
                            <tr>
                                <td class="py-2 px-3 border border-slate-200">{{ $idx + 1 }}</td>
                                <td class="py-2 px-3 border border-slate-200 font-bold">{{ $det->perangkat->kode_inventaris ?? '-' }}</td>
                                <td class="py-2 px-3 border border-slate-200">{{ $det->perangkat->nama_perangkat ?? '-' }}</td>
                                <td class="py-2 px-3 border border-slate-200">{{ $det->perangkat->kategori->nama_kategori ?? '-' }}</td>
                                <td class="py-2 px-3 border border-slate-200">{{ $det->perangkat->lokasi ?? '-' }}</td>
                                <td class="py-2 px-3 border border-slate-200">
                                    @if($det->pengembalian)
                                        Dikembalikan ({{ $det->pengembalian->kondisi_kembali_label }} - {{ $det->pengembalian->tanggal_kembali->format('d/m/Y') }})
                                    @else
                                        {{ $det->status_item_label }} (Kondisi Awal: {{ ucfirst($det->kondisi_awal) }})
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @elseif($dokumen->pemeliharaan)
            @php $m = $dokumen->pemeliharaan; @endphp
            <div class="text-center space-y-1">
                <h3 class="text-sm font-extrabold uppercase underline text-slate-900">DOKUMENTASI KERUSAKAN & PEMELIHARAAN PERANGKAT</h3>
                <p class="text-xs text-slate-500">Kode Pemeliharaan TPS: <strong>{{ $m->kode_pemeliharaan }}</strong></p>
            </div>
            <div class="text-xs space-y-2 bg-slate-50 p-4 rounded-xl border border-slate-200">
                <p><strong>Unit Perangkat:</strong> {{ $m->perangkat->kode_inventaris ?? '-' }} — {{ $m->perangkat->nama_perangkat ?? '-' }}</p>
                <p><strong>Tanggal Pemeriksaan:</strong> {{ $m->tanggal_pemeriksaan->format('d/m/Y') }}</p>
                <p><strong>Deskripsi Kerusakan:</strong> {{ $m->deskripsi_kerusakan }}</p>
                <p><strong>Tindakan Perbaikan:</strong> {{ $m->tindakan_perbaikan ?: '-' }}</p>
                <p><strong>Status Penanganan:</strong> {{ $m->status_label }} ({{ $m->hasil_akhir_label }})</p>
            </div>
        @else
            <div class="space-y-3 text-xs text-slate-700 leading-relaxed">
                <h3 class="text-sm font-extrabold text-slate-900">{{ $dokumen->judul_dokumen }}</h3>
                <p>{{ $dokumen->deskripsi ?: 'Dokumen administrasi resmi Laboratorium Komputer Program Studi Teknologi Informasi FT UNY.' }}</p>
            </div>
        @endif

        <div class="pt-6 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
            <span>Diarsipkan pada Modul OAS SIMLAB</span>
            <span>Penanggung Jawab: <strong>{{ $dokumen->pengunggah->nama ?? 'Petugas Laboratorium' }}</strong></span>
        </div>
    </div>
</div>
@endsection
