<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Pengembalian;
use App\Models\Pemeliharaan;
use App\Models\Perangkat;
use App\Services\OasDocumentService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PengembalianController extends Controller
{
    /**
     * Halaman Pengembalian Perangkat untuk Petugas (Form + Riwayat Pengembalian).
     */
    public function index(Request $request)
    {
        $transaksiAktif = Peminjaman::with(['peminjam', 'detailPeminjaman.perangkat.kategori', 'detailPeminjaman.pengembalian'])
            ->where('status_peminjaman', 'dipinjam')
            ->orderBy('tanggal_rencana_kembali', 'asc')
            ->get();

        $selectedPeminjaman = null;
        if ($request->filled('id_peminjaman')) {
            $selectedPeminjaman = Peminjaman::with(['peminjam', 'detailPeminjaman.perangkat.kategori', 'detailPeminjaman.pengembalian'])
                ->find($request->id_peminjaman);
        } elseif ($transaksiAktif->isNotEmpty()) {
            $selectedPeminjaman = $transaksiAktif->first();
        }

        $queryRiwayat = Pengembalian::with([
            'detailPeminjaman.peminjaman.peminjam',
            'detailPeminjaman.perangkat.kategori',
            'petugas',
        ]);

        if ($request->filled('q')) {
            $q = trim($request->q);
            $queryRiwayat->where(function ($sub) use ($q) {
                $sub->where('kode_pengembalian', 'like', "%{$q}%")
                    ->orWhereHas('detailPeminjaman.peminjaman', function ($p) use ($q) {
                        $p->where('kode_peminjaman', 'like', "%{$q}%");
                    })
                    ->orWhereHas('detailPeminjaman.peminjaman.peminjam', function ($u) use ($q) {
                        $u->where('nama', 'like', "%{$q}%")->orWhere('nim_nip', 'like', "%{$q}%");
                    })
                    ->orWhereHas('detailPeminjaman.perangkat', function ($pr) use ($q) {
                        $pr->where('kode_inventaris', 'like', "%{$q}%")->orWhere('nama_perangkat', 'like', "%{$q}%");
                    });
            });
        }

        if ($request->filled('kondisi')) {
            $queryRiwayat->where('kondisi_kembali', $request->kondisi);
        }

        $riwayatPengembalian = $queryRiwayat->latest('id_pengembalian')->paginate(10)->withQueryString();

        return view('tps.pengembalian.index', compact(
            'transaksiAktif',
            'selectedPeminjaman',
            'riwayatPengembalian'
        ));
    }

    /**
     * Halaman Pengembalian untuk Mahasiswa (melihat perangkat yang sedang dipinjam & mengajukan pengembalian ke petugas).
     */
    public function mahasiswaIndex()
    {
        $user = Auth::user();
        $peminjamanAktif = Peminjaman::with(['detailPeminjaman.perangkat.kategori', 'detailPeminjaman.pengembalian'])
            ->where('id_user', $user->id_user)
            ->where('status_peminjaman', 'dipinjam')
            ->latest('tanggal_pinjam')
            ->get();

        $riwayatKembali = Pengembalian::with(['detailPeminjaman.peminjaman', 'detailPeminjaman.perangkat.kategori', 'petugas'])
            ->whereHas('detailPeminjaman.peminjaman', function ($q) use ($user) {
                $q->where('id_user', $user->id_user);
            })
            ->latest('id_pengembalian')
            ->paginate(10);

        return view('tps.pengembalian.mahasiswa', compact('peminjamanAktif', 'riwayatKembali'));
    }

    /**
     * Mahasiswa mengirim penanda kesiapan pengembalian perangkat kepada petugas.
     */
    public function ajukanPengembalianMahasiswa(Request $request, $idPeminjaman)
    {
        $user = Auth::user();
        $peminjaman = Peminjaman::where('id_peminjaman', $idPeminjaman)
            ->where('id_user', $user->id_user)
            ->where('status_peminjaman', 'dipinjam')
            ->firstOrFail();

        $catatanBaru = trim(($peminjaman->catatan_peminjam ? $peminjaman->catatan_peminjam . ' | ' : '') . '[SIAP DIKEMBALIKAN pada ' . Carbon::now()->format('d/m/Y H:i') . ': ' . ($request->input('catatan_pengembalian') ?: 'Mahasiswa mengajukan pemeriksaan pengembalian di meja petugas') . ']');

        $peminjaman->update([
            'catatan_peminjam' => $catatanBaru,
        ]);

        return back()->with('success', "Permintaan pemeriksaan pengembalian untuk transaksi {$peminjaman->kode_peminjaman} telah disampaikan kepada Petugas Laboratorium. Silakan serahkan fisik perangkat ke meja layanan.");
    }

    /**
     * Petugas memproses pengembalian satu unit perangkat (detail_peminjaman).
     */
    public function store(Request $request)
    {
        $petugas = Auth::user();

        $validated = $request->validate([
            'id_detail' => ['required', 'integer', 'exists:detail_peminjaman,id_detail'],
            'tanggal_kembali' => ['required', 'date'],
            'kondisi_kembali' => ['required', Rule::in(['baik', 'rusak_ringan', 'rusak_berat'])],
            'catatan_pemeriksaan' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $result = DB::transaction(function () use ($validated, $petugas) {
                $detail = DetailPeminjaman::with(['peminjaman', 'perangkat', 'pengembalian'])
                    ->lockForUpdate()
                    ->findOrFail($validated['id_detail']);

                $peminjaman = Peminjaman::lockForUpdate()->findOrFail($detail->id_peminjaman);
                $perangkat = Perangkat::lockForUpdate()->findOrFail($detail->id_perangkat);

                // Cegah pengembalian ganda untuk detail yang sama
                if ($detail->pengembalian || $detail->status_item === 'dikembalikan') {
                    throw new \RuntimeException("Perangkat {$perangkat->kode_inventaris} pada transaksi ini sudah pernah dicatat pengembaliannya (pengembalian ganda ditolak).");
                }

                if ($peminjaman->status_peminjaman !== 'dipinjam') {
                    throw new \RuntimeException("Transaksi {$peminjaman->kode_peminjaman} tidak berstatus sedang dipinjam.");
                }

                $tglKembali = Carbon::parse($validated['tanggal_kembali'])->startOfDay();
                $tglPinjam = Carbon::parse($peminjaman->tanggal_pinjam)->startOfDay();
                $tglRencana = Carbon::parse($peminjaman->tanggal_rencana_kembali)->startOfDay();

                // Pengembalian tidak boleh dicatat sebelum peminjaman berlangsung
                if ($tglKembali->lt($tglPinjam)) {
                    throw new \RuntimeException("Tanggal pengembalian aktual ({$tglKembali->format('d/m/Y')}) tidak boleh lebih awal dari tanggal peminjaman ({$tglPinjam->format('d/m/Y')}).");
                }

                // Jika kondisi rusak, wajib isi catatan kerusakan
                if (in_array($validated['kondisi_kembali'], ['rusak_ringan', 'rusak_berat'], true) && empty(trim((string) ($validated['catatan_pemeriksaan'] ?? '')))) {
                    throw new \RuntimeException('Untuk perangkat yang dikembalikan dalam kondisi Rusak Ringan atau Rusak Berat, kolom Catatan Pemeriksaan / Deskripsi Kerusakan wajib diisi.');
                }

                $keterlambatanHari = $tglKembali->gt($tglRencana)
                    ? (int) $tglRencana->diffInDays($tglKembali)
                    : 0;

                $nextNum = (Pengembalian::max('id_pengembalian') ?? 0) + 1;
                $kodePengembalian = sprintf('PG-%s-%04d', Carbon::now()->format('Ymd'), $nextNum);

                $pengembalian = Pengembalian::create([
                    'kode_pengembalian' => $kodePengembalian,
                    'id_detail' => $detail->id_detail,
                    'id_petugas' => $petugas->id_user,
                    'tanggal_kembali' => $tglKembali,
                    'kondisi_kembali' => $validated['kondisi_kembali'],
                    'keterlambatan_hari' => $keterlambatanHari,
                    'catatan_pemeriksaan' => ($validated['catatan_pemeriksaan'] ?? null) ?: 'Perangkat telah diperiksa dalam kondisi baik dan lengkap.',
                ]);

                $detail->update(['status_item' => 'dikembalikan']);

                $pemeliharaanBaru = null;
                if ($validated['kondisi_kembali'] === 'baik') {
                    // Jika kondisi Baik, status perangkat menjadi Tersedia
                    $perangkat->update([
                        'kondisi' => 'baik',
                        'status_ketersediaan' => 'tersedia',
                    ]);
                } else {
                    // Jika kondisi Rusak Ringan atau Rusak Berat, status perangkat menjadi Dalam Perbaikan & buat catatan pemeliharaan
                    $perangkat->update([
                        'kondisi' => $validated['kondisi_kembali'],
                        'status_ketersediaan' => 'dalam_perbaikan',
                    ]);

                    $nextMnt = (Pemeliharaan::max('id_pemeliharaan') ?? 0) + 1;
                    $kodeMnt = sprintf('MNT-%s-%04d', Carbon::now()->format('Ymd'), $nextMnt);

                    $pemeliharaanBaru = Pemeliharaan::create([
                        'kode_pemeliharaan' => $kodeMnt,
                        'id_perangkat' => $perangkat->id_perangkat,
                        'id_petugas' => $petugas->id_user,
                        'tanggal_pemeriksaan' => $tglKembali,
                        'deskripsi_kerusakan' => "Kerusakan saat pengembalian transaksi {$peminjaman->kode_peminjaman} ({$pengembalian->kondisi_kembali_label}): " . $validated['catatan_pemeriksaan'],
                        'tindakan_perbaikan' => 'Menunggu pemeriksaan teknis lebih lanjut mengacu pada SOP KMS.',
                        'status_pemeliharaan' => 'menunggu_penanganan',
                        'hasil_akhir' => 'belum_ditentukan',
                    ]);

                    OasDocumentService::generateDokumenPemeliharaan($pemeliharaanBaru, $petugas->id_user, 'dokumen_kerusakan');
                }

                // Cek apakah seluruh detail peminjaman dalam transaksi ini sudah dikembalikan
                $belumKembaliCount = DetailPeminjaman::where('id_peminjaman', $peminjaman->id_peminjaman)
                    ->where('status_item', '!=', 'dikembalikan')
                    ->count();

                if ($belumKembaliCount === 0) {
                    $peminjaman->update(['status_peminjaman' => 'selesai']);
                }

                // Buat / perbarui dokumen Bukti Pengembalian pada OAS
                OasDocumentService::generateBuktiPengembalian($peminjaman->fresh(), $petugas->id_user);

                return [
                    'pengembalian' => $pengembalian,
                    'peminjaman' => $peminjaman->fresh(),
                    'perangkat' => $perangkat->fresh(),
                    'pemeliharaan' => $pemeliharaanBaru,
                ];
            });
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $peminjaman = $result['peminjaman'];
        $perangkat = $result['perangkat'];
        $pemeliharaan = $result['pemeliharaan'];

        if ($pemeliharaan) {
            return redirect()->route('peminjaman.show', $peminjaman->id_peminjaman)
                ->with('success', "Pengembalian perangkat {$perangkat->kode_inventaris} dalam kondisi {$perangkat->kondisi_label} berhasil dicatat! Status perangkat otomatis berubah menjadi Dalam Perbaikan, tiket pemeliharaan {$pemeliharaan->kode_pemeliharaan} serta Berita Acara Kerusakan OAS telah dibuat.");
        }

        return redirect()->route('peminjaman.show', $peminjaman->id_peminjaman)
            ->with('success', "Pengembalian perangkat {$perangkat->kode_inventaris} dengan kondisi Baik berhasil dicatat! Status perangkat kembali Tersedia dan Bukti Pengembalian OAS telah diperbarui.");
    }
}
