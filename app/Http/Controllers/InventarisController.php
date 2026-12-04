<?php

namespace App\Http\Controllers;

use App\Models\KategoriPerangkat;
use App\Models\Perangkat;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InventarisController extends Controller
{
    public function index(Request $request)
    {
        $totalPerangkat = Perangkat::where('status_ketersediaan', '!=', 'nonaktif')->count();
        $tersediaCount = Perangkat::where('status_ketersediaan', 'tersedia')->count();
        $dipinjamCount = Perangkat::where('status_ketersediaan', 'dipinjam')->count();
        $perbaikanCount = Perangkat::where('status_ketersediaan', 'dalam_perbaikan')->count();

        $query = Perangkat::with('kategori');

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_inventaris', 'like', "%{$q}%")
                    ->orWhere('nama_perangkat', 'like', "%{$q}%")
                    ->orWhere('merk_tipe', 'like', "%{$q}%")
                    ->orWhere('lokasi', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        if ($request->filled('lokasi')) {
            $query->where('lokasi', $request->lokasi);
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        if ($request->filled('status')) {
            $query->where('status_ketersediaan', $request->status);
        } else {
            $query->where('status_ketersediaan', '!=', 'nonaktif');
        }

        $sortBy = in_array($request->get('sort'), ['kode_inventaris', 'nama_perangkat', 'lokasi', 'kondisi', 'status_ketersediaan'], true)
            ? $request->get('sort')
            : 'kode_inventaris';
        $sortDir = $request->get('dir') === 'desc' ? 'desc' : 'asc';

        $perangkatList = $query->orderBy($sortBy, $sortDir)->paginate(15)->withQueryString();
        $kategoriList = KategoriPerangkat::orderBy('nama_kategori')->get();
        $lokasiList = Perangkat::select('lokasi')->distinct()->orderBy('lokasi')->pluck('lokasi');

        return view('tps.inventaris.index', compact(
            'perangkatList',
            'kategoriList',
            'lokasiList',
            'totalPerangkat',
            'tersediaCount',
            'dipinjamCount',
            'perbaikanCount'
        ));
    }

    public function katalogMahasiswa(Request $request)
    {
        $totalTersedia = Perangkat::where('status_ketersediaan', 'tersedia')->count();
        $totalDipinjam = Perangkat::where('status_ketersediaan', 'dipinjam')->count();
        $totalPerbaikan = Perangkat::where('status_ketersediaan', 'dalam_perbaikan')->count();

        $query = Perangkat::with('kategori')->where('status_ketersediaan', '!=', 'nonaktif');

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_inventaris', 'like', "%{$q}%")
                    ->orWhere('nama_perangkat', 'like', "%{$q}%")
                    ->orWhere('merk_tipe', 'like', "%{$q}%")
                    ->orWhere('lokasi', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        if ($request->filled('lokasi')) {
            $query->where('lokasi', $request->lokasi);
        }

        if ($request->filled('status')) {
            $query->where('status_ketersediaan', $request->status);
        }

        $perangkatList = $query->orderByRaw("CASE status_ketersediaan WHEN 'tersedia' THEN 1 WHEN 'dipinjam' THEN 2 WHEN 'dalam_perbaikan' THEN 3 ELSE 4 END")
            ->orderBy('kode_inventaris')
            ->paginate(12)
            ->withQueryString();

        $kategoriList = KategoriPerangkat::withCount(['perangkat as tersedia_count' => function ($q) {
            $q->where('status_ketersediaan', 'tersedia');
        }])->orderBy('nama_kategori')->get();

        $lokasiList = Perangkat::select('lokasi')->distinct()->orderBy('lokasi')->pluck('lokasi');

        return view('tps.inventaris.katalog', compact(
            'perangkatList',
            'kategoriList',
            'lokasiList',
            'totalTersedia',
            'totalDipinjam',
            'totalPerbaikan'
        ));
    }

    public function create()
    {
        $kategoriList = KategoriPerangkat::orderBy('nama_kategori')->get();
        $nextNumber = Perangkat::count() + 1;
        $suggestedCode = sprintf('INV-LAB-%03d', $nextNumber);

        return view('tps.inventaris.create', compact('kategoriList', 'suggestedCode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kategori' => ['required', 'exists:kategori_perangkat,id_kategori'],
            'kode_inventaris' => ['required', 'string', 'max:50', 'unique:perangkat,kode_inventaris'],
            'nama_perangkat' => ['required', 'string', 'max:150'],
            'merk_tipe' => ['nullable', 'string', 'max:150'],
            'spesifikasi' => ['nullable', 'string'],
            'lokasi' => ['required', 'string', 'max:100'],
            'tahun_pengadaan' => ['required', 'integer', 'min:2015', 'max:2030'],
            'kondisi' => ['required', Rule::in(['baik', 'rusak_ringan', 'rusak_berat'])],
            'status_ketersediaan' => ['required', Rule::in(['tersedia', 'dalam_perbaikan'])],
            'keterangan' => ['nullable', 'string'],
        ], [
            'kode_inventaris.unique' => 'Kode inventaris sudah digunakan oleh unit perangkat fisik lain.',
        ]);

        // Aturan bisnis: Perangkat rusak tidak dapat dinyatakan tersedia tanpa pemeriksaan
        if (in_array($validated['kondisi'], ['rusak_ringan', 'rusak_berat'], true) && $validated['status_ketersediaan'] === 'tersedia') {
            return back()->withInput()->withErrors([
                'status_ketersediaan' => 'Perangkat dengan kondisi Rusak Ringan atau Rusak Berat tidak boleh berstatus Tersedia.',
            ]);
        }

        $perangkat = Perangkat::create($validated);

        return redirect()->route('inventaris.index')->with('success', "Unit perangkat fisik {$perangkat->kode_inventaris} ({$perangkat->nama_perangkat}) berhasil ditambahkan ke inventaris SIMLAB.");
    }

    public function show($id)
    {
        $perangkat = Perangkat::with([
            'kategori',
            'detailPeminjaman.peminjaman.peminjam',
            'detailPeminjaman.pengembalian.petugas',
            'pemeliharaan.petugas',
        ])->findOrFail($id);

        return view('tps.inventaris.show', compact('perangkat'));
    }

    public function edit($id)
    {
        $perangkat = Perangkat::findOrFail($id);
        $kategoriList = KategoriPerangkat::orderBy('nama_kategori')->get();

        return view('tps.inventaris.edit', compact('perangkat', 'kategoriList'));
    }

    public function update(Request $request, $id)
    {
        $perangkat = Perangkat::findOrFail($id);

        $validated = $request->validate([
            'id_kategori' => ['required', 'exists:kategori_perangkat,id_kategori'],
            'kode_inventaris' => ['required', 'string', 'max:50', Rule::unique('perangkat', 'kode_inventaris')->ignore($perangkat->id_perangkat, 'id_perangkat')],
            'nama_perangkat' => ['required', 'string', 'max:150'],
            'merk_tipe' => ['nullable', 'string', 'max:150'],
            'spesifikasi' => ['nullable', 'string'],
            'lokasi' => ['required', 'string', 'max:100'],
            'tahun_pengadaan' => ['required', 'integer', 'min:2015', 'max:2030'],
            'kondisi' => ['required', Rule::in(['baik', 'rusak_ringan', 'rusak_berat'])],
            'status_ketersediaan' => ['required', Rule::in(['tersedia', 'dipinjam', 'dalam_perbaikan', 'nonaktif'])],
            'keterangan' => ['nullable', 'string'],
        ]);

        if ($perangkat->status_ketersediaan === 'dipinjam' && $validated['status_ketersediaan'] !== 'dipinjam') {
            return back()->withInput()->withErrors([
                'status_ketersediaan' => 'Perangkat sedang dalam transaksi peminjaman aktif. Selesaikan proses pengembalian terlebih dahulu.',
            ]);
        }

        if (in_array($validated['kondisi'], ['rusak_ringan', 'rusak_berat'], true) && $validated['status_ketersediaan'] === 'tersedia') {
            return back()->withInput()->withErrors([
                'status_ketersediaan' => 'Perangkat rusak tidak dapat dinyatakan Tersedia tanpa melalui penyelesaian pemeliharaan dan pemeriksaan akhir.',
            ]);
        }

        $perangkat->update($validated);

        return redirect()->route('inventaris.show', $perangkat->id_perangkat)
            ->with('success', "Data perangkat {$perangkat->kode_inventaris} berhasil diperbarui.");
    }

    public function destroy($id)
    {
        $perangkat = Perangkat::withCount(['detailPeminjaman', 'pemeliharaan'])->findOrFail($id);

        if ($perangkat->status_ketersediaan === 'dipinjam') {
            return back()->with('error', 'Perangkat sedang dipinjam dan tidak dapat dihapus atau dinonaktifkan.');
        }

        // Jika sudah memiliki riwayat transaksi atau pemeliharaan, nonaktifkan agar data historis tetap terjaga
        if ($perangkat->detail_peminjaman_count > 0 || $perangkat->pemeliharaan_count > 0) {
            $perangkat->update(['status_ketersediaan' => 'nonaktif']);
            return redirect()->route('inventaris.index')
                ->with('success', "Perangkat {$perangkat->kode_inventaris} memiliki riwayat transaksi historis sehingga statusnya diubah menjadi Nonaktif (data historis tetap terjaga).");
        }

        $kode = $perangkat->kode_inventaris;
        $perangkat->delete();

        return redirect()->route('inventaris.index')
            ->with('success', "Perangkat {$kode} yang belum memiliki riwayat transaksi berhasil dihapus dari database.");
    }
}
