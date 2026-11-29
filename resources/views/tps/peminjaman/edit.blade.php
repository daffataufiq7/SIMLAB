@extends('layouts.app')

@section('title', 'Update Transaksi Peminjaman - ' . $peminjaman->kode_peminjaman)

@section('breadcrumb')
    <a href="{{ auth()->user()->role === 'mahasiswa' ? route('peminjaman.my') : route('peminjaman.index') }}" class="hover:text-blue-600">Transaksi Peminjaman</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
    <a href="{{ route('peminjaman.show', $peminjaman->id_peminjaman) }}" class="hover:text-blue-600">{{ $peminjaman->kode_peminjaman }}</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
    <span class="text-slate-800 font-semibold">Update Transaksi</span>
@endsection

@section('content')
@php
    $oldIds = old('perangkat_ids', $currentPerangkatIds);
    $canEditDevices = $peminjaman->status_peminjaman === 'menunggu_verifikasi';
@endphp
<div class="space-y-6"
     x-data="{
         searchUnit: '',
         filterKat: '',
         selectedIds: @json(array_map('intval', $oldIds)),
         tglPinjam: '{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam ? $peminjaman->tanggal_pinjam->format('Y-m-d') : now()->format('Y-m-d')) }}',
         tglKembali: '{{ old('tanggal_rencana_kembali', $peminjaman->tanggal_rencana_kembali ? $peminjaman->tanggal_rencana_kembali->format('Y-m-d') : now()->addDays(2)->format('Y-m-d')) }}',
         toggleUnit(id) {
             if (!{{ $canEditDevices ? 'true' : 'false' }}) return;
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
                <i data-lucide="edit-3" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-md bg-slate-900 text-white text-xs font-extrabold">{{ $peminjaman->kode_peminjaman }}</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold
                        {{ $peminjaman->status_peminjaman === 'selesai' ? 'bg-emerald-100 text-emerald-800' : ($peminjaman->status_peminjaman === 'dipinjam' ? 'bg-blue-100 text-blue-800' : ($peminjaman->status_peminjaman === 'ditolak' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800')) }}">
                        {{ $peminjaman->status_label }}
                    </span>
                </div>
                <h1 class="text-xl font-extrabold text-slate-900 mt-1">Update TPS â€“ Perbarui Transaksi Peminjaman</h1>
                <p class="text-xs text-slate-600 mt-0.5">
                    Perbarui tanggal rencana kembali (perpanjangan waktu pinjam), keperluan, catatan, status transaksi, maupun unit fisik perangkat.
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('peminjaman.show', $peminjaman->id_peminjaman) }}"
               class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 text-xs font-bold hover:bg-slate-50 flex items-center gap-1.5 shadow-xs">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Detail
            </a>
        </div>
    </div>

    <form action="{{ route('peminjaman.update', $peminjaman->id_peminjaman) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Top 2 Cards: Data Peminjam & Detail Waktu Transaksi -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Data Peminjam & Keperluan -->
            <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <div class="flex items-center gap-2.5 pb-2 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i data-lucide="user-check" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">1. Identitas Peminjam & Keperluan Transaksi</h2>
                        <p class="text-[11px] text-slate-500">Informasi akun peminjam dan tujuan peminjaman peralatan laboratorium</p>
                    </div>
                </div>

                @if($user->role === 'petugas' && $canEditDevices)
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Peminjam Terdaftar *</label>
                        <select name="id_user_peminjam" required class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                            @foreach($daftarMahasiswa as $mhs)
                                <option value="{{ $mhs->id_user }}" {{ old('id_user_peminjam', $peminjaman->id_user) == $mhs->id_user ? 'selected' : '' }}>
                                    {{ $mhs->nim_nip }} â€” {{ $mhs->nama }} ({{ $mhs->prodi_unit }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nama Peminjam</label>
                            <input type="text" value="{{ $peminjaman->peminjam->nama ?? '-' }}" disabled
                                   class="w-full px-3.5 py-2 text-sm font-semibold rounded-xl border border-slate-200 bg-slate-50 text-slate-700">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">NIM / NIP Identitas</label>
                            <input type="text" value="{{ $peminjaman->peminjam->nim_nip ?? '-' }}" disabled
                                   class="w-full px-3.5 py-2 text-sm font-semibold rounded-xl border border-slate-200 bg-slate-50 text-slate-700">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Program Studi / Unit</label>
                            <input type="text" value="{{ $peminjaman->peminjam->prodi_unit ?? '-' }}" disabled
                                   class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-200 bg-slate-50 text-slate-600">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Email Peminjam</label>
                            <input type="text" value="{{ $peminjaman->peminjam->email ?? '-' }}" disabled
                                   class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-200 bg-slate-50 text-slate-600">
                        </div>
                    </div>
                @endif

                <div class="space-y-4 pt-1">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Keperluan Peminjaman *</label>
                        <input type="text" name="keperluan" value="{{ old('keperluan', $peminjaman->keperluan) }}" required
                               placeholder="Contoh: Praktikum Jaringan Komputer"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Peminjam</label>
                        <textarea name="catatan_peminjam" rows="2"
                                  placeholder="Catatan tambahan keperluan peminjaman..."
                                  class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">{{ old('catatan_peminjam', $peminjaman->catatan_peminjam) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Detail Jadwal & Status Transaksi -->
            <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between space-y-4">
                <div class="space-y-4">
                    <div class="flex items-center gap-2.5 pb-2 border-b border-slate-100">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                            <i data-lucide="calendar-days" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">2. Periode Waktu & Status Transaksi</h2>
                            <p class="text-[11px] text-slate-500">Perpanjangan batas pengembalian atau update status</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Pinjam *</label>
                            <input type="date" name="tanggal_pinjam" x-model="tglPinjam" required
                                   class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Rencana Kembali *</label>
                            <input type="date" name="tanggal_rencana_kembali" x-model="tglKembali" :min="tglPinjam" required
                                   class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                        </div>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Durasi Peminjaman:</span>
                            <span class="px-2.5 py-0.5 rounded-md font-bold"
                                  :class="durasiHari > 0 ? 'bg-blue-100 text-blue-800' : 'bg-rose-100 text-rose-700'"
                                  x-text="durasiHari > 0 ? durasiHari + ' Hari' : 'Tanggal Tidak Valid'"></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Status Saat Ini:</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold
                                {{ $peminjaman->status_peminjaman === 'selesai' ? 'bg-emerald-100 text-emerald-800' : ($peminjaman->status_peminjaman === 'dipinjam' ? 'bg-blue-100 text-blue-800' : ($peminjaman->status_peminjaman === 'ditolak' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800')) }}">
                                {{ $peminjaman->status_label }}
                            </span>
                        </div>
                    </div>

                    @if($user->role === 'petugas')
                        <div class="pt-2 border-t border-slate-100 space-y-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Pembaruan Status Transaksi</label>
                                <select name="status_peminjaman" class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">
                                    <option value="menunggu_verifikasi" {{ old('status_peminjaman', $peminjaman->status_peminjaman) === 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                    <option value="dipinjam" {{ old('status_peminjaman', $peminjaman->status_peminjaman) === 'dipinjam' ? 'selected' : '' }}>Dipinjam (Disetujui &amp; Fisik Diserahkan)</option>
                                    <option value="ditolak" {{ old('status_peminjaman', $peminjaman->status_peminjaman) === 'ditolak' ? 'selected' : '' }}>Ditolak (Batalkan Pengajuan)</option>
                                    <option value="selesai" {{ old('status_peminjaman', $peminjaman->status_peminjaman) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Petugas Verifikator</label>
                                <textarea name="catatan_petugas" rows="2"
                                          placeholder="Catatan hasil verifikasi atau penyesuaian transaksi..."
                                          class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600">{{ old('catatan_petugas', $peminjaman->catatan_petugas) }}</textarea>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="p-3 rounded-xl bg-blue-50/70 border border-blue-200 text-[11px] text-blue-900 flex items-start gap-2">
                    <i data-lucide="info" class="w-4 h-4 text-blue-600 shrink-0 mt-0.5"></i>
                    <span>
                        @if($canEditDevices)
                            Anda dapat mengubah pilihan unit perangkat fisik selama status transaksi masih <strong>Menunggu Verifikasi</strong>.
                        @else
                            Perangkat fisik sudah diserahkan (status <strong>{{ $peminjaman->status_label }}</strong>). Pembaruan difokuskan pada perpanjangan tanggal dan catatan transaksi.
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <!-- Bottom Card: Unit Perangkat Fisik -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i data-lucide="monitor-check" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">
                            3. Unit Fisik Perangkat Peminjaman
                            @if($canEditDevices)
                                (<span x-text="selectedIds.length">0</span> Unit Dipilih)
                            @else
                                ({{ $peminjaman->detailPeminjaman->count() }} Unit Terdaftar)
                            @endif
                        </h2>
                        <p class="text-[11px] text-slate-500">
                            @if($canEditDevices)
                                Centang kotak untuk memilih atau mengubah unit fisik perangkat laboratorium.
                            @else
                                Daftar unit fisik yang sedang terikat dalam transaksi peminjaman aktif ini.
                            @endif
                        </p>
                    </div>
                </div>

                @if($canEditDevices)
                    <div class="flex flex-wrap items-center gap-2">
                        <div class="relative">
                            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                            <input type="text" x-model="searchUnit" placeholder="Cari nama, seri, kode..."
                                   class="pl-9 pr-3 py-1.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
                        </div>
                        <select x-model="filterKat" class="px-3 py-1.5 text-xs rounded-xl border border-slate-200">
                            <option value="">Semua Kategori</option>
                            @foreach($kategoriList as $k)
                                <option value="{{ $k->nama_kategori }}">{{ $k->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>

            @if($canEditDevices)
                <!-- Table Selection for Menunggu Verifikasi -->
                <div class="overflow-x-auto rounded-xl border border-slate-200 max-h-[380px]">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead class="sticky top-0 bg-slate-100/90 backdrop-blur-xs text-[11px] font-bold uppercase text-slate-600 border-b border-slate-200">
                            <tr>
                                <th class="py-2.5 px-3 w-12 text-center">Pilih</th>
                                <th class="py-2.5 px-3">Kode Inventaris</th>
                                <th class="py-2.5 px-3">Nama Perangkat &amp; Seri</th>
                                <th class="py-2.5 px-3">Kategori</th>
                                <th class="py-2.5 px-3">Lokasi Simpan</th>
                                <th class="py-2.5 px-3">Kondisi Fisik</th>
                                <th class="py-2.5 px-3 text-center">Status Unit</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($perangkatTersedia as $p)
                                @php
                                    $isCurrentlyInTransaction = in_array($p->id_perangkat, $currentPerangkatIds, true);
                                @endphp
                                <tr class="hover:bg-blue-50/40 cursor-pointer transition"
                                    x-show="(!searchUnit || '{{ strtolower($p->nama_perangkat . ' ' . $p->kode_inventaris . ' ' . $p->merk_tipe) }}'.includes(searchUnit.toLowerCase())) &&
                                            (!filterKat || '{{ $p->kategori->nama_kategori ?? '' }}' === filterKat)"
                                    @click="toggleUnit({{ $p->id_perangkat }})">
                                    <td class="py-2.5 px-3 text-center" @click.stop>
                                        <input type="checkbox" name="perangkat_ids[]" value="{{ $p->id_perangkat }}"
                                               :checked="selectedIds.includes({{ $p->id_perangkat }})"
                                               @change="toggleUnit({{ $p->id_perangkat }})"
                                               class="rounded text-blue-600 w-4 h-4">
                                    </td>
                                    <td class="py-2.5 px-3 font-mono font-bold text-slate-900">{{ $p->kode_inventaris }}</td>
                                    <td class="py-2.5 px-3">
                                        <p class="font-bold text-slate-800">{{ $p->nama_perangkat }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $p->merk_tipe ?? '-' }}</p>
                                    </td>
                                    <td class="py-2.5 px-3">
                                        <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-semibold text-[11px]">
                                            {{ $p->kategori->nama_kategori ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-3 text-slate-600">{{ $p->lokasi_penyimpanan }}</td>
                                    <td class="py-2.5 px-3">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                            {{ $p->kondisi_label }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-3 text-center">
                                        @if($isCurrentlyInTransaction)
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-blue-100 text-blue-800 border border-blue-200">
                                                Unit Transaksi Ini
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-600">
                                                Tersedia
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <!-- Read-only List for Already Approved/Borrowed Devices -->
                <div class="overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead class="bg-slate-100 text-[11px] font-bold uppercase text-slate-600 border-b border-slate-200">
                            <tr>
                                <th class="py-2.5 px-3">Kode Inventaris</th>
                                <th class="py-2.5 px-3">Nama Perangkat</th>
                                <th class="py-2.5 px-3">Kategori</th>
                                <th class="py-2.5 px-3">Lokasi</th>
                                <th class="py-2.5 px-3">Kondisi Fisik</th>
                                <th class="py-2.5 px-3 text-center">Status Item</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($peminjaman->detailPeminjaman as $det)
                                <tr>
                                    <td class="py-2.5 px-3 font-mono font-bold text-slate-900">{{ $det->perangkat->kode_inventaris ?? '-' }}</td>
                                    <td class="py-2.5 px-3 font-bold text-slate-800">{{ $det->perangkat->nama_perangkat ?? '-' }}</td>
                                    <td class="py-2.5 px-3">{{ $det->perangkat->kategori->nama_kategori ?? '-' }}</td>
                                    <td class="py-2.5 px-3 text-slate-600">{{ $det->perangkat->lokasi_penyimpanan ?? '-' }}</td>
                                    <td class="py-2.5 px-3">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                            {{ $det->perangkat->kondisi_label ?? 'Baik' }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-3 text-center">
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold
                                            {{ $det->status_item === 'dikembalikan' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800' }}">
                                            {{ ucfirst($det->status_item) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <!-- Submit Action Footer -->
            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-xs text-slate-500">
                    Pastikan seluruh data yang diperbarui telah sesuai dengan dokumen fisik atau konfirmasi peminjam.
                </p>
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('peminjaman.show', $peminjaman->id_peminjaman) }}"
                       class="px-5 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-xs font-bold text-slate-700">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold flex items-center gap-2 shadow-sm transition">
                        <i data-lucide="check" class="w-4 h-4"></i> Simpan Perubahan Transaksi
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
