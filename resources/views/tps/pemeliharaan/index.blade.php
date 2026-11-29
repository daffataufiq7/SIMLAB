@extends('layouts.app')

@section('title', 'Kerusakan & Pemeliharaan Perangkat')

@section('breadcrumb')
    <span class="text-slate-800 font-semibold">Kerusakan & Pemeliharaan Perangkat (TPS ↔ KMS ↔ OAS)</span>
@endsection

@section('content')
@php $isPetugas = auth()->user()->role === 'petugas'; @endphp
<div class="space-y-6"
     x-data="{
         showAddModal: false,
         editItem: null,
         openEdit(item) {
             this.editItem = item;
         }
     }">

    <!-- Banner -->
    <div class="banner-lab rounded-2xl p-6 border border-blue-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shrink-0 shadow-md">
                <i data-lucide="wrench" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Pengelolaan Kerusakan & Pemeliharaan Perangkat</h1>
                <p class="text-xs text-slate-600 mt-0.5">
                    Catat pemeriksaan teknis, perbarui tindakan perbaikan dengan referensi panduan KMS, dan buat dokumentasi pemeliharaan resmi pada OAS.
                </p>
            </div>
        </div>
        @if($isPetugas)
            <button type="button" @click="showAddModal = true"
                    class="px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold flex items-center gap-2 shadow-md shadow-blue-600/20 shrink-0">
                <i data-lucide="plus-circle" class="w-4 h-4"></i> Catat Kerusakan / Pemeliharaan Baru
            </button>
        @endif
    </div>

    <!-- 4 KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('pemeliharaan.index', ['status' => 'menunggu_penanganan']) }}" class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <i data-lucide="clock" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500">Menunggu Penanganan</p>
                <p class="text-2xl font-extrabold text-slate-900">{{ $menungguCount }}</p>
            </div>
        </a>

        <a href="{{ route('pemeliharaan.index', ['status' => 'dalam_proses']) }}" class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <i data-lucide="settings" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500">Dalam Proses Perbaikan</p>
                <p class="text-2xl font-extrabold text-slate-900">{{ $prosesCount }}</p>
            </div>
        </a>

        <a href="{{ route('pemeliharaan.index', ['status' => 'selesai']) }}" class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <i data-lucide="check-circle-2" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500">Pemeliharaan Selesai</p>
                <p class="text-2xl font-extrabold text-slate-900">{{ $selesaiCount }}</p>
            </div>
        </a>

        <div class="bg-white rounded-2xl p-5 border border-rose-200 bg-rose-50/30 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                <i data-lucide="shield-alert" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-xs font-semibold text-rose-700">Unit Dalam Perbaikan</p>
                <p class="text-2xl font-extrabold text-rose-800">{{ $perangkatPerbaikanCount }} <span class="text-xs font-bold">Unit</span></p>
            </div>
        </div>
    </div>

    <!-- Main Grid: Left Maintenance Table (8 cols) & Right KMS Integration Panel (4 cols) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <h2 class="text-base font-bold text-slate-900">Daftar Pemeriksaan & Pemeliharaan Perangkat</h2>
                <form action="{{ route('pemeliharaan.index') }}" method="GET" class="flex items-center gap-2">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode, perangkat, kerusakan..."
                           class="px-3 py-1.5 text-xs rounded-xl border border-slate-200">
                    <select name="status" onchange="this.form.submit()" class="px-3 py-1.5 text-xs rounded-xl border border-slate-200">
                        <option value="">Semua Status</option>
                        <option value="menunggu_penanganan" {{ request('status') === 'menunggu_penanganan' ? 'selected' : '' }}>Menunggu Penanganan</option>
                        <option value="dalam_proses" {{ request('status') === 'dalam_proses' ? 'selected' : '' }}>Dalam Proses</option>
                        <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase text-slate-500">
                            <th class="py-3 px-3">Kode & Tgl</th>
                            <th class="py-3 px-3">Perangkat Terkait</th>
                            <th class="py-3 px-3">Deskripsi Kerusakan & Tindakan</th>
                            <th class="py-3 px-3">Status & Hasil Akhir</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($pemeliharaanList as $mnt)
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-3">
                                    <p class="font-extrabold text-slate-900">{{ $mnt->kode_pemeliharaan }}</p>
                                    <p class="text-[11px] text-slate-500">Periksa: {{ $mnt->tanggal_pemeriksaan->format('d/m/Y') }}</p>
                                    @if($mnt->tanggal_selesai)
                                        <p class="text-[10px] text-emerald-600 font-semibold">Selesai: {{ $mnt->tanggal_selesai->format('d/m/Y') }}</p>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    <a href="{{ route('inventaris.show', $mnt->id_perangkat) }}" class="font-extrabold text-blue-600 hover:underline">
                                        {{ $mnt->perangkat->kode_inventaris ?? '-' }}
                                    </a>
                                    <p class="font-semibold text-slate-800">{{ $mnt->perangkat->nama_perangkat ?? '-' }}</p>
                                    <p class="text-[10px] text-slate-400">PIC: {{ $mnt->petugas->nama ?? '-' }}</p>
                                </td>
                                <td class="py-3 px-3 max-w-xs">
                                    <p class="text-slate-800"><strong>Kerusakan:</strong> {{ $mnt->deskripsi_kerusakan }}</p>
                                    <p class="text-slate-500 mt-1"><strong>Tindakan:</strong> {{ $mnt->tindakan_perbaikan ?: '-' }}</p>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold
                                        {{ $mnt->status_pemeliharaan === 'selesai' ? 'bg-emerald-100 text-emerald-800' : ($mnt->status_pemeliharaan === 'dalam_proses' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $mnt->status_label }}
                                    </span>
                                    <p class="text-[11px] text-slate-500 mt-1">{{ $mnt->hasil_akhir_label }}</p>
                                </td>
                                <td class="py-3 px-3 text-right">
                                    <div class="flex flex-col items-end gap-1.5">
                                        @if($isPetugas)
                                            <button type="button"
                                                    @click="openEdit({
                                                        id: {{ $mnt->id_pemeliharaan }},
                                                        kode: '{{ $mnt->kode_pemeliharaan }}',
                                                        perangkat: '{{ addslashes(($mnt->perangkat->kode_inventaris ?? '') . ' - ' . ($mnt->perangkat->nama_perangkat ?? '')) }}',
                                                        kerusakan: '{{ addslashes($mnt->deskripsi_kerusakan) }}',
                                                        tindakan: '{{ addslashes((string) $mnt->tindakan_perbaikan) }}',
                                                        status: '{{ $mnt->status_pemeliharaan }}',
                                                        hasil: '{{ $mnt->hasil_akhir === 'belum_ditentukan' ? 'layak_pakai' : $mnt->hasil_akhir }}',
                                                        kondisi: '{{ $mnt->perangkat->kondisi ?? 'baik' }}',
                                                        tanggal_selesai: '{{ $mnt->tanggal_selesai ? $mnt->tanggal_selesai->format('Y-m-d') : now()->format('Y-m-d') }}'
                                                    })"
                                                    class="px-2.5 py-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold text-[11px]">
                                                Update / Selesaikan
                                            </button>

                                            <form action="{{ route('pemeliharaan.dokumen', $mnt->id_pemeliharaan) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-700 font-semibold text-[10px]">
                                                    📄 Dokumen OAS
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-slate-400">Tidak ada catatan pemeliharaan perangkat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pt-2">
                {{ $pemeliharaanList->links() }}
            </div>
        </div>

        <!-- Right 4 cols: Integrasi KMS dengan TPS -->
        <div class="lg:col-span-4 space-y-5">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                        <i data-lucide="book-open-check" class="w-4 h-4 text-blue-600"></i> Referensi Panduan KMS & Troubleshooting
                    </h3>
                    <a href="{{ route('kms.index', ['kategori' => 'troubleshooting']) }}" class="text-xs font-bold text-blue-600 hover:underline">Buka KMS</a>
                </div>
                <p class="text-xs text-slate-500">
                    Gunakan artikel troubleshooting dan panduan pemeliharaan KMS di bawah ini sebagai acuan penyelesaian kerusakan perangkat:
                </p>
                <div class="divide-y divide-slate-100">
                    @foreach($panduanKms as $art)
                        <a href="{{ route('kms.show', $art->id_artikel) }}" class="block py-2.5 hover:bg-slate-50 px-2 -mx-2 rounded-lg transition">
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-amber-50 text-amber-800">{{ $art->kategori_label }}</span>
                            <p class="text-xs font-bold text-slate-800 mt-1">{{ $art->judul_artikel }}</p>
                            <p class="text-[11px] text-slate-500 line-clamp-2 mt-0.5">{{ $art->ringkasan }}</p>
                        </a>
                    @endforeach
                </div>

                @if($isPetugas)
                    <div class="pt-2 border-t border-slate-100">
                        <a href="{{ route('kms.create', ['kategori' => 'troubleshooting']) }}"
                           class="w-full py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold flex items-center justify-center gap-2">
                            <i data-lucide="file-plus-2" class="w-4 h-4"></i> Tulis Artikel Pengalaman Perbaikan ke KMS
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Tambah Kerusakan / Pemeliharaan Baru -->
    <div x-show="showAddModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.outside="showAddModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-900">Catat Kerusakan & Pemeliharaan Perangkat</h3>
                <button @click="showAddModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form action="{{ route('pemeliharaan.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Unit Perangkat Fisik *</label>
                    <select name="id_perangkat" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                        <option value="">-- Pilih Perangkat --</option>
                        @foreach($perangkatList as $pr)
                            <option value="{{ $pr->id_perangkat }}">{{ $pr->kode_inventaris }} — {{ $pr->nama_perangkat }} ({{ $pr->lokasi }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Pemeriksaan *</label>
                        <input type="date" name="tanggal_pemeriksaan" value="{{ now()->format('Y-m-d') }}" required
                               class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tingkat Kerusakan *</label>
                        <select name="kondisi_perangkat" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                            <option value="rusak_ringan">Rusak Ringan</option>
                            <option value="rusak_berat">Rusak Berat</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi / Jenis Kerusakan *</label>
                    <textarea name="deskripsi_kerusakan" rows="2" required placeholder="Jelaskan gejala kerusakan perangkat..."
                              class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tindakan Awal</label>
                    <input type="text" name="tindakan_perbaikan" placeholder="Contoh: Pengecekan power supply dan kabel konektor"
                           class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Status Penanganan Awal *</label>
                    <select name="status_pemeliharaan" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                        <option value="menunggu_penanganan">Menunggu Penanganan</option>
                        <option value="dalam_proses">Dalam Proses</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showAddModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold">Simpan & Buat Dokumen OAS</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Update / Penyelesaian Pemeliharaan -->
    <div x-show="editItem !== null" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <template x-if="editItem">
            <div @click.outside="editItem = null" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-900" x-text="'Pembaruan & Pemeriksaan Akhir — ' + editItem.kode"></h3>
                        <p class="text-xs text-slate-500" x-text="editItem.perangkat"></p>
                    </div>
                    <button @click="editItem = null" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
                </div>

                <form :action="'/pemeliharaan/' + editItem.id" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                        <strong>Keluhan / Kerusakan:</strong> <span x-text="editItem.kerusakan"></span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tindakan Pemeliharaan / Perbaikan *</label>
                        <textarea name="tindakan_perbaikan" rows="3" x-model="editItem.tindakan" required
                                  class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Status Penanganan *</label>
                            <select name="status_pemeliharaan" x-model="editItem.status" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                                <option value="menunggu_penanganan">Menunggu Penanganan</option>
                                <option value="dalam_proses">Dalam Proses</option>
                                <option value="selesai">Selesai</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Penyelesaian</label>
                            <input type="date" name="tanggal_selesai" x-model="editItem.tanggal_selesai"
                                   class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                        </div>
                    </div>

                    <div class="p-3.5 rounded-xl bg-blue-50/70 border border-blue-200 space-y-3">
                        <p class="text-xs font-bold text-blue-900">Pemeriksaan Akhir Kelayakan Perangkat:</p>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Hasil Pemeriksaan Akhir *</label>
                                <select name="hasil_akhir" x-model="editItem.hasil" class="w-full px-2.5 py-2 text-xs rounded-lg border border-slate-300 bg-white">
                                    <option value="layak_pakai">Layak Digunakan (Ubah ke Tersedia)</option>
                                    <option value="tidak_layak">Belum Layak Digunakan (Tetap Dalam Perbaikan)</option>
                                    <option value="belum_ditentukan">Belum Ditentukan</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Kondisi Fisik Akhir *</label>
                                <select name="kondisi_akhir" x-model="editItem.kondisi" class="w-full px-2.5 py-2 text-xs rounded-lg border border-slate-300 bg-white">
                                    <option value="baik">Baik</option>
                                    <option value="rusak_ringan">Rusak Ringan</option>
                                    <option value="rusak_berat">Rusak Berat</option>
                                </select>
                            </div>
                        </div>
                        <p class="text-[11px] text-slate-600">
                            * Status perangkat hanya akan kembali menjadi <strong>Tersedia</strong> apabila Status Penanganan = <strong>Selesai</strong>, Hasil Akhir = <strong>Layak Digunakan</strong>, dan Kondisi = <strong>Baik</strong>.
                        </p>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="editItem = null" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">Simpan Pembaruan & Update OAS</button>
                    </div>
                </form>
            </div>
        </template>
    </div>
</div>
@endsection
