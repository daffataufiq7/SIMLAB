# Dokumentasi Struktur Database (BAB V), Integrasi Modul (BAB VII), dan Penyesuaian Desain Antarmuka

Dokumen ini merupakan referensi teknis untuk laporan **BAB V (Perancangan Database)**, **BAB VI (Simulasi / Implementasi TPS)**, dan **BAB VII (Integrasi TPS, OAS, KMS, dan MIS)** pada pengembangan aplikasi **SIMLAB – Sistem Informasi Manajemen Laboratorium Komputer**.

---

## 1. Penyesuaian Desain Mockup terhadap Aturan Proses Bisnis & Skema BAB V

Sesuai instruksi pengguna (*"gambar yg saya lampirkan itu misal ada yg kurang sesuai juga sesuaikan"*), dilakukan penyempurnaan pada implementasi dibandingkan beberapa gambar mockup awal:

1. **Penegakan Kaidah 1 Record = 1 Unit Fisik Unik (Tanpa Kolom Kuantitas Gabungan):**
   - Pada beberapa gambar mockup awal (*Data Inventaris* dan *Input TPS Peminjaman*), sempat terlihat kolom `Jumlah (15 Unit, 20 Unit)` dan stepper `Jumlah Pinjam (- 2 +)` dalam satu baris.
   - Dalam implementasi aktual SIMLAB, aturan BAB V ditegakkan secara murni: **setiap satu baris perangkat pada tabel `perangkat` mewakili 1 unit fisik dengan `kode_inventaris` unik** (contoh: `INV-PC-001` s.d. `INV-PC-025`). Tidak ada penggabungan beberapa perangkat fisik dengan kondisi berbeda dalam satu record, dan pada `detail_peminjaman` tidak digunakan atribut jumlah karena mahasiswa memilih langsung unit-unit fisik yang tersedia.
2. **Pemisahan Menu & Hak Akses Empat Role (RBAC):**
   - Pada beberapa gambar mockup awal, terlihat satu sidebar yang menampilkan seluruh menu sekaligus dan label profil di kanan atas tertulis *"Petugas Laboratorium - Admin"*.
   - Dalam implementasi aktual, sistem memisahkan secara tegas menu sidebar, dashboard, dan proteksi route (`RoleMiddleware`) untuk ke-4 role: **Mahasiswa**, **Petugas Laboratorium**, **Kepala Laboratorium**, dan **Admin Sistem**.
3. **Konsistensi Angka KPI dan Grafik:**
   - Pada salah satu gambar mockup *Dashboard MIS*, tertulis Total Perangkat `120` namun Peminjaman Aktif `248` dan status kondisi memiliki item *"Perlu Perawatan"* yang bercampur dengan status ketersediaan.
   - Dalam implementasi aktual, seluruh KPI dan grafik dihitung langsung melalui query SQL aktual dari database: **Kondisi Perangkat** terdiri atas `Baik`, `Rusak Ringan`, dan `Rusak Berat`, sedangkan **Status Ketersediaan** terdiri atas `Tersedia` (85 unit), `Dipinjam` (25 unit), dan `Dalam Perbaikan` (10 unit) dari total 120 unit fisik.

---

## 2. Struktur 9 Tabel Utama Database MySQL (`simlab`)

### 2.1 Tabel `users`
- **Primary Key**: `id_user` (BIGINT UNSIGNED AUTO_INCREMENT)
- **Atribut**: `nama`, `username` (UNIQUE), `email` (UNIQUE), `nim_nip` (UNIQUE), `prodi_unit`, `no_telepon`, `password` (Bcrypt Hash), `role` (`ENUM('mahasiswa', 'petugas', 'kepala_lab', 'admin')`), `status_akun` (`ENUM('aktif', 'nonaktif')`), `foto_profil`, `remember_token`, `created_at`, `updated_at`.

### 2.2 Tabel `kategori_perangkat`
- **Primary Key**: `id_kategori` (BIGINT UNSIGNED AUTO_INCREMENT)
- **Atribut**: `kode_kategori` (UNIQUE), `nama_kategori`, `deskripsi`, `ikon`, `created_at`, `updated_at`.

