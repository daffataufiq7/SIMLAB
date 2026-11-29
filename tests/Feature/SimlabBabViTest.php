<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\KategoriPerangkat;
use App\Models\Perangkat;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Pengembalian;
use App\Models\Pemeliharaan;
use App\Models\Dokumen;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SimlabBabViTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Skenario 1 – Input Inventaris
     * Petugas menambahkan perangkat baru -> tersimpan di DB, muncul di inventaris, jumlah inventaris MIS bertambah.
     */
    public function test_skenario_1_input_inventaris_perangkat_baru(): void
    {
        $petugas = User::where('email', 'petugas@simlab.test')->firstOrFail();
        $kepala = User::where('email', 'kepala@simlab.test')->firstOrFail();
        $kategori = KategoriPerangkat::firstOrFail();
        $initialCount = Perangkat::where('status_ketersediaan', '!=', 'nonaktif')->count();

        $response = $this->actingAs($petugas)->post(route('inventaris.store'), [
            'id_kategori' => $kategori->id_kategori,
            'kode_inventaris' => 'INV-TEST-999',
            'nama_perangkat' => 'PC Workstation Simulasi BAB VI',
            'merk_tipe' => 'Dell Precision 3660',
            'spesifikasi' => 'Intel Core i7 / 32GB RAM',
            'lokasi' => 'Lab. Pemrograman A (R.101)',
            'tahun_pengadaan' => 2026,
            'kondisi' => 'baik',
            'status_ketersediaan' => 'tersedia',
            'keterangan' => 'Unit uji skenario 1 BAB VI',
        ]);

        $response->assertRedirect(route('inventaris.index'));
        $this->assertDatabaseHas('perangkat', [
            'kode_inventaris' => 'INV-TEST-999',
            'status_ketersediaan' => 'tersedia',
            'kondisi' => 'baik',
        ]);

        $newCount = Perangkat::where('status_ketersediaan', '!=', 'nonaktif')->count();
        $this->assertEquals($initialCount + 1, $newCount);

        // Pastikan MIS Dashboard menampilkan jumlah inventaris yang bertambah
        $misRes = $this->actingAs($kepala)->get(route('dashboard'));
        $misRes->assertStatus(200);
        $misRes->assertSee((string) $newCount);
    }

    /**
     * Skenario 2 – Input Peminjaman & Verifikasi
     * Mahasiswa mengajukan peminjaman -> status Menunggu Verifikasi (perangkat belum Dipinjam) -> Petugas memverifikasi ->
     * status perangkat menjadi Dipinjam, dokumen OAS tersedia.
     */
    public function test_skenario_2_input_peminjaman_dan_verifikasi_petugas(): void
    {
        $mahasiswa = User::where('email', 'mahasiswa@simlab.test')->firstOrFail();
        $petugas = User::where('email', 'petugas@simlab.test')->firstOrFail();
        $unit = Perangkat::where('status_ketersediaan', 'tersedia')->where('kondisi', 'baik')->firstOrFail();

        // 1. Mahasiswa mengajukan peminjaman
        $resAjuan = $this->actingAs($mahasiswa)->post(route('peminjaman.store'), [
            'tanggal_pinjam' => Carbon::today()->format('Y-m-d'),
            'tanggal_rencana_kembali' => Carbon::today()->addDays(2)->format('Y-m-d'),
            'keperluan' => 'Uji Skenario 2 BAB VI',
            'catatan_peminjam' => 'Mohon disetujui',
            'perangkat_ids' => [$unit->id_perangkat],
        ]);

        $peminjaman = Peminjaman::where('keperluan', 'Uji Skenario 2 BAB VI')->latest('id_peminjaman')->firstOrFail();
        $resAjuan->assertRedirect(route('peminjaman.show', $peminjaman->id_peminjaman));
        $this->assertEquals('menunggu_verifikasi', $peminjaman->status_peminjaman);
        // Perangkat belum berubah menjadi dipinjam saat menunggu verifikasi
        $this->assertEquals('tersedia', $unit->fresh()->status_ketersediaan);

        // 2. Petugas memverifikasi (Setujui)
        $resApprove = $this->actingAs($petugas)->post(route('peminjaman.approve', $peminjaman->id_peminjaman), [
            'catatan_petugas' => 'Disetujui dalam Skenario 2',
        ]);

        $resApprove->assertRedirect(route('peminjaman.show', $peminjaman->id_peminjaman));
        $this->assertEquals('dipinjam', $peminjaman->fresh()->status_peminjaman);
        $this->assertEquals('dipinjam', $unit->fresh()->status_ketersediaan);

        // Dokumen Bukti Peminjaman OAS otomatis tersedia
        $this->assertDatabaseHas('dokumen', [
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'kategori_dokumen' => 'formulir_peminjaman',
            'is_otomatis' => 1,
        ]);
    }

    /**
     * Skenario 3 – Update Pengembalian Kondisi Baik
     * Petugas memproses pengembalian kondisi baik -> perangkat menjadi Tersedia, transaksi Selesai, bukti pengembalian OAS tersedia.
     */
    public function test_skenario_3_update_pengembalian_kondisi_baik(): void
    {
        $petugas = User::where('email', 'petugas@simlab.test')->firstOrFail();
        $peminjaman = Peminjaman::with('detailPeminjaman.perangkat')
            ->where('status_peminjaman', 'dipinjam')
            ->whereHas('detailPeminjaman', fn($q) => $q->where('status_item', 'dipinjam'), '=', 1)
            ->firstOrFail();

        $detail = $peminjaman->detailPeminjaman->first();
        $perangkat = $detail->perangkat;

        $res = $this->actingAs($petugas)->post(route('pengembalian.store'), [
            'id_detail' => $detail->id_detail,
            'tanggal_kembali' => Carbon::today()->format('Y-m-d'),
            'kondisi_kembali' => 'baik',
            'catatan_pemeriksaan' => 'Kondisi sangat baik dan lengkap',
        ]);

        $res->assertRedirect(route('peminjaman.show', $peminjaman->id_peminjaman));
        $this->assertEquals('tersedia', $perangkat->fresh()->status_ketersediaan);
        $this->assertEquals('selesai', $peminjaman->fresh()->status_peminjaman);

        $this->assertDatabaseHas('dokumen', [
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'kategori_dokumen' => 'formulir_pengembalian',
            'is_otomatis' => 1,
        ]);
    }

    /**
     * Skenario 4 – Update Pengembalian Kondisi Rusak & Skenario 5 – Penyelesaian Pemeliharaan
     */
    public function test_skenario_4_dan_5_pengembalian_rusak_dan_penyelesaian_pemeliharaan(): void
    {
        $petugas = User::where('email', 'petugas@simlab.test')->firstOrFail();
        $peminjaman = Peminjaman::with('detailPeminjaman.perangkat')
            ->where('status_peminjaman', 'dipinjam')
            ->whereHas('detailPeminjaman', fn($q) => $q->where('status_item', 'dipinjam'), '=', 1)
            ->firstOrFail();

        $detail = $peminjaman->detailPeminjaman->first();
        $perangkat = $detail->perangkat;

        // Skenario 4: Pengembalian kondisi rusak ringan
        $resRusak = $this->actingAs($petugas)->post(route('pengembalian.store'), [
            'id_detail' => $detail->id_detail,
            'tanggal_kembali' => Carbon::today()->format('Y-m-d'),
            'kondisi_kembali' => 'rusak_ringan',
            'catatan_pemeriksaan' => 'Tombol power longgar dan perlu perbaikan switch',
        ]);

        $resRusak->assertRedirect(route('peminjaman.show', $peminjaman->id_peminjaman));
        $this->assertEquals('dalam_perbaikan', $perangkat->fresh()->status_ketersediaan);
        $this->assertEquals('rusak_ringan', $perangkat->fresh()->kondisi);

        $pemeliharaan = Pemeliharaan::where('id_perangkat', $perangkat->id_perangkat)
            ->latest('id_pemeliharaan')
            ->firstOrFail();
        $this->assertEquals('menunggu_penanganan', $pemeliharaan->status_pemeliharaan);

        // Skenario 5: Penyelesaian Pemeliharaan & Pemeriksaan Akhir Layak Pakai
        $resSelesai = $this->actingAs($petugas)->put(route('pemeliharaan.update', $pemeliharaan->id_pemeliharaan), [
            'tindakan_perbaikan' => 'Penggantian switch tombol power dan uji fungsi normal',
            'status_pemeliharaan' => 'selesai',
            'hasil_akhir' => 'layak_pakai',
            'kondisi_akhir' => 'baik',
            'tanggal_selesai' => Carbon::today()->format('Y-m-d'),
        ]);

        $resSelesai->assertRedirect(route('pemeliharaan.index'));
        $this->assertEquals('selesai', $pemeliharaan->fresh()->status_pemeliharaan);
        $this->assertEquals('tersedia', $perangkat->fresh()->status_ketersediaan);
        $this->assertEquals('baik', $perangkat->fresh()->kondisi);
    }

    /**
     * Skenario 6 – Penolakan dan Validasi Keamanan / RBAC
     */
    public function test_skenario_6_penolakan_dan_validasi_keamanan_rbac(): void
    {
        $mahasiswa = User::where('email', 'mahasiswa@simlab.test')->firstOrFail();
        $petugas = User::where('email', 'petugas@simlab.test')->firstOrFail();

        // 1. Mahasiswa mencoba mengakses halaman manajemen inventaris petugas -> 403 Forbidden
        $this->actingAs($mahasiswa)->get(route('inventaris.create'))->assertStatus(403);
        // Mahasiswa mencoba mengakses laporan MIS kepala lab -> 403 Forbidden
        $this->actingAs($mahasiswa)->get(route('mis.laporan'))->assertStatus(403);
        // Mahasiswa mencoba mengakses manajemen user admin -> 403 Forbidden
        $this->actingAs($mahasiswa)->get(route('admin.users.index'))->assertStatus(403);

        // 2. Mahasiswa mencoba mengajukan perangkat yang sedang Dalam Perbaikan -> Ditolak sistem
        $unitPerbaikan = Perangkat::where('status_ketersediaan', 'dalam_perbaikan')->firstOrFail();
        $this->actingAs($mahasiswa)->post(route('peminjaman.store'), [
            'tanggal_pinjam' => Carbon::today()->format('Y-m-d'),
            'tanggal_rencana_kembali' => Carbon::today()->addDays(1)->format('Y-m-d'),
            'keperluan' => 'Mencoba pinjam unit rusak',
            'perangkat_ids' => [$unitPerbaikan->id_perangkat],
        ])->assertSessionHas('error');
        $this->assertEquals('dalam_perbaikan', $unitPerbaikan->fresh()->status_ketersediaan);

        // 3. Pengajuan yang ditolak tidak mengubah status perangkat
        $pengajuanMenunggu = Peminjaman::with('detailPeminjaman.perangkat')
            ->where('status_peminjaman', 'menunggu_verifikasi')
            ->firstOrFail();
        $unitMenunggu = $pengajuanMenunggu->detailPeminjaman->first()->perangkat;

        $this->actingAs($petugas)->post(route('peminjaman.reject', $pengajuanMenunggu->id_peminjaman), [
            'catatan_petugas' => 'Ditolak karena jadwal praktikum penuh',
        ]);
        $this->assertEquals('ditolak', $pengajuanMenunggu->fresh()->status_peminjaman);
        $this->assertEquals('tersedia', $unitMenunggu->fresh()->status_ketersediaan);

        // 4. Pengembalian ganda untuk detail yang sudah dikembalikan -> Ditolak sistem
        $detailSudahKembali = DetailPeminjaman::where('status_item', 'dikembalikan')->firstOrFail();
        $this->actingAs($petugas)->post(route('pengembalian.store'), [
            'id_detail' => $detailSudahKembali->id_detail,
            'tanggal_kembali' => Carbon::today()->format('Y-m-d'),
            'kondisi_kembali' => 'baik',
        ])->assertSessionHas('error');
    }
}
