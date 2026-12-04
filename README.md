# SIMLAB – Sistem Informasi Manajemen Laboratorium Komputer

**SIMLAB** adalah aplikasi web *full-stack* terintegrasi yang dikembangkan untuk proyek **Project-Based Learning (PBL)** mata kuliah **Manajemen Sistem Informasi**, Program Studi **Teknologi Informasi**, Fakultas Teknik, **Universitas Negeri Yogyakarta** (Tahun 2026).

Aplikasi ini mengintegrasikan empat komponen utama Sistem Informasi dalam satu basis data MySQL yang persisten dan saling terhubung secara *real-time*:
1. **Transaction Processing System (TPS)** — Pengelolaan inventaris unit fisik perangkat, pengajuan peminjaman multi-unit, verifikasi petugas dengan *database transaction & row-level locking*, pemeriksaan pengembalian per unit, serta pencatatan kerusakan dan pemeliharaan.
2. **Office Automation System (OAS)** — Pembuatan dokumen PDF otomatis dari data transaksi aktual TPS (*Bukti Peminjaman*, *Bukti Pengembalian*, *Berita Acara Kerusakan*, dan *Dokumentasi Pemeliharaan*), arsip dokumen SOP/Jadwal laboratorium, serta pusat pemberitahuan sistem berdasarkan role dan kepemilikan transaksi.
3. **Knowledge Management System (KMS)** — Basis pengetahuan operasional dan teknis laboratorium komputer dalam 7 kategori (SOP Penggunaan Lab, SOP Peminjaman, SOP Pengembalian, Panduan Penggunaan Perangkat, Troubleshooting, Panduan Pemeliharaan, dan Keselamatan Laboratorium / K3) yang terintegrasi langsung dengan modul Pemeliharaan TPS.
4. **Management Information System (MIS)** — Dashboard eksekutif Kepala Laboratorium dengan 8 KPI Cards, 8 Visualisasi Grafik Chart.js aktual dari database, Filter Periode, Tabel Monitoring, **Informasi Pendukung Keputusan (Decision Support Information)** berbasis aturan data aktual, serta **7 Jenis Laporan Manajerial** dengan fitur Cetak, Export PDF, dan Export CSV.

---

## 1. Technology Stack
- **Framework**: Laravel 12 (PHP 8.2+)
- **Architecture**: MVC + Service Layer (`OasDocumentService`, `NotifikasiService`) + Role Middleware (`RoleMiddleware`)
- **Frontend**: Laravel Blade, Tailwind CSS, Alpine.js
- **Visualisasi Grafik**: Chart.js 4.4
- **Ikon & Tipografi**: Lucide Icons & Plus Jakarta Sans
- **Database**: MySQL (`simlab`) — 9 Tabel Utama sesuai BAB V Laporan
- **PDF Generator**: `barryvdh/laravel-dompdf` (DomPDF 3.1)
- **File Storage**: Laravel Local Private Storage (`storage/app/private/dokumen_oas/`)

---

## 2. Panduan Instalasi & Menjalankan Aplikasi Secara Lokal

### Prasyarat
- PHP >= 8.2 (misal melalui XAMPP / Laragon)
- Composer 2.x
- MySQL / MariaDB Server

### Langkah-langkah Instalasi
1. **Masuk ke direktori proyek:**
   ```powershell
   cd "f:\TI -K SMT 5\Manajemen Sistem Informasi\SIMLAB"
   ```
2. **Salin file konfigurasi `.env` (jika belum ada) dan buat Application Key:**
   ```powershell
   copy .env.example .env
   php artisan key:generate
   ```
3. **Pastikan layanan MySQL berjalan dan buat database `simlab`:**
   ```powershell
   C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS simlab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```
4. **Jalankan Migration dan Database Seeder (beserta pembuatan PDF OAS nyata):**
   ```powershell
   php artisan migrate:fresh --seed
   ```
5. **Jalankan Server Pengembangan Lokal:**
   ```powershell
   php artisan serve --port=8000
   ```