### 2.3 Tabel `perangkat`
- **Primary Key**: `id_perangkat` (BIGINT UNSIGNED AUTO_INCREMENT)
- **Foreign Key**: `id_kategori` $\rightarrow$ `kategori_perangkat.id_kategori` (`ON UPDATE CASCADE ON DELETE RESTRICT`)
- **Atribut**: `kode_inventaris` (VARCHAR(50) UNIQUE), `nama_perangkat`, `merk_tipe`, `spesifikasi`, `lokasi`, `tahun_pengadaan`, `kondisi` (`ENUM('baik', 'rusak_ringan', 'rusak_berat')`), `status_ketersediaan` (`ENUM('tersedia', 'dipinjam', 'dalam_perbaikan', 'nonaktif')`), `keterangan`, `created_at`, `updated_at`.

### 2.4 Tabel `peminjaman`
- **Primary Key**: `id_peminjaman` (BIGINT UNSIGNED AUTO_INCREMENT)
- **Foreign Keys**:
  - `id_user` $\rightarrow$ `users.id_user` (Peminjam)
  - `id_petugas` $\rightarrow$ `users.id_user` (Nullable selama `menunggu_verifikasi`)
- **Atribut**: `kode_peminjaman` (UNIQUE), `tanggal_pengajuan`, `tanggal_pinjam`, `tanggal_rencana_kembali`, `keperluan`, `catatan_peminjam`, `catatan_petugas`, `status_peminjaman` (`ENUM('menunggu_verifikasi', 'dipinjam', 'ditolak', 'selesai')`), `waktu_verifikasi`, `created_at`, `updated_at`.

### 2.5 Tabel `detail_peminjaman`
- **Primary Key**: `id_detail` (BIGINT UNSIGNED AUTO_INCREMENT)
- **Foreign Keys**:
  - `id_peminjaman` $\rightarrow$ `peminjaman.id_peminjaman`
  - `id_perangkat` $\rightarrow$ `perangkat.id_perangkat`
- **Unique Constraint**: `UNIQUE(id_peminjaman, id_perangkat)` (Mencegah unit fisik yang sama muncul dua kali dalam satu transaksi).
- **Atribut**: `kondisi_awal` (`ENUM('baik', 'rusak_ringan', 'rusak_berat')`), `status_item` (`ENUM('menunggu', 'dipinjam', 'dikembalikan', 'ditolak')`), `created_at`, `updated_at`.

### 2.6 Tabel `pengembalian`
- **Primary Key**: `id_pengembalian` (BIGINT UNSIGNED AUTO_INCREMENT)
- **Foreign Keys**:
  - `id_detail` $\rightarrow$ `detail_peminjaman.id_detail` (**UNIQUE** — menjamin relasi *one-to-zero-or-one* / `1 : 0..1`)
  - `id_petugas` $\rightarrow$ `users.id_user`
- **Atribut**: `kode_pengembalian` (UNIQUE), `tanggal_kembali`, `kondisi_kembali` (`ENUM('baik', 'rusak_ringan', 'rusak_berat')`), `keterlambatan_hari`, `catatan_pemeriksaan`, `created_at`, `updated_at`.

### 2.7 Tabel `pemeliharaan`
- **Primary Key**: `id_pemeliharaan` (BIGINT UNSIGNED AUTO_INCREMENT)
- **Foreign Keys**:
  - `id_perangkat` $\rightarrow$ `perangkat.id_perangkat`
  - `id_petugas` $\rightarrow$ `users.id_user`
- **Atribut**: `kode_pemeliharaan` (UNIQUE), `tanggal_pemeriksaan`, `tanggal_selesai` (Nullable), `deskripsi_kerusakan`, `tindakan_perbaikan`, `status_pemeliharaan` (`ENUM('menunggu_penanganan', 'dalam_proses', 'selesai')`), `hasil_akhir` (`ENUM('belum_ditentukan', 'layak_pakai', 'tidak_layak')`), `created_at`, `updated_at`.

### 2.8 Tabel `dokumen` (OAS)
- **Primary Key**: `id_dokumen` (BIGINT UNSIGNED AUTO_INCREMENT)
- **Foreign Keys**:
  - `id_user` $\rightarrow$ `users.id_user`
  - `id_peminjaman` $\rightarrow$ `peminjaman.id_peminjaman` (Nullable)
  - `id_pemeliharaan` $\rightarrow$ `pemeliharaan.id_pemeliharaan` (Nullable)
