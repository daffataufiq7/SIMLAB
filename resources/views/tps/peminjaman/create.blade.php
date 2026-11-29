@extends('layouts.app')

@section('title', 'Form Pengajuan Peminjaman Perangkat')

@section('breadcrumb')
    <a href="{{ auth()->user()->role === 'mahasiswa' ? route('peminjaman.my') : route('peminjaman.index') }}" class="hover:text-blue-600">Transaksi Peminjaman</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
    <span class="text-slate-800 font-semibold">Input Pengajuan Peminjaman</span>
@endsection

@section('content')
@php
    $oldIds = old('perangkat_ids', $preselectedId ? [(int) $preselectedId] : []);
@endphp
<div class="space-y-6"
     x-data="{
         searchUnit: '',
         filterKat: '',
         selectedIds: @json(array_map('intval', $oldIds)),
         tglPinjam: '{{ old('tanggal_pinjam', now()->format('Y-m-d')) }}',
         tglKembali: '{{ old('tanggal_rencana_kembali', now()->addDays(2)->format('Y-m-d')) }}',
         toggleUnit(id) {
             if (this.selectedIds.includes(id)) {
                 this.selectedIds = this.selectedIds.filter(i => i !== id);
             } else {
                 this.selectedIds.push(id);
             }
         },
         get durasiHari() {
             if (!this.tglPinjam || !this.tglKembali) return 0;
             const d1 = new Date(this.tglPinjam);
             const d2 = new Date(this.tglKembali);
             const diff = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
             return diff >= 0 ? (diff === 0 ? 1 : diff) : -1;
         }
     }">

    <!-- Banner -->
    <div class="banner-lab rounded-2xl p-6 border border-blue-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shrink-0 shadow-md">
                <i data-lucide="calendar-plus" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Input TPS – Form Pengajuan Peminjaman Perangkat</h1>
                <p class="text-xs text-slate-600 mt-0.5">
                    Pilih satu atau beberapa unit fisik perangkat laboratorium yang berstatus <strong>Tersedia</strong>. Setiap 1 record mewakili 1 unit fisik unik.
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <span class="px-3 py-1.5 rounded-xl bg-white border border-blue-200 text-blue-700 text-xs font-extrabold">
                <span x-text="selectedIds.length">0</span> Unit Fisik Dipilih
            </span>
        </div>
    </div>

    <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Top 2 Cards: Data Peminjam & Detail Waktu Transaksi -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Data Peminjam -->
            <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <div class="flex items-center gap-2.5 pb-2 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i data-lucide="user-check" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">1. Identitas Peminjam & Keperluan</h2>
                        <p class="text-[11px] text-slate-500">Data diambil secara otomatis dari akun pengguna yang sedang login</p>
                    </div>
                </div>

                @if($user->role === 'petugas')
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Mahasiswa / Peminjam *</label>
                        <select name="id_user_peminjam" required class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                            <option value="">-- Pilih Akun Mahasiswa Terdaftar --</option>
                            @foreach($daftarMahasiswa as $mhs)
                                <option value="{{ $mhs->id_user }}" {{ old('id_user_peminjam') == $mhs->id_user ? 'selected' : '' }}>
                                    {{ $mhs->nim_nip }} — {{ $mhs->nama }} ({{ $mhs->prodi_unit }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nama Peminjam</label>
                            <input type="text" value="{{ $user->nama }}" disabled
                                   class="w-full px-3.5 py-2 text-sm font-semibold rounded-xl border border-slate-200 bg-slate-50 text-slate-700">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">NIM / Identitas Pengguna</label>
                            <input type="text" value="{{ $user->nim_nip }}" disabled
                                   class="w-full px-3.5 py-2 text-sm font-semibold rounded-xl border border-slate-200 bg-slate-50 text-slate-700">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Program Studi / Unit</label>
                            <input type="text" value="{{ $user->prodi_unit }}" disabled
                                   class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-200 bg-slate-50 text-slate-600">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Email Akun</label>
                            <input type="text" value="{{ $user->email }}" disabled
                                   class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-200 bg-slate-50 text-slate-600">
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Keperluan Peminjaman *</label>
                        <input type="text" name="keperluan" value="{{ old('keperluan') }}" required
                               list="keperluanList"
                               placeholder="Contoh: Praktikum Jaringan Komputer"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                        <datalist id="keperluanList">
                            <option value="Praktikum Jaringan Komputer">
                            <option value="Praktikum Pemrograman Web & Basis Data">
                            <option value="Presentasi Proyek PBL Manajemen Sistem Informasi">
                            <option value="Kegiatan Penelitian / Tugas Akhir Mahasiswa">
                            <option value="Ujian Praktik Laboratorium">
                        </datalist>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                        <input type="text" name="catatan_peminjam" value="{{ old('catatan_peminjam') }}"
                               placeholder="Contoh: Digunakan di Ruang Lab Komputer B"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                    </div>
                </div>
            </div>

            <!-- Detail Jadwal Transaksi -->
            <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between space-y-4">
                <div class="space-y-4">
                    <div class="flex items-center gap-2.5 pb-2 border-b border-slate-100">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                            <i data-lucide="calendar-days" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">2. Periode Peminjaman & Status</h2>
                            <p class="text-[11px] text-slate-500">Tentukan tanggal peminjaman dan rencana pengembalian</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Peminjaman *</label>
                            <input type="date" name="tanggal_pinjam" x-model="tglPinjam" min="{{ now()->format('Y-m-d') }}" required
                                   class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Rencana Pengembalian *</label>
                            <input type="date" name="tanggal_rencana_kembali" x-model="tglKembali" :min="tglPinjam" required
                                   class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                        </div>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Estimasi Lama Peminjaman:</span>
                            <span class="px-2.5 py-0.5 rounded-md font-bold"
                                  :class="durasiHari > 0 ? 'bg-blue-100 text-blue-800' : 'bg-rose-100 text-rose-700'"
                                  x-text="durasiHari > 0 ? durasiHari + ' Hari' : 'Tanggal Tidak Valid'"></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Status Awal Pengajuan:</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">
                                Menunggu Verifikasi Petugas
                            </span>
                        </div>
                    </div>

                    @if($user->role === 'petugas')
                        <label class="flex items-center gap-2.5 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-900 cursor-pointer">
                            <input type="checkbox" name="langsung_setujui" value="1" class="rounded text-emerald-600">
                            <span>Setujui langsung &amp; ubah status perangkat menjadi Dipinjam sekarang (buat Bukti Peminjaman OAS)</span>
                        </label>
                    @endif
                </div>

                <div class="p-3 rounded-xl bg-blue-50/70 border border-blue-200 text-[11px] text-blue-900 flex items-start gap-2">
                    <i data-lucide="info" class="w-4 h-4 text-blue-600 shrink-0 mt-0.5"></i>
                    <span>Perangkat tidak langsung berubah menjadi <strong>Dipinjam</strong> selama pengajuan masih berstatus <strong>Menunggu Verifikasi</strong>.</span>
                </div>
            </div>
        </div>

        <!-- Bottom Card: Pilih Unit Perangkat Fisik yang Tersedia -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i data-lucide="monitor-check" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">3. Pilih Unit Fisik Perangkat yang Dipinjam ({{ $perangkatTersedia->count() }} Unit Tersedia)</h2>
                        <p class="text-[11px] text-slate-500">Centang satu atau beberapa unit perangkat fisik di bawah ini. Setiap kode inventaris mewakili 1 unit fisik.</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <div class="relative">
                        <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input type="text" x-model="searchUnit" placeholder="Cari kode atau nama unit..."
                               class="pl-8 pr-3 py-1.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
                    </div>
                    <select x-model="filterKat" class="px-3 py-1.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto max-h-96 border border-slate-200 rounded-xl">
                <table class="w-full text-left border-collapse">
                    <thead class="sticky top-0 bg-slate-100 border-b border-slate-200 text-[11px] font-bold uppercase text-slate-600 z-10">
                        <tr>
                            <th class="py-2.5 px-3 w-12 text-center">Pilih</th>
                            <th class="py-2.5 px-3">Kode Inventaris</th>
                            <th class="py-2.5 px-3">Nama Unit Perangkat</th>
                            <th class="py-2.5 px-3">Kategori</th>
                            <th class="py-2.5 px-3">Lokasi Lab</th>
                            <th class="py-2.5 px-3">Kondisi</th>
                            <th class="py-2.5 px-3">Ketersediaan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($perangkatTersedia as $unit)
                            <tr x-show="(!filterKat || filterKat == '{{ $unit->id_kategori }}') && (!searchUnit || '{{ strtolower($unit->kode_inventaris . ' ' . $unit->nama_perangkat . ' ' . $unit->lokasi) }}'.includes(searchUnit.toLowerCase()))"
                                @click="toggleUnit({{ $unit->id_perangkat }})"
                                :class="selectedIds.includes({{ $unit->id_perangkat }}) ? 'bg-blue-50/80' : 'hover:bg-slate-50'"
                                class="cursor-pointer transition">
                                <td class="py-2.5 px-3 text-center" @click.stop>
                                    <input type="checkbox" name="perangkat_ids[]" value="{{ $unit->id_perangkat }}"
                                           x-model.number="selectedIds"
                                           class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                </td>
                                <td class="py-2.5 px-3 font-extrabold text-slate-900">{{ $unit->kode_inventaris }}</td>
                                <td class="py-2.5 px-3">
                                    <span class="font-bold text-slate-800">{{ $unit->nama_perangkat }}</span>
                                    @if($unit->merk_tipe)
                                        <span class="text-[11px] text-slate-400 block">{{ $unit->merk_tipe }}</span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3">
                                    <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 font-semibold text-[11px]">
                                        {{ $unit->kategori->nama_kategori ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-3 text-slate-600">{{ $unit->lokasi }}</td>
                                <td class="py-2.5 px-3">
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[10px]">
                                        {{ $unit->kondisi_label }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-3">
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[10px]">
                                        Tersedia (1 Unit Fisik)
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pt-3 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-slate-200">
                <div class="text-xs font-bold text-slate-700">
                    Total Unit Fisik Dipilih: <span class="text-blue-600 text-sm font-extrabold" x-text="selectedIds.length">0</span> Unit
                </div>
                <div class="flex items-center gap-3">
                    <button type="button" @click="selectedIds = []"
                            class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                        Reset Pilihan
                    </button>
                    <button type="submit"
                            :disabled="selectedIds.length === 0 || durasiHari < 0"
                            :class="(selectedIds.length === 0 || durasiHari < 0) ? 'opacity-50 cursor-not-allowed' : 'hover:bg-blue-700'"
                            class="px-6 py-2.5 rounded-xl bg-[#2563EB] text-white text-xs font-bold shadow-md shadow-blue-600/20 flex items-center gap-2 transition">
                        <i data-lucide="send" class="w-4 h-4"></i> Simpan Pengajuan Peminjaman
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
