<?php

namespace App\Services;

use App\Models\Dokumen;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Pemeliharaan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class OasDocumentService
{
    /**
     * Buat atau perbarui dokumen PDF Bukti Peminjaman dari TPS tanpa duplikasi.
     */
    public static function generateBuktiPeminjaman(Peminjaman $peminjaman, int $idUserActor, bool $writeFile = true): Dokumen
    {
        $peminjaman->load(['peminjam', 'petugas', 'detailPeminjaman.perangkat.kategori']);

        $existing = Dokumen::where('id_peminjaman', $peminjaman->id_peminjaman)
            ->where('kategori_dokumen', 'formulir_peminjaman')
            ->where('is_otomatis', true)
            ->first();

        $kodeDokumen = $existing ? $existing->kode_dokumen : 'DOC-PIN-' . str_replace('PJ-', '', $peminjaman->kode_peminjaman);
        $fileName = 'Bukti_Peminjaman_' . $peminjaman->kode_peminjaman . '.pdf';
        $relativePath = 'dokumen_oas/' . $fileName;

        if ($writeFile) {
            $pdf = Pdf::loadView('pdf.bukti_peminjaman', [
                'peminjaman' => $peminjaman,
                'kodeDokumen' => $kodeDokumen,
                'tanggalCetak' => Carbon::now(),
            ])->setPaper('a4', 'portrait');

            $content = $pdf->output();
            Storage::disk('local')->put($relativePath, $content);
            $fileSize = strlen($content);
        } else {
            $fileSize = 24576;
        }

        if ($existing) {
            $existing->update([
                'judul_dokumen' => 'Bukti Peminjaman Perangkat - ' . $peminjaman->kode_peminjaman,
                'nama_file' => $fileName,
                'path_file' => $relativePath,
                'ukuran_file' => $fileSize,
                'tanggal_dokumen' => $peminjaman->tanggal_pinjam ?? Carbon::today(),
                'deskripsi' => 'Dokumen bukti penyerahan peminjaman perangkat laboratorium atas nama ' . ($peminjaman->peminjam->nama ?? '-') . ' (' . $peminjaman->keperluan . ').',
            ]);
            return $existing;
        }

        return Dokumen::create([
            'kode_dokumen' => $kodeDokumen,
            'id_user' => $idUserActor,
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'judul_dokumen' => 'Bukti Peminjaman Perangkat - ' . $peminjaman->kode_peminjaman,
            'kategori_dokumen' => 'formulir_peminjaman',
            'nama_file' => $fileName,
            'path_file' => $relativePath,
            'tipe_file' => 'PDF',
            'ukuran_file' => $fileSize,
            'deskripsi' => 'Dokumen bukti penyerahan peminjaman perangkat laboratorium atas nama ' . ($peminjaman->peminjam->nama ?? '-') . ' (' . $peminjaman->keperluan . ').',
            'is_otomatis' => true,
            'tanggal_dokumen' => $peminjaman->tanggal_pinjam ?? Carbon::today(),
        ]);
    }

    /**
     * Buat atau perbarui dokumen PDF Bukti Pengembalian dari TPS tanpa duplikasi.
     */
    public static function generateBuktiPengembalian(Peminjaman $peminjaman, int $idUserActor, bool $writeFile = true): Dokumen
    {
        $peminjaman->load(['peminjam', 'petugas', 'detailPeminjaman.perangkat.kategori', 'detailPeminjaman.pengembalian.petugas']);

        $existing = Dokumen::where('id_peminjaman', $peminjaman->id_peminjaman)
            ->where('kategori_dokumen', 'formulir_pengembalian')
            ->where('is_otomatis', true)
            ->first();

        $kodeDokumen = $existing ? $existing->kode_dokumen : 'DOC-KEM-' . str_replace('PJ-', '', $peminjaman->kode_peminjaman);
        $fileName = 'Bukti_Pengembalian_' . $peminjaman->kode_peminjaman . '.pdf';
        $relativePath = 'dokumen_oas/' . $fileName;

        if ($writeFile) {
            $pdf = Pdf::loadView('pdf.bukti_pengembalian', [
                'peminjaman' => $peminjaman,
                'kodeDokumen' => $kodeDokumen,
                'tanggalCetak' => Carbon::now(),
            ])->setPaper('a4', 'portrait');

            $content = $pdf->output();
            Storage::disk('local')->put($relativePath, $content);
            $fileSize = strlen($content);
        } else {
            $fileSize = 26624;
        }

        if ($existing) {
            $existing->update([
                'judul_dokumen' => 'Bukti Pengembalian Perangkat - ' . $peminjaman->kode_peminjaman,
                'nama_file' => $fileName,
                'path_file' => $relativePath,
                'ukuran_file' => $fileSize,
                'tanggal_dokumen' => Carbon::today(),
                'deskripsi' => 'Berita acara pemeriksaan dan bukti pengembalian perangkat transaksi ' . $peminjaman->kode_peminjaman . ' oleh ' . ($peminjaman->peminjam->nama ?? '-'),
            ]);
            return $existing;
        }

        return Dokumen::create([
            'kode_dokumen' => $kodeDokumen,
            'id_user' => $idUserActor,
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'judul_dokumen' => 'Bukti Pengembalian Perangkat - ' . $peminjaman->kode_peminjaman,
            'kategori_dokumen' => 'formulir_pengembalian',
            'nama_file' => $fileName,
            'path_file' => $relativePath,
            'tipe_file' => 'PDF',
            'ukuran_file' => $fileSize,
            'deskripsi' => 'Berita acara pemeriksaan dan bukti pengembalian perangkat transaksi ' . $peminjaman->kode_peminjaman . ' oleh ' . ($peminjaman->peminjam->nama ?? '-'),
            'is_otomatis' => true,
            'tanggal_dokumen' => Carbon::today(),
        ]);
    }

    /**
     * Buat atau perbarui dokumen PDF Dokumentasi Kerusakan / Pemeliharaan tanpa duplikasi.
     */
    public static function generateDokumenPemeliharaan(Pemeliharaan $pemeliharaan, int $idUserActor, string $kategori = 'dokumen_pemeliharaan', bool $writeFile = true): Dokumen
    {
        $pemeliharaan->load(['perangkat.kategori', 'petugas']);

        $existing = Dokumen::where('id_pemeliharaan', $pemeliharaan->id_pemeliharaan)
            ->where('kategori_dokumen', $kategori)
            ->where('is_otomatis', true)
            ->first();

        $prefix = $kategori === 'dokumen_kerusakan' ? 'DOC-RSK-' : 'DOC-MNT-';
        $kodeDokumen = $existing ? $existing->kode_dokumen : $prefix . str_replace('MNT-', '', $pemeliharaan->kode_pemeliharaan);
        $labelJenis = $kategori === 'dokumen_kerusakan' ? 'Berita_Acara_Kerusakan' : 'Dokumentasi_Pemeliharaan';
        $fileName = $labelJenis . '_' . $pemeliharaan->kode_pemeliharaan . '.pdf';
        $relativePath = 'dokumen_oas/' . $fileName;

        if ($writeFile) {
            $pdf = Pdf::loadView('pdf.dokumen_pemeliharaan', [
                'pemeliharaan' => $pemeliharaan,
                'kodeDokumen' => $kodeDokumen,
                'kategori' => $kategori,
                'tanggalCetak' => Carbon::now(),
            ])->setPaper('a4', 'portrait');

            $content = $pdf->output();
            Storage::disk('local')->put($relativePath, $content);
            $fileSize = strlen($content);
        } else {
            $fileSize = 22528;
        }

        $judul = ($kategori === 'dokumen_kerusakan' ? 'Laporan Kerusakan Perangkat - ' : 'Dokumentasi Pemeliharaan - ')
            . $pemeliharaan->kode_pemeliharaan . ' (' . ($pemeliharaan->perangkat->kode_inventaris ?? '') . ')';

        if ($existing) {
            $existing->update([
                'judul_dokumen' => $judul,
                'nama_file' => $fileName,
                'path_file' => $relativePath,
                'ukuran_file' => $fileSize,
                'tanggal_dokumen' => $pemeliharaan->tanggal_selesai ?? $pemeliharaan->tanggal_pemeriksaan,
                'deskripsi' => $pemeliharaan->deskripsi_kerusakan . ($pemeliharaan->tindakan_perbaikan ? ' | Tindakan: ' . $pemeliharaan->tindakan_perbaikan : ''),
            ]);
            return $existing;
        }

        return Dokumen::create([
            'kode_dokumen' => $kodeDokumen,
            'id_user' => $idUserActor,
            'id_pemeliharaan' => $pemeliharaan->id_pemeliharaan,
            'judul_dokumen' => $judul,
            'kategori_dokumen' => $kategori,
            'nama_file' => $fileName,
            'path_file' => $relativePath,
            'tipe_file' => 'PDF',
            'ukuran_file' => $fileSize,
            'deskripsi' => $pemeliharaan->deskripsi_kerusakan . ($pemeliharaan->tindakan_perbaikan ? ' | Tindakan: ' . $pemeliharaan->tindakan_perbaikan : ''),
            'is_otomatis' => true,
            'tanggal_dokumen' => $pemeliharaan->tanggal_selesai ?? $pemeliharaan->tanggal_pemeriksaan,
        ]);
    }
}