- **Atribut**: `kode_dokumen` (UNIQUE), `judul_dokumen`, `kategori_dokumen` (7 nilai ENUM), `nama_file`, `path_file`, `tipe_file`, `ukuran_file`, `deskripsi`, `is_otomatis`, `tanggal_dokumen`, `created_at`, `updated_at`.

### 2.9 Tabel `artikel_kms` (KMS)
- **Primary Key**: `id_artikel` (BIGINT UNSIGNED AUTO_INCREMENT)
- **Foreign Key**: `id_penulis` $\rightarrow$ `users.id_user`
- **Atribut**: `kode_artikel` (UNIQUE), `judul_artikel`, `slug` (UNIQUE), `kategori_artikel` (7 nilai ENUM), `ringkasan`, `isi_artikel`, `tag_perangkat`, `status_publikasi` (`ENUM('draft', 'dipublikasikan')`), `jumlah_dibaca`, `tanggal_publikasi`, `created_at`, `updated_at`.

---

## 3. Aliran Integrasi Empat Komponen Sistem Informasi (TPS ↔ OAS ↔ KMS ↔ MIS)

1. **Alur Peminjaman (`TPS → OAS → MIS`):**
   - Mahasiswa mengajukan peminjaman pada **TPS** $\rightarrow$ Tersimpan pada `peminjaman` dan `detail_peminjaman` dengan status `menunggu_verifikasi` (status `perangkat` belum berubah).
   - Petugas menyetujui pengajuan pada **TPS** (menggunakan `DB::transaction()` dan `lockForUpdate()`) $\rightarrow$ Status transaksi dan perangkat berubah menjadi `dipinjam`.
   - **OAS** (`OasDocumentService::generateBuktiPeminjaman`) otomatis membuat dokumen PDF *Bukti Peminjaman* dengan kode transaksi TPS yang sama dan menyimpannya ke tabel `dokumen` tanpa duplikasi, serta mengirimkan notifikasi ke mahasiswa.
   - **MIS** secara langsung memperbarui KPI *Perangkat Dipinjam*, *Perangkat Tersedia*, grafik tren peminjaman, dan laporan manajerial.

2. **Alur Pengembalian Kondisi Baik (`TPS → OAS → MIS`):**
   - Petugas memeriksa unit perangkat yang dikembalikan dengan kondisi `baik` pada **TPS** $\rightarrow$ Data tersimpan pada tabel `pengembalian`, status `perangkat` kembali menjadi `tersedia`. Apabila seluruh item dalam transaksi sudah dikembalikan, status `peminjaman` berubah menjadi `selesai`.
   - **OAS** (`OasDocumentService::generateBuktiPengembalian`) otomatis menghasilkan/memperbarui PDF *Bukti Pengembalian*.
   - **MIS** memperbarui grafik tren pengembalian dan rasio ketersediaan perangkat.

3. **Alur Pengembalian Kondisi Rusak & Pemeliharaan (`TPS ↔ KMS → OAS → MIS`):**
   - Petugas mencatat pengembalian dengan kondisi `rusak_ringan` atau `rusak_berat` pada **TPS** $\rightarrow$ Status `perangkat` otomatis berubah menjadi `dalam_perbaikan`, tiket baru dibuat pada tabel `pemeliharaan`, dan **OAS** otomatis membuat PDF *Berita Acara Kerusakan*.
   - Saat menangani perbaikan pada modul Pemeliharaan **TPS**, petugas membuka tautan referensi panduan troubleshooting dan pemeliharaan pada **KMS**, serta dapat mendokumentasikan pengalaman perbaikan menjadi artikel baru di **KMS**.
   - Ketika pemeliharaan selesai dan hasil pemeriksaan akhir dinyatakan `layak_pakai` + kondisi `baik`, status perangkat kembali menjadi `tersedia`, **OAS** menyimpan *Dokumentasi Pemeliharaan PDF*, dan **MIS** memperbarui statistik kerusakan serta *Informasi Pendukung Keputusan (DSS)*.