6. **Akses Aplikasi di Browser:**
   Buka [http://localhost:8000](http://localhost:8000)

---

## 3. Daftar Akun Demo (Lingkungan Pengembangan)

Seluruh password disimpan menggunakan hashing `Bcrypt`. Pada halaman login (`/login`), tersedia tombol *quick-fill* untuk keempat role berikut:

| No | Role Pengguna | Email Login | NIM / NIP | Password | Fokus & Hak Akses Utama |
|---|---|---|---|---|---|
| 1 | **Mahasiswa / Pengguna Lab** | `mahasiswa@simlab.test` | `24051130001` | `Mahasiswa123!` | Dashboard Pengguna, Katalog Perangkat, Ajukan Peminjaman, Transaksi Saya, Pengembalian, Riwayat, Baca KMS & Bukti OAS milik sendiri |
| 2 | **Petugas Laboratorium** | `petugas@simlab.test` | `199108202018031001` | `Petugas123!` | Dashboard Operasional, Kelola Inventaris Unit Fisik, Verifikasi Peminjaman, Catat Pengembalian & Pemeriksaan Kondisi, Pemeliharaan, Kelola OAS & KMS |
| 3 | **Kepala Laboratorium** | `kepala@simlab.test` | `198204152008121003` | `Kepala123!` | Dashboard MIS (8 KPI, 8 Grafik Chart.js, DSS), Monitoring Inventaris/Transaksi/Kerusakan, Filter & Ekspor 7 Laporan Manajerial (PDF & CSV) |
| 4 | **Admin Sistem** | `admin@simlab.test` | `198003122006041002` | `Admin123!` | Dashboard Admin, Manajemen Akun Pengguna, Aktivasi/Nonaktif Akun, Reset Password Aman, Matriks RBAC, Data Master Kategori, Pengaturan Sistem |

*(Tersedia pula 15 akun mahasiswa fiktif tambahan dan 2 akun petugas tambahan di dalam seeder).*

---

## 4. Rancangan 9 Tabel Utama Database (BAB V)

Skema database (`database/migrations/2026_01_01_000001_create_simlab_tables.php`) mengimplementasikan secara ketat 9 tabel utama BAB V:
1. `users` (`id_user` PK) — Menyimpan akun pengguna, NIM/NIP, prodi/unit, password hash, `role` (`mahasiswa`, `petugas`, `kepala_lab`, `admin`), dan `status_akun`.
2. `kategori_perangkat` (`id_kategori` PK) — Menyimpan 8 kategori perangkat laboratorium.
3. `perangkat` (`id_perangkat` PK, `id_kategori` FK, `kode_inventaris` UNIQUE) — **1 record mewakili 1 unit fisik unik** (120 unit fisik: 85 Tersedia, 25 Dipinjam, 10 Dalam Perbaikan).
4. `peminjaman` (`id_peminjaman` PK, `id_user` FK peminjam, `id_petugas` FK nullable verifikator) — Menyimpan header transaksi peminjaman (`menunggu_verifikasi`, `dipinjam`, `ditolak`, `selesai`).
5. `detail_peminjaman` (`id_detail` PK, `id_peminjaman` FK, `id_perangkat` FK, UNIQUE `[id_peminjaman, id_perangkat]`) — Menyimpan daftar unit perangkat fisik dalam setiap transaksi tanpa duplikasi unit.
6. `pengembalian` (`id_pengembalian` PK, `id_detail` FK UNIQUE, `id_petugas` FK) — Relasi *one-to-zero-or-one* (`1 : 0..1`) dengan `detail_peminjaman`, mencatat tanggal kembali aktual, kondisi kembali, keterlambatan hari, dan catatan pemeriksaan.
7. `pemeliharaan` (`id_pemeliharaan` PK, `id_perangkat` FK, `id_petugas` FK) — Menyimpan pencatatan kerusakan, pemeriksaan, tindakan perbaikan, status penanganan (`menunggu_penanganan`, `dalam_proses`, `selesai`), dan hasil pemeriksaan akhir.
8. `dokumen` (`id_dokumen` PK, `id_user` FK, `id_peminjaman` FK nullable, `id_pemeliharaan` FK nullable) — Menyimpan metadata dan path file fisik dokumen administrasi OAS serta dokumen PDF otomatis dari TPS.
9. `artikel_kms` (`id_artikel` PK, `id_penulis` FK) — Menyimpan artikel SOP, panduan penggunaan perangkat, pemeliharaan, keselamatan laboratorium, dan troubleshooting pada modul KMS.

Detail lengkap struktur tabel dan dokumentasi integrasi modul dapat dilihat pada:
- [documentation/DOKUMENTASI_DATABASE_DAN_INTEGRASI.md](documentation/DOKUMENTASI_DATABASE_DAN_INTEGRASI.md)

---

## 5. Pengujian Otomatis 6 Skenario Simulasi BAB VI

Untuk menjalankan pengujian otomatis ke-6 skenario simulasi BAB VI (`tests/Feature/SimlabBabViTest.php`):
```powershell
php artisan test --filter=SimlabBabViTest
```

---

## 6. Dokumentasi & Desain Prototipe

- **Desain Prototipe UI/UX (Figma)**: [Figma UI/UX SIMLAB - Kelompok 5](https://www.figma.com/design/4Ep00WfQuafPyGFx7UG5DB/MICEL?node-id=2041-2&t=PAtbNy1qFWHMRVUm-1)
- **Laporan Lengkap PBL SIMLAB (PDF)**: [documentation/Laporan_PBL_SIMLAB_Kelompok_5.pdf](documentation/Laporan_PBL_SIMLAB_Kelompok_5.pdf)
- **Laporan Lengkap PBL SIMLAB (DOCX)**: [documentation/Laporan_PBL_SIMLAB_Kelompok_5.docx](documentation/Laporan_PBL_SIMLAB_Kelompok_5.docx)
- **Dokumentasi Skema Database & Integrasi Sistem**: [documentation/DOKUMENTASI_DATABASE_DAN_INTEGRASI.md](documentation/DOKUMENTASI_DATABASE_DAN_INTEGRASI.md)

---

## 7. Panduan Deploy ke Vercel

Repositori ini telah dilengkapi konfigurasi Vercel Serverless PHP (`vercel.json`, `api/index.php`, dan `.vercelignore`) sehingga dapat langsung di-*deploy* dari GitHub ke Vercel.

### Opsi A — Deploy Instan (Mode Demo Otomatis)
1. Buka [Vercel Dashboard](https://vercel.com) → **Add New Project** → pilih repositori GitHub **`daffataufiq7/SIMLAB`**.
2. Biarkan *Framework Preset* sebagai **Other** (`vercel.json` akan otomatis terdeteksi menggunakan runtime `vercel-php@0.7.4`).
3. Klik **Deploy**.
   > Saat variabel database eksternal (`DB_HOST` / `DB_URL`) belum diisi, aplikasi otomatis menginisialisasi database SQLite sementara pada `/tmp/database.sqlite` lengkap dengan migrasi dan data seeder sehingga seluruh modul (TPS, OAS, KMS, MIS) langsung dapat diuji secara *online*. *(Catatan: penyimpanan `/tmp` bersifat sementara dan akan reset saat cold start).*

### Opsi B — Deploy Produksi dengan Database Cloud Persisten (Disarankan)
Untuk menyimpan data secara permanen di Vercel, hubungkan ke database cloud gratis seperti **TiDB Cloud Serverless / Aiven (MySQL)** atau **Neon / Supabase (PostgreSQL)**, lalu tambahkan **Environment Variables** berikut pada pengaturan proyek Vercel:
- `APP_KEY` *(opsional, ganti dengan key baru dari `php artisan key:generate --show`)*
- `DB_CONNECTION` = `mysql` (atau `pgsql`)
- `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` (atau `DB_URL`)
- `DB_AUTO_MIGRATE` = `true` *(untuk menjalankan migrasi & seeder otomatis pertama kali jika tabel belum dibuat)*
- Jika database cloud mewajibkan SSL MySQL, tambahkan `MYSQL_ATTR_SSL_CA=/etc/pki/tls/certs/ca-bundle.crt`.
