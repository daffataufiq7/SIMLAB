<?php

namespace Tests\Feature;

use App\Models\ArtikelKms;
use App\Models\DetailPeminjaman;
use App\Models\Dokumen;
use App\Models\KategoriPerangkat;
use App\Models\Pemeliharaan;
use App\Models\Peminjaman;
use App\Models\Perangkat;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SimlabAllRolesTest extends TestCase
{
    use DatabaseTransactions;

    public function test_role_mahasiswa_full_workflow_and_rbac(): void
    {
        $mhs = User::where('email', 'mahasiswa@simlab.test')->firstOrFail();
        $unit1 = Perangkat::where('status_ketersediaan', 'tersedia')->where('kondisi', 'baik')->firstOrFail();
        $unit2 = Perangkat::where('status_ketersediaan', 'tersedia')->where('kondisi', 'baik')
            ->where('id_perangkat', '!=', $unit1->id_perangkat)->firstOrFail();

        // Dashboard, katalog, profil, notifikasi, KMS
        $this->actingAs($mhs)->get('/dashboard')->assertStatus(200);
        $this->actingAs($mhs)->get('/katalog-perangkat')->assertStatus(200);
        $this->actingAs($mhs)->get('/inventaris/' . $unit1->id_perangkat)->assertStatus(200);
        $this->actingAs($mhs)->get('/profil')->assertStatus(200);
        $this->actingAs($mhs)->get('/notifikasi')->assertStatus(200);
        $this->actingAs($mhs)->get('/kms')->assertStatus(200);

        $this->actingAs($mhs)->put('/profil', [
            'nama' => $mhs->nama,
            'no_telepon' => '081399990000',
            'prodi_unit' => $mhs->prodi_unit,
        ])->assertRedirect();

        // Input pengajuan peminjaman
        $this->actingAs($mhs)->get('/peminjaman/ajukan')->assertStatus(200);
        $this->actingAs($mhs)->post('/peminjaman', [
            'tanggal_pinjam' => Carbon::today()->format('Y-m-d'),
            'tanggal_rencana_kembali' => Carbon::today()->addDays(2)->format('Y-m-d'),
            'keperluan' => 'Uji Mahasiswa Input Peminjaman',
            'catatan_peminjam' => 'Ruang Lab A',
            'perangkat_ids' => [$unit1->id_perangkat],
        ])->assertRedirect();

        $peminjaman = Peminjaman::where('keperluan', 'Uji Mahasiswa Input Peminjaman')->firstOrFail();
        $this->assertEquals('menunggu_verifikasi', $peminjaman->status_peminjaman);
        $this->assertEquals(1, $peminjaman->detailPeminjaman()->count());

        // Edit pengajuan (ubah perangkat dari unit1 ke unit2)
        $this->actingAs($mhs)->get('/peminjaman/' . $peminjaman->id_peminjaman . '/edit')->assertStatus(200);
        $this->actingAs($mhs)->put('/peminjaman/' . $peminjaman->id_peminjaman, [
            'tanggal_pinjam' => Carbon::today()->format('Y-m-d'),
            'tanggal_rencana_kembali' => Carbon::today()->addDays(3)->format('Y-m-d'),
            'keperluan' => 'Uji Mahasiswa Update Peminjaman',
            'catatan_peminjam' => 'Diubah ke unit 2',
            'perangkat_ids' => [$unit2->id_perangkat],
        ])->assertRedirect(route('peminjaman.show', $peminjaman->id_peminjaman));

        $peminjaman->refresh();
        $this->assertEquals('Uji Mahasiswa Update Peminjaman', $peminjaman->keperluan);
        $detail = $peminjaman->detailPeminjaman()->firstOrFail();
        $this->assertEquals($unit2->id_perangkat, $detail->id_perangkat);
        $this->assertEquals('menunggu', $detail->status_item);

        // Transaksi saya, riwayat, pengembalian saya
        $this->actingAs($mhs)->get('/transaksi-saya')->assertStatus(200);
        $this->actingAs($mhs)->get('/riwayat-peminjaman')->assertStatus(200);
        $this->actingAs($mhs)->get('/pengembalian-saya')->assertStatus(200);

        $trxAktif = Peminjaman::where('id_user', $mhs->id_user)->where('status_peminjaman', 'dipinjam')->first();
        if ($trxAktif) {
            $this->actingAs($mhs)->post('/pengembalian-saya/' . $trxAktif->id_peminjaman . '/ajukan', [
                'catatan_pengembalian' => 'Siap diserahkan ke meja petugas',
            ])->assertRedirect();
        }

        // RBAC negatif: mahasiswa tidak boleh mengakses route petugas / kepala_lab / admin
        $this->actingAs($mhs)->get('/inventaris')->assertStatus(403);
        $this->actingAs($mhs)->get('/mis/dashboard')->assertStatus(403);
        $this->actingAs($mhs)->get('/admin/pengguna')->assertStatus(403);
    }

    public function test_role_petugas_full_workflow_and_peminjaman_update_transitions(): void
    {
        Storage::fake('local');

        $petugas = User::where('email', 'petugas@simlab.test')->firstOrFail();
        $mhs = User::where('email', 'mahasiswa@simlab.test')->firstOrFail();
        $kategori = KategoriPerangkat::firstOrFail();

        // Inventaris tambah, update, hapus (unit belum pernah dipinjam)
        $this->actingAs($petugas)->get('/inventaris/tambah')->assertStatus(200);
        $this->actingAs($petugas)->post('/inventaris', [
            'id_kategori' => $kategori->id_kategori,
            'kode_inventaris' => 'INV-TEST-ALL-01',
            'nama_perangkat' => 'Perangkat Uji Petugas',
            'merk_tipe' => 'ASUS ProArt',
            'lokasi' => 'Lab A',
            'tahun_pengadaan' => 2025,
            'kondisi' => 'baik',
            'status_ketersediaan' => 'tersedia',
        ])->assertRedirect(route('inventaris.index'));

        $unitBaru = Perangkat::where('kode_inventaris', 'INV-TEST-ALL-01')->firstOrFail();
        $this->actingAs($petugas)->get('/inventaris/' . $unitBaru->id_perangkat . '/edit')->assertStatus(200);
        $this->actingAs($petugas)->put('/inventaris/' . $unitBaru->id_perangkat, [
            'id_kategori' => $kategori->id_kategori,
            'kode_inventaris' => 'INV-TEST-ALL-01',
            'nama_perangkat' => 'Perangkat Uji Petugas Edit',
            'merk_tipe' => 'ASUS ProArt V2',
            'lokasi' => 'Lab B',
            'tahun_pengadaan' => 2025,
            'kondisi' => 'baik',
            'status_ketersediaan' => 'tersedia',
        ])->assertRedirect();

        // Peminjaman: buat menunggu lalu ubah status ke dipinjam via Edit/Update form (harus sukses & buat PDF OAS)
        $this->actingAs($petugas)->post('/peminjaman', [
            'id_user_peminjam' => $mhs->id_user,
            'tanggal_pinjam' => Carbon::today()->format('Y-m-d'),
            'tanggal_rencana_kembali' => Carbon::today()->addDays(1)->format('Y-m-d'),
            'keperluan' => 'Uji Edit Transaksi Menunggu ke Dipinjam',
            'perangkat_ids' => [$unitBaru->id_perangkat],
        ])->assertRedirect();

        $pjEdit = Peminjaman::where('keperluan', 'Uji Edit Transaksi Menunggu ke Dipinjam')->firstOrFail();
        $this->actingAs($petugas)->put('/peminjaman/' . $pjEdit->id_peminjaman, [
            'id_user_peminjam' => $mhs->id_user,
            'tanggal_pinjam' => Carbon::today()->format('Y-m-d'),
            'tanggal_rencana_kembali' => Carbon::today()->addDays(4)->format('Y-m-d'),
            'keperluan' => 'Uji Edit Transaksi Disetujui',
            'status_peminjaman' => 'dipinjam',
            'catatan_petugas' => 'Disetujui lewat form update',
            'perangkat_ids' => [$unitBaru->id_perangkat],
        ])->assertRedirect(route('peminjaman.show', $pjEdit->id_peminjaman));

        $pjEdit->refresh();
        $unitBaru->refresh();
        $this->assertEquals('dipinjam', $pjEdit->status_peminjaman);
        $this->assertEquals('dipinjam', $unitBaru->status_ketersediaan);
        $this->assertTrue(Dokumen::where('id_peminjaman', $pjEdit->id_peminjaman)->where('kategori_dokumen', 'formulir_peminjaman')->exists());

        // Uji juga transisi Ditolak via form update (harus memakai enum 'ditolak', bukan 'dibatalkan')
        $unitCadangan = Perangkat::where('status_ketersediaan', 'tersedia')->where('kondisi', 'baik')->firstOrFail();
        $this->actingAs($petugas)->post('/peminjaman', [
            'id_user_peminjam' => $mhs->id_user,
            'tanggal_pinjam' => Carbon::today()->format('Y-m-d'),
            'tanggal_rencana_kembali' => Carbon::today()->addDays(1)->format('Y-m-d'),
            'keperluan' => 'Uji Edit Transaksi ke Ditolak',
            'perangkat_ids' => [$unitCadangan->id_perangkat],
        ])->assertRedirect();

        $pjTolak = Peminjaman::where('keperluan', 'Uji Edit Transaksi ke Ditolak')->firstOrFail();
        $this->actingAs($petugas)->put('/peminjaman/' . $pjTolak->id_peminjaman, [
            'id_user_peminjam' => $mhs->id_user,
            'tanggal_pinjam' => Carbon::today()->format('Y-m-d'),
            'tanggal_rencana_kembali' => Carbon::today()->addDays(1)->format('Y-m-d'),
            'keperluan' => 'Uji Edit Transaksi ke Ditolak',
            'status_peminjaman' => 'ditolak',
            'catatan_petugas' => 'Ditolak via form update',
            'perangkat_ids' => [$unitCadangan->id_perangkat],
        ])->assertRedirect();

        $pjTolak->refresh();
        $this->assertEquals('ditolak', $pjTolak->status_peminjaman);
        $this->assertEquals('ditolak', $pjTolak->detailPeminjaman()->firstOrFail()->status_item);

        // Pengembalian kondisi baik -> kembalikan unitBaru agar bisa lanjut ke pemeliharaan & hapus
        $detailUnitBaru = DetailPeminjaman::where('id_peminjaman', $pjEdit->id_peminjaman)->firstOrFail();
        $this->actingAs($petugas)->post('/pengembalian', [
            'id_detail' => $detailUnitBaru->id_detail,
            'tanggal_kembali' => Carbon::today()->format('Y-m-d'),
            'kondisi_kembali' => 'baik',
            'catatan_pemeriksaan' => 'Kembali mulus',
        ])->assertRedirect();

        // Pemeliharaan input & update selesai
        $this->actingAs($petugas)->post('/pemeliharaan', [
            'id_perangkat' => $unitBaru->id_perangkat,
            'tanggal_pemeriksaan' => Carbon::today()->format('Y-m-d'),
            'kondisi_perangkat' => 'rusak_ringan',
            'deskripsi_kerusakan' => 'Port USB longgar',
            'status_pemeliharaan' => 'dalam_proses',
        ])->assertRedirect(route('pemeliharaan.index'));

        $mnt = Pemeliharaan::where('id_perangkat', $unitBaru->id_perangkat)->latest('id_pemeliharaan')->firstOrFail();
        $this->actingAs($petugas)->put('/pemeliharaan/' . $mnt->id_pemeliharaan, [
            'tindakan_perbaikan' => 'Ganti modul port USB',
            'status_pemeliharaan' => 'selesai',
            'hasil_akhir' => 'layak_pakai',
            'kondisi_akhir' => 'baik',
            'tanggal_selesai' => Carbon::today()->format('Y-m-d'),
        ])->assertRedirect(route('pemeliharaan.index'));

        // OAS upload, update, download, delete
        $pdfFake = UploadedFile::fake()->create('sop_uji.pdf', 100, 'application/pdf');
        $this->actingAs($petugas)->post('/oas/dokumen', [
            'judul_dokumen' => 'Dokumen SOP Uji OAS',
            'kategori_dokumen' => 'dokumen_sop',
            'tanggal_dokumen' => Carbon::today()->format('Y-m-d'),
            'deskripsi' => 'SOP uji unggah',
            'file_dokumen' => $pdfFake,
        ])->assertRedirect(route('oas.index'));

        $dokUpload = Dokumen::where('judul_dokumen', 'Dokumen SOP Uji OAS')->firstOrFail();
        $this->actingAs($petugas)->get('/oas/dokumen/' . $dokUpload->id_dokumen)->assertStatus(200);
        $this->actingAs($petugas)->get('/oas/dokumen/' . $dokUpload->id_dokumen . '/unduh')->assertStatus(200);
        $this->actingAs($petugas)->put('/oas/dokumen/' . $dokUpload->id_dokumen, [
            'judul_dokumen' => 'Dokumen SOP Uji OAS Updated',
            'kategori_dokumen' => 'dokumen_sop',
            'tanggal_dokumen' => Carbon::today()->format('Y-m-d'),
            'deskripsi' => 'SOP uji edit',
        ])->assertRedirect();
        $this->actingAs($petugas)->delete('/oas/dokumen/' . $dokUpload->id_dokumen)->assertRedirect();

        // KMS create, show, edit, update, delete
        $this->actingAs($petugas)->get('/kms/tambah')->assertStatus(200);
        $this->actingAs($petugas)->post('/kms', [
            'judul_artikel' => 'Panduan Uji KMS SIMLAB',
            'kategori_artikel' => 'troubleshooting',
            'ringkasan' => 'Ringkasan panduan troubleshoot uji coba.',
            'isi_artikel' => 'Langkah-langkah penanganan perangkat keras laboratorium secara terstruktur dan sesuai SOP keselamatan.',
            'tag_perangkat' => 'PC, Monitor',
            'status_publikasi' => 'dipublikasikan',
            'tanggal_publikasi' => Carbon::today()->format('Y-m-d'),
        ])->assertRedirect();

        $artikel = ArtikelKms::where('judul_artikel', 'Panduan Uji KMS SIMLAB')->firstOrFail();
        $this->actingAs($petugas)->get('/kms/' . $artikel->id_artikel . '/edit')->assertStatus(200);
        $this->actingAs($petugas)->put('/kms/' . $artikel->id_artikel, [
            'judul_artikel' => 'Panduan Uji KMS SIMLAB Rev 2',
            'kategori_artikel' => 'troubleshooting',
            'ringkasan' => 'Ringkasan revisi 2.',
            'isi_artikel' => 'Isi revisi panduan penanganan perangkat keras laboratorium yang lengkap dan mudah diikuti petugas.',
            'status_publikasi' => 'dipublikasikan',
            'tanggal_publikasi' => Carbon::today()->format('Y-m-d'),
        ])->assertRedirect();
        $this->actingAs($petugas)->delete('/kms/' . $artikel->id_artikel)->assertRedirect();

        // Hapus unitBaru -> harus menonaktifkan karena punya riwayat transaksi historis
        $this->actingAs($petugas)->delete('/inventaris/' . $unitBaru->id_perangkat)->assertRedirect(route('inventaris.index'));
        $this->assertEquals('nonaktif', $unitBaru->fresh()->status_ketersediaan);
    }

    public function test_role_kepala_lab_full_mis_and_reports_and_rbac(): void
    {
        $kepala = User::where('email', 'kepala@simlab.test')->firstOrFail();

        $this->actingAs($kepala)->get('/dashboard')->assertStatus(200);
        foreach (['hari_ini', '7_hari', '30_hari', 'bulan_ini', 'tahun_ini'] as $periode) {
            $this->actingAs($kepala)->get('/mis/dashboard?periode=' . $periode)->assertStatus(200);
        }

        $this->actingAs($kepala)->get('/mis/monitoring-inventaris')->assertStatus(200);
        $this->actingAs($kepala)->get('/mis/monitoring-transaksi')->assertStatus(200);
        $this->actingAs($kepala)->get('/mis/monitoring-pemeliharaan')->assertStatus(200);

        foreach (['inventaris', 'peminjaman', 'pengembalian', 'keterlambatan', 'kerusakan', 'pemeliharaan', 'utilitas'] as $jenis) {
            $this->actingAs($kepala)->get('/mis/laporan?jenis=' . $jenis)->assertStatus(200);
            $this->actingAs($kepala)->get('/mis/laporan/export-csv?jenis=' . $jenis)->assertStatus(200);
        }
        $this->actingAs($kepala)->get('/mis/laporan/export-pdf?jenis=inventaris')->assertStatus(200);

        // RBAC negatif: kepala_lab hanya read-only di TPS/Admin
        $this->actingAs($kepala)->get('/inventaris/tambah')->assertStatus(403);
        $this->actingAs($kepala)->get('/admin/pengguna')->assertStatus(403);
    }

    public function test_role_admin_full_user_and_master_management(): void
    {
        $admin = User::where('email', 'admin@simlab.test')->firstOrFail();

        $this->actingAs($admin)->get('/dashboard')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/pengguna')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/hak-akses')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/data-master/kategori')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/pengaturan')->assertStatus(200);

        // Tambah, edit, toggle status, reset password user
        $this->actingAs($admin)->post('/admin/pengguna', [
            'nama' => 'Pengguna Uji Admin',
            'email' => 'uji.admin@simlab.test',
            'nim_nip' => '24051139999',
            'prodi_unit' => 'Teknologi Informasi',
            'no_telepon' => '081200009999',
            'role' => 'mahasiswa',
            'password' => 'Password123!',
        ])->assertRedirect(route('admin.users.index'));

        $userBaru = User::where('email', 'uji.admin@simlab.test')->firstOrFail();
        $this->actingAs($admin)->put('/admin/pengguna/' . $userBaru->id_user, [
            'nama' => 'Pengguna Uji Admin Edit',
            'email' => 'uji.admin@simlab.test',
            'nim_nip' => '24051139999',
            'prodi_unit' => 'Teknik Elektro',
            'role' => 'mahasiswa',
            'status_akun' => 'aktif',
        ])->assertRedirect(route('admin.users.index'));

        $this->actingAs($admin)->post('/admin/pengguna/' . $userBaru->id_user . '/toggle-status')->assertRedirect();
        $this->assertEquals('nonaktif', $userBaru->fresh()->status_akun);

        $this->actingAs($admin)->post('/admin/pengguna/' . $userBaru->id_user . '/reset-password', [
            'password_baru' => 'BaruPassword123!',
        ])->assertRedirect();

        // Kategori CRUD
        $this->actingAs($admin)->post('/admin/data-master/kategori', [
            'kode_kategori' => 'UJI-KAT',
            'nama_kategori' => 'Kategori Uji Coba',
            'deskripsi' => 'Deskripsi kategori uji',
            'ikon' => 'cpu',
        ])->assertRedirect();

        $katBaru = KategoriPerangkat::where('kode_kategori', 'UJI-KAT')->firstOrFail();
        $this->actingAs($admin)->put('/admin/data-master/kategori/' . $katBaru->id_kategori, [
            'kode_kategori' => 'UJI-KAT',
            'nama_kategori' => 'Kategori Uji Coba Edit',
        ])->assertRedirect();

        $this->actingAs($admin)->delete('/admin/data-master/kategori/' . $katBaru->id_kategori)->assertRedirect();
        $this->assertNull(KategoriPerangkat::find($katBaru->id_kategori));

        // RBAC negatif: admin tidak boleh mengakses MIS Kepala Lab
        $this->actingAs($admin)->get('/mis/dashboard')->assertStatus(403);
    }

    public function test_cookie_session_csrf_flow_works_without_page_expired(): void
    {
        config(['session.driver' => 'cookie']);

        $loginPage = $this->get('/login');
        $loginPage->assertStatus(200);
        preg_match('/name="_token" value="([^"]+)"/', $loginPage->getContent(), $matches);
        $this->assertNotEmpty($matches[1] ?? null);

        $loginPost = $this->post('/login', [
            '_token' => $matches[1],
            'login' => 'petugas@simlab.test',
            'password' => 'Petugas123!',
        ]);
        $loginPost->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }
}
