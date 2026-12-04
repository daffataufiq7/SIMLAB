<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\KategoriPerangkat;
use App\Models\Perangkat;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Pengembalian;
use App\Models\Pemeliharaan;
use App\Models\Dokumen;
use App\Models\ArtikelKms;
use App\Services\OasDocumentService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Storage::disk('local')->makeDirectory('dokumen_oas');

        // =========================================================================
        // 1. SEED USERS (4 Demo Accounts + 15 Mahasiswa Fiktif + 3 Petugas)
        // =========================================================================
        $admin = User::create([
            'nama' => 'Drs. Wahyu Setiawan, M.Cs.',
            'username' => 'admin',
            'email' => 'admin@simlab.test',
            'nim_nip' => '198003122006041002',
            'prodi_unit' => 'UPT Teknologi Informasi & Laboratorium',
            'no_telepon' => '081227001001',
            'password' => Hash::make('Admin123!'),
            'role' => 'admin',
            'status_akun' => 'aktif',
        ]);

        $kepalaLab = User::create([
            'nama' => 'Dr. Eng. Hendra Pratama, M.Kom.',
            'username' => 'kepala_lab',
            'email' => 'kepala@simlab.test',
            'nim_nip' => '198204152008121003',
            'prodi_unit' => 'Kepala Laboratorium Komputer FT UNY',
            'no_telepon' => '081227001002',
            'password' => Hash::make('Kepala123!'),
            'role' => 'kepala_lab',
            'status_akun' => 'aktif',
        ]);

        $petugas1 = User::create([
            'nama' => 'Andi Pratama, S.Kom.',
            'username' => 'petugas',
            'email' => 'petugas@simlab.test',
            'nim_nip' => '199108202018031001',
            'prodi_unit' => 'Teknisi Laboratorium Komputer A & B',
            'no_telepon' => '081227001003',
            'password' => Hash::make('Petugas123!'),
            'role' => 'petugas',
            'status_akun' => 'aktif',
        ]);

        $petugas2 = User::create([
            'nama' => 'Rizki Maulana, S.T.',
            'username' => 'petugas_rizki',
            'email' => 'rizki.petugas@simlab.test',
            'nim_nip' => '199311102019031004',
            'prodi_unit' => 'Teknisi Laboratorium Jaringan & Server',
            'no_telepon' => '081227001004',
            'password' => Hash::make('Petugas123!'),
            'role' => 'petugas',
            'status_akun' => 'aktif',
        ]);

        $petugas3 = User::create([
            'nama' => 'Dewi Lestari, A.Md.Kom.',
            'username' => 'petugas_dewi',
            'email' => 'dewi.petugas@simlab.test',
            'nim_nip' => '199505142021032002',
            'prodi_unit' => 'Administrasi & Inventaris Laboratorium',
            'no_telepon' => '081227001005',
            'password' => Hash::make('Petugas123!'),
            'role' => 'petugas',
            'status_akun' => 'aktif',
        ]);

        $petugasUsers = [$petugas1, $petugas2, $petugas3];

        // Akun Demo Mahasiswa Utama
        $mhsDemo = User::create([
            'nama' => 'Budi Santoso',
            'username' => 'mahasiswa',
            'email' => 'mahasiswa@simlab.test',
            'nim_nip' => '24051130001',
            'prodi_unit' => 'Teknologi Informasi',
            'no_telepon' => '08132800001',
            'password' => Hash::make('Mahasiswa123!'),
            'role' => 'mahasiswa',
            'status_akun' => 'aktif',
        ]);

        $namaMahasiswaFiktif = [
            ['Siti Rahma Aulia', '24051130002', 'siti.rahma@simlab.test', 'aktif'],
            ['Rizal Maulana Putra', '24051130003', 'rizal.maulana@simlab.test', 'aktif'],
            ['Aisyah Putri Maharani', '24051130004', 'aisyah.putri@simlab.test', 'aktif'],
            ['Fajri Nugraha Saputra', '24051130005', 'fajri.nugraha@simlab.test', 'aktif'],
            ['Dinda Aulia Kusuma', '24051130006', 'dinda.aulia@simlab.test', 'aktif'],
            ['Rafi Hidayatullah', '24051130007', 'rafi.hidayat@simlab.test', 'aktif'],
            ['Nabila Azzahra', '24051130008', 'nabila.azzahra@simlab.test', 'aktif'],
            ['Bagas Adi Prasetyo', '24051130009', 'bagas.adi@simlab.test', 'aktif'],
            ['Citra Kirana Sari', '24051130010', 'citra.kirana@simlab.test', 'aktif'],
            ['Dimas Wahyu Kurniawan', '24051130011', 'dimas.wahyu@simlab.test', 'aktif'],
            ['Eka Oktaviani', '24051130012', 'eka.oktaviani@simlab.test', 'aktif'],
            ['Farhan Akbar Wijaya', '24051130013', 'farhan.akbar@simlab.test', 'aktif'],
            ['Gita Permata Putri', '24051130014', 'gita.permata@simlab.test', 'aktif'],
            ['Hafiz Abdurrahman', '24051130015', 'hafiz.abdur@simlab.test', 'aktif'],
            ['Indra Kusuma Wardana', '24051130016', 'indra.kusuma@simlab.test', 'nonaktif'],
        ];

        $mahasiswaUsers = [$mhsDemo];
        $sharedMahasiswaHash = Hash::make('Mahasiswa123!');
        foreach ($namaMahasiswaFiktif as $idx => $m) {
            $userMhs = User::create([
                'nama' => $m[0],
                'username' => 'mhs_' . ($idx + 2),
                'email' => $m[2],
                'nim_nip' => $m[1],
                'prodi_unit' => 'Teknologi Informasi',
                'no_telepon' => sprintf('08132800%03d', $idx + 2),
                'password' => $sharedMahasiswaHash,
                'role' => 'mahasiswa',
                'status_akun' => $m[3],
            ]);
            if ($m[3] === 'aktif') {
                $mahasiswaUsers[] = $userMhs;
            }
        }

        // =========================================================================
        // 2. SEED 8 KATEGORI PERANGKAT
        // =========================================================================
        $kategoriSpecs = [
            ['KAT-PC', 'Komputer', 'Unit PC Workstation Desktop untuk praktikum pemrograman, basis data, dan komputasi.', 'monitor', 25, 'INV-PC', 'PC Workstation Dell OptiPlex 7010', 'Dell OptiPlex 7010 i7-13700 / 16GB / 512GB NVMe', 'Lab. Pemrograman A (R.101)'],
            ['KAT-LTP', 'Laptop', 'Unit Laptop portabel untuk kegiatan praktikum jaringan, riset, dan pengujian lapangan.', 'laptop', 20, 'INV-LTP', 'Laptop ASUS ExpertBook B1502', 'ASUS ExpertBook Core i5-1235U / 16GB RAM / 512GB SSD', 'Lab. Rekayasa Perangkat Lunak (R.201)'],
            ['KAT-MON', 'Monitor', 'Layar monitor LED IPS resolusi tinggi untuk dual-display dan multimedia.', 'tv', 15, 'INV-MON', 'Monitor LG UltraFine 24 Inch IPS', 'LG 24MP400 Full HD 1080p HDMI/VGA 75Hz', 'Lab. Multimedia & UI/UX (R.202)'],
            ['KAT-KBD', 'Keyboard', 'Keyboard mekanikal dan membran USB untuk workstation laboratorium.', 'keyboard', 15, 'INV-KBD', 'Keyboard Mechanical Logitech K835', 'Logitech K835 TKL Aluminum USB Switch Tactile', 'Ruang Inventaris Utama'],
            ['KAT-MOU', 'Mouse', 'Mouse optik presisi wireless dan wired USB untuk operasional komputer.', 'mouse', 15, 'INV-MOU', 'Mouse Wireless Logitech M331 Silent', 'Logitech M331 Silent Plus 2.4GHz Optical 1000 DPI', 'Ruang Inventaris Utama'],
            ['KAT-PRJ', 'Proyektor', 'Unit LCD Proyektor untuk presentasi kelas, seminar PBL, dan sidang.', 'projector', 10, 'INV-PRJ', 'Proyektor Epson EB-X500 XGA', 'Epson EB-X500 3600 Lumens HDMI/VGA', 'Ruang Inventaris Utama'],
            ['KAT-NET', 'Perangkat Jaringan', 'Router, Switch Manageable, dan Access Point untuk praktikum jaringan komputer.', 'network', 10, 'INV-NET', 'Router MikroTik RB4011iGS+RM', 'MikroTik RB4011 10x Gigabit Port + SFP+ 10Gbps', 'Lab. Jaringan Komputer (R.102)'],
            ['KAT-SUP', 'Perangkat Pendukung', 'UPS, Webcam Conference, Printer, dan Kabel Converter HDMI/Type-C.', 'plug-zap', 10, 'INV-SUP', 'UPS APC Back-UPS Pro 1200VA', 'APC BR1200GI 1200VA / 720W AVR LCD', 'Lab. Sistem Cerdas (R.203)'],
        ];

        $allUnits = [];
        foreach ($kategoriSpecs as $spec) {
            $kat = KategoriPerangkat::create([
                'kode_kategori' => $spec[0],
                'nama_kategori' => $spec[1],
                'deskripsi' => $spec[2],
                'ikon' => $spec[3],
            ]);

            $unitCount = $spec[4];
            for ($i = 1; $i <= $unitCount; $i++) {
                $kodeInv = sprintf('%s-%03d', $spec[5], $i);
                $unit = Perangkat::create([
                    'id_kategori' => $kat->id_kategori,
                    'kode_inventaris' => $kodeInv,
                    'nama_perangkat' => $spec[6] . ' #' . sprintf('%02d', $i),
                    'merk_tipe' => $spec[6],
                    'spesifikasi' => $spec[7],
                    'lokasi' => $spec[8],
                    'tahun_pengadaan' => ($i % 2 === 0) ? 2025 : 2024,
                    'kondisi' => 'baik',
                    'status_ketersediaan' => 'tersedia',
                    'keterangan' => 'Unit fisik terdaftar dan terverifikasi pada inventaris SIMLAB FT UNY.',
                ]);
                $allUnits[] = $unit;
            }
        }
        // Total units created = 25 + 20 + 15 + 15 + 15 + 10 + 10 + 10 = 120 units!

        // =========================================================================
        // 3. DISTRIBUSI 120 UNIT:
        //    - 10 Unit: Dalam Perbaikan (memiliki data pemeliharaan aktif)
        //    - 25 Unit: Dipinjam (memiliki detail_peminjaman aktif & belum dikembalikan)
        //    - 85 Unit: Tersedia (sebagian pernah dipinjam di transaksi selesai/historis)
        // =========================================================================

        // A. Ambil 10 unit untuk berstatus Dalam Perbaikan (indeks 0..9 dari berbagai kategori)
        $repairIndices = [0, 1, 25, 26, 45, 60, 75, 90, 100, 110];
        $repairUnits = [];
        foreach ($repairIndices as $idx) {
            $repairUnits[] = $allUnits[$idx];
        }

        // B. Ambil 25 unit untuk berstatus Dipinjam aktif (indeks selain repairIndices)
        $borrowedUnits = [];
        $availableUnits = [];
        foreach ($allUnits as $idx => $u) {
            if (in_array($idx, $repairIndices, true)) {
                continue;
            }
            if (count($borrowedUnits) < 25) {
                $borrowedUnits[] = $u;
            } else {
                $availableUnits[] = $u;
            }
        }
        // Sekarang: count($repairUnits) = 10, count($borrowedUnits) = 25, count($availableUnits) = 85. Total = 120!

        $keperluanOptions = [
            'Praktikum Jaringan Komputer & Routing',
            'Praktikum Pemrograman Web Full-Stack',
            'Presentasi Proyek PBL Manajemen Sistem Informasi',
            'Pengujian Aplikasi Tugas Akhir Mahasiswa',
            'Kegiatan Workshop Keamanan Siber',
            'Praktikum Basis Data & Administrasi Server',
            'Ujian Praktik Pemrograman Berorientasi Objek',
        ];

        $peminjamanCounter = 1;
        $pengembalianCounter = 1;

        // =========================================================================
        // 4. SEED 52 TRANSAKSI PEMINJAMAN:
        //    - 24 Transaksi Selesai (seluruh perangkat sudah dikembalikan, menggunakan $availableUnits)
        //    - 18 Transaksi Aktif Dipinjam (menggunakan tepat 25 unit di $borrowedUnits; 5 di antaranya Terlambat)
        //    - 6 Transaksi Menunggu Verifikasi (menggunakan $availableUnits, perangkat tetap Tersedia)
        //    - 4 Transaksi Ditolak (menggunakan $availableUnits, perangkat tetap Tersedia)
        // =========================================================================

        // 4A. 24 Transaksi Selesai (Historis 5 - 40 hari lalu)
        for ($t = 0; $t < 24; $t++) {
            $mhs = $mahasiswaUsers[$t % count($mahasiswaUsers)];
            $ptg = $petugasUsers[$t % count($petugasUsers)];
            $daysAgo = 40 - $t;
            $tglPengajuan = Carbon::today()->subDays($daysAgo + 1);
            $tglPinjam = Carbon::today()->subDays($daysAgo);
            $tglRencana = $tglPinjam->copy()->addDays(2);
            // 5 transaksi selesai dikembalikan terlambat 1-3 hari
            $lateDays = ($t % 5 === 0) ? (($t % 3) + 1) : 0;
            $tglKembaliAktual = $tglRencana->copy()->addDays($lateDays);

            $kodePj = sprintf('PJ-%s-%04d', $tglPinjam->format('Ymd'), $peminjamanCounter++);
            $peminjaman = Peminjaman::create([
                'kode_peminjaman' => $kodePj,
                'id_user' => $mhs->id_user,
                'id_petugas' => $ptg->id_user,
                'tanggal_pengajuan' => $tglPengajuan,
                'tanggal_pinjam' => $tglPinjam,
                'tanggal_rencana_kembali' => $tglRencana,
                'keperluan' => $keperluanOptions[$t % count($keperluanOptions)],
                'catatan_peminjam' => 'Digunakan untuk kegiatan akademik terjadwal di laboratorium FT UNY.',
                'catatan_petugas' => 'Diverifikasi dan seluruh unit telah dikembalikan dalam kondisi baik.',
                'status_peminjaman' => 'selesai',
                'waktu_verifikasi' => $tglPinjam->copy()->setTime(8, 30),
            ]);

            $unit1 = $availableUnits[($t * 2) % count($availableUnits)];
            $unitsForThisLoan = [$unit1];
            if ($t % 3 === 0) {
                $unit2 = $availableUnits[(($t * 2) + 1) % count($availableUnits)];
                if ($unit2->id_perangkat !== $unit1->id_perangkat) {
                    $unitsForThisLoan[] = $unit2;
                }
            }

            foreach ($unitsForThisLoan as $uLoan) {
                $det = DetailPeminjaman::create([
                    'id_peminjaman' => $peminjaman->id_peminjaman,
                    'id_perangkat' => $uLoan->id_perangkat,
                    'kondisi_awal' => 'baik',
                    'status_item' => 'dikembalikan',
                ]);

                Pengembalian::create([
                    'kode_pengembalian' => sprintf('PG-%s-%04d', $tglKembaliAktual->format('Ymd'), $pengembalianCounter++),
                    'id_detail' => $det->id_detail,
                    'id_petugas' => $ptg->id_user,
                    'tanggal_kembali' => $tglKembaliAktual,
                    'kondisi_kembali' => 'baik',
                    'keterlambatan_hari' => $lateDays,
                    'catatan_pemeriksaan' => $lateDays > 0
                        ? "Perangkat berfungsi baik, dikembalikan terlambat {$lateDays} hari."
                        : 'Perangkat lengkap, berfungsi normal, dan dikembalikan tepat waktu.',
                ]);
            }
        }

        // 4B. 18 Transaksi Aktif Berstatus Dipinjam (mendistribusikan tepat 25 unit dari $borrowedUnits)
        // 7 transaksi pertama meminjam 2 unit (14 unit), 11 transaksi berikutnya meminjam 1 unit (11 unit) => Total = 25 unit fisik!
        $borrowedCursor = 0;
        for ($t = 0; $t < 18; $t++) {
            $mhs = ($t === 0 || $t === 5) ? $mhsDemo : $mahasiswaUsers[$t % count($mahasiswaUsers)];
            $ptg = $petugasUsers[$t % count($petugasUsers)];

            // 5 transaksi pertama kita buat sudah melewati batas kembali (Terlambat Aktif)
            if ($t < 5) {
                $tglPinjam = Carbon::today()->subDays(6 + $t);
                $tglRencana = Carbon::today()->subDays(2 + ($t % 3));
            } else {
                $tglPinjam = Carbon::today()->subDays($t % 3);
                $tglRencana = Carbon::today()->addDays(2 + ($t % 4));
            }

            $kodePj = sprintf('PJ-%s-%04d', $tglPinjam->format('Ymd'), $peminjamanCounter++);
            $peminjaman = Peminjaman::create([
                'kode_peminjaman' => $kodePj,
                'id_user' => $mhs->id_user,
                'id_petugas' => $ptg->id_user,
                'tanggal_pengajuan' => $tglPinjam->copy()->subDay(),
                'tanggal_pinjam' => $tglPinjam,
                'tanggal_rencana_kembali' => $tglRencana,
                'keperluan' => $keperluanOptions[$t % count($keperluanOptions)],
                'catatan_peminjam' => 'Peminjaman perangkat praktikum laboratorium komputer.',
                'catatan_petugas' => 'Pengajuan disetujui dan perangkat fisik telah diserahkan.',
                'status_peminjaman' => 'dipinjam',
                'waktu_verifikasi' => $tglPinjam->copy()->setTime(9, 15),
            ]);

            $numUnits = ($t < 7) ? 2 : 1;
            for ($uIdx = 0; $uIdx < $numUnits; $uIdx++) {
                $bUnit = $borrowedUnits[$borrowedCursor++];
                DetailPeminjaman::create([
                    'id_peminjaman' => $peminjaman->id_peminjaman,
                    'id_perangkat' => $bUnit->id_perangkat,
                    'kondisi_awal' => 'baik',
                    'status_item' => 'dipinjam',
                ]);

                // Update status perangkat fisik menjadi Dipinjam
                $bUnit->update([
                    'kondisi' => 'baik',
                    'status_ketersediaan' => 'dipinjam',
                ]);
            }
        }

        // 4C. 6 Transaksi Menunggu Verifikasi (Perangkat TIDAK berubah menjadi Dipinjam, tetap Tersedia)
        for ($t = 0; $t < 6; $t++) {
            $mhs = ($t === 0) ? $mhsDemo : $mahasiswaUsers[($t + 3) % count($mahasiswaUsers)];
            $tglPinjam = Carbon::today()->addDays(1);
            $tglRencana = Carbon::today()->addDays(3);

            $kodePj = sprintf('PJ-%s-%04d', Carbon::today()->format('Ymd'), $peminjamanCounter++);
            $peminjaman = Peminjaman::create([
                'kode_peminjaman' => $kodePj,
                'id_user' => $mhs->id_user,
                'id_petugas' => null,
                'tanggal_pengajuan' => Carbon::today(),
                'tanggal_pinjam' => $tglPinjam,
                'tanggal_rencana_kembali' => $tglRencana,
                'keperluan' => $keperluanOptions[($t + 2) % count($keperluanOptions)],
                'catatan_peminjam' => 'Mohon verifikasi untuk keperluan praktikum dan presentasi.',
                'catatan_petugas' => null,
                'status_peminjaman' => 'menunggu_verifikasi',
                'waktu_verifikasi' => null,
            ]);

            $availUnit = $availableUnits[50 + $t];
            DetailPeminjaman::create([
                'id_peminjaman' => $peminjaman->id_peminjaman,
                'id_perangkat' => $availUnit->id_perangkat,
                'kondisi_awal' => 'baik',
                'status_item' => 'menunggu',
            ]);
        }

        // 4D. 4 Transaksi Ditolak (Perangkat tetap Tersedia)
        for ($t = 0; $t < 4; $t++) {
            $mhs = $mahasiswaUsers[($t + 7) % count($mahasiswaUsers)];
            $ptg = $petugasUsers[$t % count($petugasUsers)];
            $tglAjuan = Carbon::today()->subDays(5 + $t);

            $kodePj = sprintf('PJ-%s-%04d', $tglAjuan->format('Ymd'), $peminjamanCounter++);
            $peminjaman = Peminjaman::create([
                'kode_peminjaman' => $kodePj,
                'id_user' => $mhs->id_user,
                'id_petugas' => $ptg->id_user,
                'tanggal_pengajuan' => $tglAjuan,
                'tanggal_pinjam' => $tglAjuan->copy()->addDay(),
                'tanggal_rencana_kembali' => $tglAjuan->copy()->addDays(3),
                'keperluan' => 'Peminjaman Mandiri di Luar Jam Praktikum',
                'catatan_peminjam' => 'Meminjam perangkat untuk dibawa pulang.',
                'catatan_petugas' => 'Ditolak: Sesuai SOP Laboratorium, perangkat workstation utama tidak diizinkan dibawa keluar gedung laboratorium.',
                'status_peminjaman' => 'ditolak',
                'waktu_verifikasi' => $tglAjuan->copy()->setTime(14, 0),
            ]);

            $availUnit = $availableUnits[65 + $t];
            DetailPeminjaman::create([
                'id_peminjaman' => $peminjaman->id_peminjaman,
                'id_perangkat' => $availUnit->id_perangkat,
                'kondisi_awal' => 'baik',
                'status_item' => 'ditolak',
            ]);
        }

        // =========================================================================
        // 5. SEED 14 CATATAN PEMELIHARAAN (10 Aktif untuk 10 Unit Dalam Perbaikan + 4 Selesai Historis)
        // =========================================================================
        $keluhanKerusakan = [
            ['rusak_ringan', 'Komputer mengalami Blue Screen of Death (BSOD) saat menjalankan kompilasi proyek.', 'Pengecekan modul RAM DDR4 dan pembersihan slot motherboard.', 'dalam_proses'],
            ['rusak_berat', 'Power Supply Unit (PSU) tidak mengeluarkan tegangan daya sama sekali.', 'Penggantian unit PSU 500W 80+ Bronze dan uji beban.', 'dalam_proses'],
            ['rusak_ringan', 'Baterai laptop cepat habis (drop) di bawah 20 menit penggunaan.', 'Kalibrasi baterai dan pemesanan suku cadang baterai pengganti.', 'menunggu_penanganan'],
            ['rusak_ringan', 'Engsel layar laptop agak longgar dan port HDMI kadang putus-nyambung.', 'Pengencangan engsel mekanis dan pembersihan pin port HDMI.', 'dalam_proses'],
            ['rusak_ringan', 'Layar monitor menampilkan garis vertikal tipis di sisi kanan.', 'Pemeriksaan kabel fleksibel panel IPS dan port konektor.', 'menunggu_penanganan'],
            ['rusak_ringan', 'Beberapa tombol switch keyboard mekanikal (W, A, Enter) tidak merespons.', 'Penggantian switch mekanikal dan pembersihan PCB.', 'dalam_proses'],
            ['rusak_ringan', 'Sensor optik mouse wireless tersendat dan receiver USB sulit terdeteksi.', 'Resinkronisasi dongle receiver 2.4GHz dan pembersihan lensa optik.', 'menunggu_penanganan'],
            ['rusak_berat', 'Lampu proyektor redup dan kipas pendingin mengeluarkan suara bising disertai indikator Temp menyala.', 'Pembersihan filter udara proyektor dan penggantian modul lampu.', 'dalam_proses'],
            ['rusak_ringan', 'Port Gigabit Ethernet #3 dan #4 pada Router MikroTik tidak melakukan negosiasi link.', 'Reset konfigurasi RouterOS dan pemeriksaan jalur port RJ45.', 'dalam_proses'],
            ['rusak_berat', 'Baterai internal UPS APC 1200VA tidak dapat menyimpan cadangan daya saat listrik padam.', 'Penggantian cartridge baterai SLA 12V 9Ah dan kalibrasi inverter.', 'menunggu_penanganan'],
        ];

        $mntCounter = 1;
        foreach ($repairUnits as $idx => $rUnit) {
            $info = $keluhanKerusakan[$idx];
            $ptg = $petugasUsers[$idx % count($petugasUsers)];
            $tglPeriksa = Carbon::today()->subDays(10 - $idx);

            $rUnit->update([
                'kondisi' => $info[0],
                'status_ketersediaan' => 'dalam_perbaikan',
            ]);

            Pemeliharaan::create([
                'kode_pemeliharaan' => sprintf('MNT-%s-%04d', $tglPeriksa->format('Ymd'), $mntCounter++),
                'id_perangkat' => $rUnit->id_perangkat,
                'id_petugas' => $ptg->id_user,
                'tanggal_pemeriksaan' => $tglPeriksa,
                'tanggal_selesai' => null,
                'deskripsi_kerusakan' => $info[1],
                'tindakan_perbaikan' => $info[2],
                'status_pemeliharaan' => $info[3],
                'hasil_akhir' => 'belum_ditentukan',
            ]);
        }

        // Tambah 4 riwayat pemeliharaan yang sudah selesai (perangkatnya sudah kembali Baik & Tersedia)
        for ($s = 0; $s < 4; $s++) {
            $sUnit = $availableUnits[$s + 10];
            $ptg = $petugasUsers[$s % count($petugasUsers)];
            $tglPeriksa = Carbon::today()->subDays(25 + $s);
            $tglSelesai = $tglPeriksa->copy()->addDays(2);

            Pemeliharaan::create([
                'kode_pemeliharaan' => sprintf('MNT-%s-%04d', $tglPeriksa->format('Ymd'), $mntCounter++),
                'id_perangkat' => $sUnit->id_perangkat,
                'id_petugas' => $ptg->id_user,
                'tanggal_pemeriksaan' => $tglPeriksa,
                'tanggal_selesai' => $tglSelesai,
                'deskripsi_kerusakan' => 'Pembersihan berkala thermal paste prosesor dan pembaruan sistem operasi.',
                'tindakan_perbaikan' => 'Penggantian thermal paste Arctic MX-4, pembersihan debu heatsink, dan lolos uji stres.',
                'status_pemeliharaan' => 'selesai',
                'hasil_akhir' => 'layak_pakai',
            ]);
        }

        // =========================================================================
        // 6. SEED 12 ARTIKEL KMS (Realistis, Bahasa Indonesia, 7 Kategori)
        // =========================================================================
        $artikelData = [
            [
                'judul' => 'SOP Penggunaan Laboratorium Komputer FT UNY',
                'kategori' => 'sop_penggunaan_laboratorium',
                'tag' => 'Semua Perangkat',
                'dibaca' => 356,
                'ringkasan' => 'Standar Operasional Prosedur tata tertib, jam layanan, hak dan kewajiban pengguna di lingkungan Laboratorium Komputer Program Studi Teknologi Informasi FT UNY.',
                'isi' => "1. TUJUAN DAN RUANG LINGKUP\nStandar Operasional Prosedur (SOP) ini mengatur tata cara penggunaan fasilitas Laboratorium Komputer Program Studi Teknologi Informasi, Fakultas Teknik, Universitas Negeri Yogyakarta agar kegiatan praktikum, penelitian, dan Project-Based Learning (PBL) berjalan tertib, aman, dan terintegrasi.\n\n2. TATA TERTIB PENGGUNA LABORATORIUM\na. Setiap mahasiswa dan pengguna wajib memiliki akun aktif pada sistem SIMLAB.\nb. Pengguna wajib menjaga kebersihan, ketertiban, serta dilarang membawa makanan atau minuman terbuka ke meja workstation.\nc. Pengguna dilarang mengubah konfigurasi jaringan, mencabut kabel patch cord, atau menginstal perangkat lunak tanpa izin Petugas Laboratorium.\n\n3. PROSEDUR PENGGUNAAN WORKSTATION\na. Periksa kondisi fisik perangkat sebelum digunakan.\nb. Apabila ditemukan kendala teknis, segera laporkan kepada Petugas Laboratorium untuk dicatat pada modul TPS Pemeliharaan.\nc. Setelah selesai menggunakan komputer, lakukan Shutdown dengan benar dan rapikan kembali kursi serta perangkat pendukung.",
            ],
            [
                'judul' => 'SOP Peminjaman Perangkat Laboratorium Melalui SIMLAB',
                'kategori' => 'sop_peminjaman',
                'tag' => 'Komputer, Laptop, Proyektor',
                'dibaca' => 412,
                'ringkasan' => 'Prosedur resmi pengajuan peminjaman unit fisik perangkat laboratorium mulai dari pemilihan katalog, verifikasi petugas, hingga penerbitan Bukti Peminjaman OAS.',
                'isi' => "1. KETENTUAN UMUM PEMINJAMAN\nSetiap perangkat di laboratorium terdaftar sebagai satu unit fisik dengan Kode Inventaris unik. Mahasiswa hanya dapat mengajukan peminjaman pada perangkat yang berstatus TERSEDIA dan berkondisi BAIK.\n\n2. TAHAPAN PENGAJUAN PEMINJAMAN\na. Masuk ke akun SIMLAB menggunakan email atau NIM mahasiswa.\nb. Buka menu Katalog Perangkat atau Ajukan Peminjaman.\nc. Pilih satu atau beberapa unit fisik perangkat yang dibutuhkan.\nd. Isi tanggal peminjaman, tanggal rencana pengembalian, serta keperluan akademik.\ne. Setelah disimpan, status transaksi akan menjadi MENUNGGU VERIFIKASI (status perangkat belum berubah menjadi Dipinjam).\n\n3. VERIFIKASI DAN PENYERAHAN PERANGKAT\na. Petugas Laboratorium memeriksa ketersediaan aktual perangkat.\nb. Apabila disetujui, status perangkat berubah menjadi DIPINJAM dan sistem OAS otomatis menerbitkan PDF Bukti Peminjaman.\nc. Mahasiswa mengambil fisik perangkat di meja layanan laboratorium dengan menunjukkan Bukti Peminjaman.",
            ],
            [
                'judul' => 'SOP Pengembalian dan Pemeriksaan Kondisi Perangkat',
                'kategori' => 'sop_pengembalian',
                'tag' => 'Semua Perangkat',
                'dibaca' => 298,
                'ringkasan' => 'Prosedur pengembalian perangkat fisik, pemeriksaan kelengkapan dan kondisi oleh petugas, serta penanganan apabila ditemukan kerusakan saat pengembalian.',
                'isi' => "1. BATAS WAKTU PENGEMBALIAN\nPeminjam wajib mengembalikan perangkat sesuai Tanggal Rencana Pengembalian yang tertera pada Bukti Peminjaman. Sistem secara otomatis menghitung keterlambatan hari untuk keperluan evaluasi kepatuhan pada dashboard MIS.\n\n2. PROSEDUR PEMERIKSAAN OLEH PETUGAS\na. Mahasiswa menyerahkan fisik perangkat kepada Petugas Laboratorium.\nb. Petugas membuka menu Pengembalian pada SIMLAB dan memilih unit yang dikembalikan.\nc. Petugas memeriksa fungsi fisik perangkat:\n   - Jika kondisi BAIK: Status perangkat otomatis kembali menjadi TERSEDIA.\n   - Jika kondisi RUSAK RINGAN atau RUSAK BERAT: Status perangkat otomatis berubah menjadi DALAM PERBAIKAN dan sistem membuat tiket pemeliharaan.\nd. Sistem OAS secara otomatis memperbarui dokumen Berita Acara & Bukti Pengembalian PDF.",
            ],
            [
                'judul' => 'Panduan Penggunaan LCD Proyektor Epson EB-X500',
                'kategori' => 'panduan_penggunaan_perangkat',
                'tag' => 'Proyektor',
                'dibaca' => 284,
                'ringkasan' => 'Langkah-langkah instalasi, penyambungan kabel HDMI, pengaturan keystone, dan prosedur mematikan LCD Proyektor agar lampu proyektor awet.',
                'isi' => "1. PERSIAPAN PENYAMBUNGAN\na. Pastikan unit Proyektor Epson EB-X500 diletakkan pada permukaan datar.\nb. Hubungkan kabel daya ke stopkontak yang stabil dan sambungkan kabel HDMI ke laptop.\n\n2. MENYALAKAN DAN MENGATUR TAMPILAN\na. Buka penutup lensa (A/V Mute Slide), lalu tekan tombol Power hingga lampu indikator berwarna biru.\nb. Tekan tombol Source Search apabila gambar dari laptop belum tampil, atau tekan Win + P pada laptop dan pilih Duplicate/Extend.\nc. Atur cincin fokus pada lensa dan gunakan tombol Keystone untuk meluruskan proporsi layar.\n\n3. PROSEDUR MEMATIKAN YANG BENAR\na. Tekan tombol Power dua kali untuk mengonfirmasi Shutdown.\nb. JANGAN langsung mencabut kabel listrik saat kipas pendingin masih berputar! Tunggu sekitar 30-60 detik hingga kipas berhenti dan lampu indikator tidak berkedip sebelum mencabut kabel daya.",
            ],
            [
                'judul' => 'Panduan Penggunaan Komputer Workstation & Dual Monitor',
                'kategori' => 'panduan_penggunaan_perangkat',
                'tag' => 'Komputer, Monitor',
                'dibaca' => 245,
                'ringkasan' => 'Panduan menyalakan PC Workstation Dell OptiPlex, konfigurasi layar kedua LG UltraFine melalui HDMI/DisplayPort, serta manajemen akun praktikum.',
                'isi' => "1. MENYALAKAN WORKSTATION\na. Pastikan UPS APC dalam posisi menyala (On).\nb. Nyalakan tombol power monitor LG UltraFine, kemudian tekan tombol power pada casing PC Dell OptiPlex.\n\n2. KONFIGURASI DUAL MONITOR (HDMI)\na. Pastikan kabel HDMI terhubung dari port kartu grafis PC ke port HDMI In pada monitor kedua.\nb. Klik kanan pada Desktop -> Display Settings -> pilih Extend these displays untuk memperluas ruang kerja pemrograman dan pengujian UI.",
            ],
            [
                'judul' => 'Cara Mengatasi Komputer Workstation Tidak Menyala (Troubleshooting)',
                'kategori' => 'troubleshooting',
                'tag' => 'Komputer',
                'dibaca' => 318,
                'ringkasan' => 'Langkah sistematis mendiagnosis komputer laboratorium yang gagal booting, mati total, atau mengalami beep code pada RAM dan Power Supply.',
                'isi' => "1. IDENTIFIKASI GEJALA AWAL\nApabila komputer tidak menyala saat tombol Power ditekan, periksa apakah lampu indikator pada motherboard atau kipas PSU berputar.\n\n2. LANGKAH PENANGANAN TEKNIS\na. Pemeriksaan Jalur Daya: Pastikan kabel power C13 terpasang rapat ke PSU dan output Battery Backup pada UPS APC menyala.\nb. Gejala Kipas Berputar Namun Layar Gelap (No Display): Matikan daya, buka panel samping casing, lepaskan modul RAM DDR4, bersihkan pin kuning menggunakan penghapus karet lembut, lalu pasang kembali hingga terdengar bunyi klik.\nc. Uji Power Supply Unit (PSU): Jika sama sekali tidak ada respon daya, gunakan PSU Tester pada konektor ATX 24-pin. Jika tegangan +12V atau +5V gagal, ubah status perangkat menjadi Dalam Perbaikan untuk penggantian PSU.",
            ],
            [
                'judul' => 'Cara Mengatasi Keyboard dan Mouse Tidak Terdeteksi',
                'kategori' => 'troubleshooting',
                'tag' => 'Keyboard, Mouse',
                'dibaca' => 195,
                'ringkasan' => 'Solusi penanganan periferal Keyboard USB dan Mouse Wireless yang tidak merespons pada komputer laboratorium.',
                'isi' => "1. PENGECEKAN PORT USB\na. Pindahkan konektor USB keyboard atau receiver mouse wireless dari port USB panel depan ke port USB motherboard di panel belakang PC.\nb. Periksa apakah lampu indikator NumLock/CapsLock pada keyboard menyala.\n\n2. KHUSUS MOUSE WIRELESS LOGITECH\na. Periksa sakelar On/Off di bagian bawah mouse dan ganti baterai AA 1.5V jika indikator LED melemah.\nb. Pastikan receiver USB menggunakan pasangan unit yang sesuai dengan label kode inventaris pada bodi mouse.",
            ],
            [
                'judul' => 'Troubleshooting Jaringan Laboratorium & Router MikroTik Tidak Terhubung',
                'kategori' => 'troubleshooting',
                'tag' => 'Perangkat Jaringan',
                'dibaca' => 217,
                'ringkasan' => 'Panduan pemeriksaan koneksi LAN Gigabit, perolehan IP DHCP, dan diagnosis port Router MikroTik RB4011 pada praktikum jaringan.',
                'isi' => "1. PEMERIKSAAN FISIK LAYER 1\na. Pastikan lampu LED link/activity pada port RJ45 komputer dan switch/router menyala hijau atau berkedip oranye.\nb. Uji kabel UTP Cat6 menggunakan LAN Cable Tester untuk memastikan ke-8 pin terhubung lurus (Straight-Through).\n\n2. PEMERIKSAAN KONFIGURASI IP & WINBOX\na. Buka terminal dan jalankan ipconfig /all untuk memeriksa apakah kartu jaringan memperoleh IP DHCP.\nb. Gunakan aplikasi Winbox melalui tab Neighbors (MAC Address Connection) apabila akses menggunakan IP Address gagal setelah perubahan konfigurasi firewall.",
            ],
            [
                'judul' => 'Panduan Pemeliharaan Berkala Komputer dan Laptop Laboratorium',
                'kategori' => 'panduan_pemeliharaan',
                'tag' => 'Komputer, Laptop',
                'dibaca' => 182,
                'ringkasan' => 'Standar pemeliharaan preventif perangkat keras dan perangkat lunak laboratorium komputer setiap akhir bulan dan pergantian semester.',
                'isi' => "1. PEMELIHARAAN PERANGKAT KERAS (HARDWARE)\na. Pembersihan debu pada filter udara casing, kipas prosesor, dan kisi-kisi ventilasi laptop menggunakan blower bertekanan terukur.\nb. Pemeriksaan suhu prosesor menggunakan perangkat lunak monitoring; lakukan penggantian thermal paste apabila suhu idle melebihi 55 derajat Celcius.\n\n2. PEMELIHARAAN PERANGKAT LUNAK (SOFTWARE)\na. Pembaruan patch keamanan sistem operasi, pembersihan file sementara (temp), serta verifikasi lisensi kompilator dan IDE praktikum.\nb. Catat seluruh kegiatan pemeliharaan pada modul TPS Pemeliharaan dan terbitkan dokumentasi PDF pada modul OAS.",
            ],
            [
                'judul' => 'Panduan Pemeliharaan Baterai UPS APC 1200VA',
                'kategori' => 'panduan_pemeliharaan',
                'tag' => 'Perangkat Pendukung',
                'dibaca' => 154,
                'ringkasan' => 'Prosedur pengujian daya tahan baterai UPS, pembacaan indikator beban LCD, dan langkah penggantian baterai SLA.',
                'isi' => "1. PENGUJIAN SELF-TEST BULANAN\na. Tekan dan tahan tombol Power/Test pada panel depan UPS APC selama beberapa detik untuk menjalankan Self-Test baterai.\nb. Perhatikan indikator kapasitas baterai dan beban (Load) pada layar LCD; pastikan beban tidak melampaui 80% kapasitas (720 Watt).\n\n2. INDIKATOR PENGGANTIAN BATERAI\nApabila ikon Replace Battery menyala disertai bunyi alarm berkala, segera catat unit UPS ke dalam status Dalam Perbaikan untuk penggantian cartridge baterai.",
            ],
            [
                'judul' => 'Keselamatan Kerja & Penanganan Kelistrikan di Laboratorium Komputer (K3)',
                'kategori' => 'keselamatan_laboratorium',
                'tag' => 'Semua Perangkat',
                'dibaca' => 230,
                'ringkasan' => 'Pedoman Keselamatan dan Kesehatan Kerja (K3) terkait penggunaan instalasi listrik, pencegahan korsleting, dan prosedur darurat di laboratorium.',
                'isi' => "1. KESELAMATAN KELISTRIKAN\na. Dilarang menumpuk steker listrik berlebihan (daisy-chain) pada satu soket ekstensi.\nb. Pastikan tangan dalam keadaan kering saat menghubungkan atau mencabut konektor daya perangkat.\n\n2. TINDAKAN DARURAT\na. Apabila tercium bau kabel terbakar atau muncul percikan api pada perangkat, segera matikan MCB sub-panel meja praktikum terkait.\nb. Gunakan Alat Pemadam Api Ringan (APAR) jenis CO2 atau Clean Agent yang tersedia di dekat pintu keluar laboratorium.",
            ],
            [
                'judul' => 'Prosedur Pencegahan Electrostatic Discharge (ESD) Saat Bongkar Pasang PC',
                'kategori' => 'keselamatan_laboratorium',
                'tag' => 'Komputer, Perangkat Jaringan',
                'dibaca' => 142,
                'ringkasan' => 'Panduan keamanan bagi teknisi dan mahasiswa saat menangani komponen sensitif seperti RAM, Motherboard, dan Prosesor.',
                'isi' => "1. BAHAYA LISTRIK STATIS (ESD)\nPelepasan muatan listrik statis dari tubuh manusia dapat merusak sirkuit mikro pada IC motherboard, keping RAM, maupun SSD NVMe.\n\n2. LANGKAH PENCEGAHAN\na. Gunakan gelang antistatis (ESD Wrist Strap) yang dihubungkan ke rangka logam casing yang ter-grounding.\nb. Pegang keping RAM atau kartu ekspansi pada bagian tepi PCB, jangan menyentuh pin konektor emas secara langsung.",
            ],
        ];

        foreach ($artikelData as $idx => $art) {
            $penulis = ($idx % 3 === 0) ? $admin : $petugasUsers[$idx % count($petugasUsers)];
            $tglPub = Carbon::today()->subDays(30 - ($idx * 2));
            ArtikelKms::create([
                'kode_artikel' => sprintf('KMS-2026-%03d', $idx + 1),
                'id_penulis' => $penulis->id_user,
                'judul_artikel' => $art['judul'],
                'slug' => Str::slug($art['judul']) . '-' . ($idx + 1),
                'kategori_artikel' => $art['kategori'],
                'ringkasan' => $art['ringkasan'],
                'isi_artikel' => $art['isi'],
                'tag_perangkat' => $art['tag'],
                'status_publikasi' => 'dipublikasikan',
                'jumlah_dibaca' => $art['dibaca'],
                'tanggal_publikasi' => $tglPub,
            ]);
        }

        // =========================================================================
        // 7. SEED 16 DOKUMEN ADMINISTRASI OAS (File Fisik Nyata + Dokumen Otomatis TPS)
        // =========================================================================

        $isServerless = (bool) (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']) || getenv('VERCEL'));

        // 7A. Generate 6 dokumen otomatis Bukti Peminjaman dari transaksi aktif
        $samplePinjamAktif = Peminjaman::where('status_peminjaman', 'dipinjam')->take(6)->get();
        foreach ($samplePinjamAktif as $pj) {
            OasDocumentService::generateBuktiPeminjaman($pj, $pj->id_petugas ?? $petugas1->id_user, !$isServerless);
        }

        // 7B. Generate 4 dokumen otomatis Bukti Pengembalian dari transaksi selesai
        $samplePinjamSelesai = Peminjaman::where('status_peminjaman', 'selesai')->take(4)->get();
        foreach ($samplePinjamSelesai as $pj) {
            OasDocumentService::generateBuktiPengembalian($pj, $pj->id_petugas ?? $petugas1->id_user, !$isServerless);
        }

        // 7C. Generate 3 dokumen otomatis Kerusakan & Pemeliharaan
        $samplePemeliharaan = Pemeliharaan::take(3)->get();
        foreach ($samplePemeliharaan as $idx => $mnt) {
            $katDok = ($idx === 0) ? 'dokumen_kerusakan' : 'dokumen_pemeliharaan';
            OasDocumentService::generateDokumenPemeliharaan($mnt, $mnt->id_petugas, $katDok, !$isServerless);
        }

        // 7D. Buat 5 dokumen administrasi & SOP umum dengan file PDF fisik nyata (di-render on-demand pada serverless)
        $manualDocs = [
            ['DOC-SOP-001', 'dokumen_sop', 'SOP Penggunaan & Tata Tertib Laboratorium Komputer FT UNY', 'SOP_Penggunaan_Laboratorium_UNY_2026.pdf', 'Dokumen resmi Standar Operasional Prosedur penggunaan fasilitas laboratorium komputer Program Studi Teknologi Informasi.'],
            ['DOC-SOP-002', 'dokumen_sop', 'SOP Peminjaman dan Pengembalian Perangkat Laboratorium', 'SOP_Peminjaman_Pengembalian_SIMLAB.pdf', 'Panduan resmi alur pengajuan, verifikasi petugas, serta pemeriksaan pengembalian perangkat laboratorium.'],
            ['DOC-INV-001', 'dokumen_inventaris', 'Rekapitulasi Master Inventaris 120 Unit Perangkat Laboratorium 2026', 'Rekap_Inventaris_SIMLAB_2026.pdf', 'Berita acara pencatatan 120 unit fisik perangkat laboratorium komputer dalam 8 kategori.'],
            ['DOC-ADM-001', 'dokumen_administrasi_lainnya', 'Jadwal Penggunaan Laboratorium Komputer Semester Gasal 2026/2027', 'Jadwal_Penggunaan_Laboratorium_2026.pdf', 'Dokumen jadwal penggunaan ruang laboratorium komputer untuk praktikum reguler dan PBL.'],
            ['DOC-ADM-002', 'dokumen_administrasi_lainnya', 'Surat Ketetapan Pengelolaan Laboratorium Teknologi Informasi', 'SK_Pengelolaan_Laboratorium_TI.pdf', 'Surat ketetapan struktur organisasi Kepala Laboratorium, Petugas Teknis, dan Admin Sistem.'],
        ];

        foreach ($manualDocs as $idx => $md) {
            $relativePath = 'dokumen_oas/' . $md[3];
            $fileSize = 20480;

            if (!$isServerless) {
                $htmlContent = "
                    <html><head><style>body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#1E293B;line-height:1.6;}</style></head>
                    <body>
                        <h2 style='color:#142B49;border-bottom:2px solid #142B49;padding-bottom:8px;'>SIMLAB – LABORATORIUM KOMPUTER FT UNY</h2>
                        <h3>{$md[2]}</h3>
                        <p><strong>Kode Dokumen:</strong> {$md[0]}</p>
                        <p><strong>Tanggal Dokumen:</strong> " . Carbon::today()->subDays(15 - $idx)->format('d/m/Y') . "</p>
                        <hr>
                        <p>{$md[4]}</p>
                        <p>Dokumen ini disimpan dan dikelola melalui modul Office Automation System (OAS) pada aplikasi SIMLAB Program Studi Teknologi Informasi, Fakultas Teknik, Universitas Negeri Yogyakarta.</p>
                    </body></html>
                ";
                $pdfOutput = Pdf::loadHTML($htmlContent)->output();
                Storage::disk('local')->put($relativePath, $pdfOutput);
                $fileSize = strlen($pdfOutput);
            }

            Dokumen::create([
                'kode_dokumen' => $md[0],
                'id_user' => $petugas3->id_user,
                'id_peminjaman' => null,
                'id_pemeliharaan' => null,
                'judul_dokumen' => $md[2],
                'kategori_dokumen' => $md[1],
                'nama_file' => $md[3],
                'path_file' => $relativePath,
                'tipe_file' => 'PDF',
                'ukuran_file' => $fileSize,
                'deskripsi' => $md[4],
                'is_otomatis' => false,
                'tanggal_dokumen' => Carbon::today()->subDays(15 - $idx),
            ]);
        }
    }
}
