@extends('layouts.app')

@section('title', 'Data Master Kategori Perangkat')

@section('breadcrumb')
    <span class="text-slate-800 font-semibold">Administrasi &gt; Data Master Kategori Perangkat</span>
@endsection

@section('content')
<div class="space-y-6" x-data="{ editKat: null }">
    <div class="banner-lab rounded-2xl p-6 border border-blue-200 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#2563EB] text-white flex items-center justify-center shrink-0 shadow-md">
                <i data-lucide="boxes" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Data Master Kategori Perangkat (`kategori_perangkat`)</h1>
                <p class="text-xs text-slate-600 mt-0.5">
                    Kelola klasifikasi kategori perangkat fisik laboratorium komputer.
                </p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Form Tambah Kategori -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-slate-900">Tambah Kategori Baru</h2>
            <form action="{{ route('admin.kategori.store') }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kode Kategori *</label>
                    <input type="text" name="kode_kategori" required placeholder="Contoh: KAT-AUD"
                           class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kategori *</label>
                    <input type="text" name="nama_kategori" required placeholder="Contoh: Perangkat Audio"
                           class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="2" placeholder="Keterangan kelompok perangkat..."
                              class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300"></textarea>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold">
                    + Simpan Kategori
                </button>
            </form>
        </div>

        <!-- Tabel Kategori -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-slate-900">Daftar Kategori Perangkat Terdaftar ({{ $kategoriList->count() }})</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase text-slate-500">
                            <th class="py-3 px-3">Kode</th>
                            <th class="py-3 px-3">Nama Kategori</th>
                            <th class="py-3 px-3 text-center">Total Unit</th>
                            <th class="py-3 px-3 text-center">Tersedia</th>
                            <th class="py-3 px-3 text-center">Dipinjam</th>
                            <th class="py-3 px-3 text-center">Perbaikan</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($kategoriList as $kat)
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-3 font-extrabold text-slate-900">{{ $kat->kode_kategori }}</td>
                                <td class="py-3 px-3">
                                    <p class="font-bold text-slate-800">{{ $kat->nama_kategori }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $kat->deskripsi }}</p>
                                </td>
                                <td class="py-3 px-3 text-center font-extrabold text-slate-900">{{ $kat->perangkat_count }}</td>
                                <td class="py-3 px-3 text-center font-bold text-emerald-600">{{ $kat->tersedia_count }}</td>
                                <td class="py-3 px-3 text-center font-bold text-blue-600">{{ $kat->dipinjam_count }}</td>
                                <td class="py-3 px-3 text-center font-bold text-amber-600">{{ $kat->perbaikan_count }}</td>
                                <td class="py-3 px-3 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button"
                                                @click="editKat = { id: {{ $kat->id_kategori }}, kode: '{{ addslashes($kat->kode_kategori) }}', nama: '{{ addslashes($kat->nama_kategori) }}', deskripsi: '{{ addslashes((string) $kat->deskripsi) }}' }"
                                                class="px-2.5 py-1 rounded-lg border border-blue-200 text-blue-600 hover:bg-blue-50 font-bold text-[11px]">
                                            Edit
                                        </button>
                                        @if($kat->perangkat_count == 0)
                                            <form action="{{ route('admin.kategori.destroy', $kat->id_kategori) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 font-bold text-[11px]">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Edit Kategori -->
    <div x-show="editKat !== null" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <template x-if="editKat">
            <div @click.outside="editKat = null" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
                <h3 class="text-base font-bold text-slate-900">Edit Kategori Perangkat</h3>
                <form :action="'/admin/data-master/kategori/' + editKat.id" method="POST" class="space-y-3.5">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kode Kategori *</label>
                        <input type="text" name="kode_kategori" x-model="editKat.kode" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kategori *</label>
                        <input type="text" name="nama_kategori" x-model="editKat.nama" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi</label>
                        <textarea name="deskripsi" rows="2" x-model="editKat.deskripsi" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300"></textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="editKat = null" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 text-white text-xs font-bold">Simpan</button>
                    </div>
                </form>
            </div>
        </template>
    </div>
</div>
@endsection
