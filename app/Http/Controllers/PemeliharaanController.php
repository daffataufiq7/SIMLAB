<?php

namespace App\Http\Controllers;

use App\Models\Pemeliharaan;
use App\Models\Perangkat;
use App\Models\ArtikelKms;
use App\Services\OasDocumentService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PemeliharaanController extends Controller
{
    public function index(Request $request)
    {
        $menungguCount = Pemeliharaan::where('status_pemeliharaan', 'menunggu_penanganan')->count();
        $prosesCount = Pemeliharaan::where('status_pemeliharaan', 'dalam_proses')->count();
        $selesaiCount = Pemeliharaan::where('status_pemeliharaan', 'selesai')->count();
        $perangkatPerbaikanCount = Perangkat::where('status_ketersediaan', 'dalam_perbaikan')->count();

        $query = Pemeliharaan::with(['perangkat.kategori', 'petugas', 'dokumen']);

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_pemeliharaan', 'like', "%{$q}%")
                    ->orWhere('deskripsi_kerusakan', 'like', "%{$q}%")
                    ->orWhere('tindakan_perbaikan', 'like', "%{$q}%")
                    ->orWhereHas('perangkat', function ($p) use ($q) {
                        $p->where('kode_inventaris', 'like', "%{$q}%")->orWhere('nama_perangkat', 'like', "%{$q}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status_pemeliharaan', $request->status);
        }

        $pemeliharaanList = $query->orderByRaw("CASE status_pemeliharaan WHEN 'menunggu_penanganan' THEN 1 WHEN 'dalam_proses' THEN 2 WHEN 'selesai' THEN 3 ELSE 4 END")
            ->latest('id_pemeliharaan')
            ->paginate(10)
            ->withQueryString();

        // Daftar perangkat untuk form tambah kerusakan/pemeliharaan baru (tidak sedang dipinjam)
        $perangkatList = Perangkat::with('kategori')
            ->whereIn('status_ketersediaan', ['tersedia', 'dalam_perbaikan'])
            ->orderBy('kode_inventaris')
            ->get();

        // Integrasi KMS dengan TPS: tampilkan artikel troubleshooting & panduan pemeliharaan yang relevan
        $panduanKms = ArtikelKms::where('status_publikasi', 'dipublikasikan')
            ->whereIn('kategori_artikel', ['troubleshooting', 'panduan_pemeliharaan'])
            ->latest('tanggal_publikasi')
            ->take(5)
            ->get();

        return view('tps.pemeliharaan.index', compact(
            'pemeliharaanList',
            'perangkatList',
            'panduanKms',
            'menungguCount',
            'prosesCount',
            'selesaiCount',
            'perangkatPerbaikanCount'
        ));
    }

    public function store(Request $request)
    {
        $petugas = Auth::user();

        $validated = $request->validate([
            'id_perangkat' => ['required', 'exists:perangkat,id_perangkat'],
            'tanggal_pemeriksaan' => ['required', 'date'],
            'kondisi_perangkat' => ['required', Rule::in(['rusak_ringan', 'rusak_berat'])],
            'deskripsi_kerusakan' => ['required', 'string', 'max:1000'],
            'tindakan_perbaikan' => ['nullable', 'string', 'max:1000'],
            'status_pemeliharaan' => ['required', Rule::in(['menunggu_penanganan', 'dalam_proses'])],
        ]);

        try {
            $pemeliharaan = DB::transaction(function () use ($validated, $petugas) {
                $perangkat = Perangkat::lockForUpdate()->findOrFail($validated['id_perangkat']);

                if ($perangkat->status_ketersediaan === 'dipinjam') {
                    throw new \RuntimeException("Perangkat {$perangkat->kode_inventaris} sedang dipinjam. Proses pengembalian terlebih dahulu.");
                }

                $nextNum = (Pemeliharaan::max('id_pemeliharaan') ?? 0) + 1;
                $kodeMnt = sprintf('MNT-%s-%04d', Carbon::now()->format('Ymd'), $nextNum);

                $pemeliharaan = Pemeliharaan::create([
                    'kode_pemeliharaan' => $kodeMnt,
                    'id_perangkat' => $perangkat->id_perangkat,
                    'id_petugas' => $petugas->id_user,
                    'tanggal_pemeriksaan' => $validated['tanggal_pemeriksaan'],
                    'deskripsi_kerusakan' => $validated['deskripsi_kerusakan'],
                    'tindakan_perbaikan' => ($validated['tindakan_perbaikan'] ?? null) ?: 'Sedang dilakukan pemeriksaan komponen.',
                    'status_pemeliharaan' => $validated['status_pemeliharaan'],
                    'hasil_akhir' => 'belum_ditentukan',
                ]);

                // Perangkat yang sedang diperbaiki berstatus Dalam Perbaikan dan tidak dapat dipinjam
                $perangkat->update([
                    'kondisi' => $validated['kondisi_perangkat'],
                    'status_ketersediaan' => 'dalam_perbaikan',
                ]);

                OasDocumentService::generateDokumenPemeliharaan($pemeliharaan, $petugas->id_user, 'dokumen_kerusakan');

                return $pemeliharaan;
            });
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('pemeliharaan.index')
            ->with('success', "Catatan kerusakan & pemeliharaan {$pemeliharaan->kode_pemeliharaan} berhasil disimpan. Status perangkat berubah menjadi Dalam Perbaikan dan dokumen OAS telah dibuat.");
    }

    public function update(Request $request, $id)
    {
        $petugas = Auth::user();

        $validated = $request->validate([
            'tindakan_perbaikan' => ['required', 'string', 'max:1000'],
            'status_pemeliharaan' => ['required', Rule::in(['menunggu_penanganan', 'dalam_proses', 'selesai'])],
            'hasil_akhir' => ['required', Rule::in(['belum_ditentukan', 'layak_pakai', 'tidak_layak'])],
            'kondisi_akhir' => ['required', Rule::in(['baik', 'rusak_ringan', 'rusak_berat'])],
            'tanggal_selesai' => ['nullable', 'date'],
        ]);

        try {
            $pemeliharaan = DB::transaction(function () use ($id, $validated, $petugas) {
                $pemeliharaan = Pemeliharaan::with('perangkat')->lockForUpdate()->findOrFail($id);
                $perangkat = Perangkat::lockForUpdate()->findOrFail($pemeliharaan->id_perangkat);

                $isSelesai = $validated['status_pemeliharaan'] === 'selesai';
                $tglSelesai = $isSelesai ? (($validated['tanggal_selesai'] ?? null) ?: Carbon::today()) : null;

                // Aturan: Ketika pemeliharaan selesai, petugas harus melakukan pemeriksaan akhir.
                // Jika perangkat dinyatakan baik dan layak digunakan, status perangkat kembali menjadi Tersedia.
                // Jika perangkat belum layak digunakan, jangan mengubah statusnya menjadi Tersedia.
                if ($isSelesai && $validated['hasil_akhir'] === 'layak_pakai' && $validated['kondisi_akhir'] === 'baik') {
                    $perangkat->update([
                        'kondisi' => 'baik',
                        'status_ketersediaan' => 'tersedia',
                    ]);
                } else {
                    $kondisiBaru = $validated['kondisi_akhir'] === 'baik' ? 'rusak_ringan' : $validated['kondisi_akhir'];
                    $perangkat->update([
                        'kondisi' => $kondisiBaru,
                        'status_ketersediaan' => 'dalam_perbaikan',
                    ]);
                }

                $pemeliharaan->update([
                    'id_petugas' => $petugas->id_user,
                    'tindakan_perbaikan' => $validated['tindakan_perbaikan'],
                    'status_pemeliharaan' => $validated['status_pemeliharaan'],
                    'hasil_akhir' => $isSelesai ? $validated['hasil_akhir'] : 'belum_ditentukan',
                    'tanggal_selesai' => $tglSelesai,
                ]);

                // Buat / perbarui dokumentasi pemeliharaan pada OAS
                OasDocumentService::generateDokumenPemeliharaan($pemeliharaan->fresh(), $petugas->id_user, 'dokumen_pemeliharaan');

                return $pemeliharaan->fresh('perangkat');
            });
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        $msgStatus = $pemeliharaan->perangkat->status_ketersediaan === 'tersedia'
            ? "Perangkat {$pemeliharaan->perangkat->kode_inventaris} dinyatakan Baik & Layak Pakai sehingga statusnya kembali menjadi TERSEDIA."
            : "Perangkat {$pemeliharaan->perangkat->kode_inventaris} tetap berstatus DALAM PERBAIKAN karena hasil pemeriksaan belum layak digunakan.";

        return redirect()->route('pemeliharaan.index')
            ->with('success', "Pemeliharaan {$pemeliharaan->kode_pemeliharaan} berhasil diperbarui! {$msgStatus} Dokumentasi Pemeliharaan PDF telah disimpan di OAS.");
    }

    public function generateDokumenOas($id)
    {
        $petugas = Auth::user();
        $pemeliharaan = Pemeliharaan::findOrFail($id);
        $dok = OasDocumentService::generateDokumenPemeliharaan($pemeliharaan, $petugas->id_user, 'dokumen_pemeliharaan');

        return redirect()->route('oas.show', $dok->id_dokumen)
            ->with('success', "Dokumentasi Pemeliharaan {$dok->kode_dokumen} berhasil dibuat pada modul OAS.");
    }
}
