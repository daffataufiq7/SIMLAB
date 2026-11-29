<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 2. Tabel kategori_perangkat
        Schema::create('kategori_perangkat', function (Blueprint $table) {
            $table->id('id_kategori');
            $table->string('kode_kategori', 20)->unique();
            $table->string('nama_kategori', 100);
            $table->text('deskripsi')->nullable();
            $table->string('ikon', 50)->default('monitor');
            $table->timestamps();
        });

        // 3. Tabel perangkat (1 record = 1 unit fisik unik)
        Schema::create('perangkat', function (Blueprint $table) {
            $table->id('id_perangkat');
            $table->unsignedBigInteger('id_kategori');
            $table->string('kode_inventaris', 50)->unique();
            $table->string('nama_perangkat', 150);
            $table->string('merk_tipe', 150)->nullable();
            $table->text('spesifikasi')->nullable();
            $table->string('lokasi', 100);
            $table->year('tahun_pengadaan')->default(2024);
            $table->enum('kondisi', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik')->index();
            $table->enum('status_ketersediaan', ['tersedia', 'dipinjam', 'dalam_perbaikan', 'nonaktif'])->default('tersedia')->index();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_kategori')
                  ->references('id_kategori')
                  ->on('kategori_perangkat')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
        });

        // 4. Tabel peminjaman
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id('id_peminjaman');
            $table->string('kode_peminjaman', 40)->unique();
            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_petugas')->nullable();
            $table->date('tanggal_pengajuan');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_rencana_kembali');
            $table->string('keperluan', 255);
            $table->text('catatan_peminjam')->nullable();
            $table->text('catatan_petugas')->nullable();
            $table->enum('status_peminjaman', ['menunggu_verifikasi', 'dipinjam', 'ditolak', 'selesai'])->default('menunggu_verifikasi')->index();
            $table->timestamp('waktu_verifikasi')->nullable();
            $table->timestamps();

            $table->foreign('id_user')
                  ->references('id_user')
                  ->on('users')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');

            $table->foreign('id_petugas')
                  ->references('id_user')
                  ->on('users')
                  ->onUpdate('cascade')
                  ->onDelete('set null');
        });

        // 5. Tabel detail_peminjaman
        Schema::create('detail_peminjaman', function (Blueprint $table) {
            $table->id('id_detail');
            $table->unsignedBigInteger('id_peminjaman');
            $table->unsignedBigInteger('id_perangkat');
            $table->enum('kondisi_awal', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik');
            $table->enum('status_item', ['menunggu', 'dipinjam', 'dikembalikan', 'ditolak'])->default('menunggu')->index();
            $table->timestamps();

            $table->unique(['id_peminjaman', 'id_perangkat'], 'uq_peminjaman_perangkat');

            $table->foreign('id_peminjaman')
                  ->references('id_peminjaman')
                  ->on('peminjaman')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');

            $table->foreign('id_perangkat')
                  ->references('id_perangkat')
                  ->on('perangkat')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
        });

        // 6. Tabel pengembalian (1-to-0..1 dengan detail_peminjaman)
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id('id_pengembalian');
            $table->string('kode_pengembalian', 40)->unique();
            $table->unsignedBigInteger('id_detail')->unique();
            $table->unsignedBigInteger('id_petugas')->nullable();
            $table->date('tanggal_kembali');
            $table->enum('kondisi_kembali', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik')->index();
            $table->integer('keterlambatan_hari')->default(0);
            $table->text('catatan_pemeriksaan')->nullable();
            $table->timestamps();

            $table->foreign('id_detail')
                  ->references('id_detail')
                  ->on('detail_peminjaman')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');

            $table->foreign('id_petugas')
                  ->references('id_user')
                  ->on('users')
                  ->onUpdate('cascade')
                  ->onDelete('set null');
        });

        // 7. Tabel pemeliharaan
        Schema::create('pemeliharaan', function (Blueprint $table) {
            $table->id('id_pemeliharaan');
            $table->string('kode_pemeliharaan', 40)->unique();
            $table->unsignedBigInteger('id_perangkat');
            $table->unsignedBigInteger('id_petugas');
            $table->date('tanggal_pemeriksaan');
            $table->date('tanggal_selesai')->nullable();
            $table->text('deskripsi_kerusakan');
            $table->text('tindakan_perbaikan')->nullable();
            $table->enum('status_pemeliharaan', ['menunggu_penanganan', 'dalam_proses', 'selesai'])->default('menunggu_penanganan')->index();
            $table->enum('hasil_akhir', ['belum_ditentukan', 'layak_pakai', 'tidak_layak'])->default('belum_ditentukan');
            $table->timestamps();

            $table->foreign('id_perangkat')
                  ->references('id_perangkat')
                  ->on('perangkat')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');

            $table->foreign('id_petugas')
                  ->references('id_user')
                  ->on('users')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
        });

        // 8. Tabel dokumen (OAS)
        Schema::create('dokumen', function (Blueprint $table) {
            $table->id('id_dokumen');
            $table->string('kode_dokumen', 40)->unique();
            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_peminjaman')->nullable();
            $table->unsignedBigInteger('id_pemeliharaan')->nullable();
            $table->string('judul_dokumen', 200);
            $table->enum('kategori_dokumen', [
                'formulir_peminjaman',
                'formulir_pengembalian',
                'dokumen_inventaris',
                'dokumen_kerusakan',
                'dokumen_pemeliharaan',
                'dokumen_sop',
                'dokumen_administrasi_lainnya'
            ])->index();
            $table->string('nama_file', 255);
            $table->string('path_file', 255);
            $table->string('tipe_file', 20)->default('PDF');
            $table->unsignedBigInteger('ukuran_file')->default(0);
            $table->text('deskripsi')->nullable();
            $table->boolean('is_otomatis')->default(false);
            $table->date('tanggal_dokumen');
            $table->timestamps();

            $table->foreign('id_user')
                  ->references('id_user')
                  ->on('users')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');

            $table->foreign('id_peminjaman')
                  ->references('id_peminjaman')
                  ->on('peminjaman')
                  ->onUpdate('cascade')
                  ->onDelete('set null');

            $table->foreign('id_pemeliharaan')
                  ->references('id_pemeliharaan')
                  ->on('pemeliharaan')
                  ->onUpdate('cascade')
                  ->onDelete('set null');
        });

        // 9. Tabel artikel_kms (KMS)
        Schema::create('artikel_kms', function (Blueprint $table) {
            $table->id('id_artikel');
            $table->string('kode_artikel', 40)->unique();
            $table->unsignedBigInteger('id_penulis');
            $table->string('judul_artikel', 200);
            $table->string('slug', 220)->unique();
            $table->enum('kategori_artikel', [
                'sop_penggunaan_laboratorium',
                'sop_peminjaman',
                'sop_pengembalian',
                'panduan_penggunaan_perangkat',
                'troubleshooting',
                'panduan_pemeliharaan',
                'keselamatan_laboratorium'
            ])->index();
            $table->text('ringkasan');
            $table->longText('isi_artikel');
            $table->string('tag_perangkat', 100)->nullable();
            $table->enum('status_publikasi', ['draft', 'dipublikasikan'])->default('dipublikasikan')->index();
            $table->unsignedInteger('jumlah_dibaca')->default(0);
            $table->date('tanggal_publikasi');
            $table->timestamps();

            $table->foreign('id_penulis')
                  ->references('id_user')
                  ->on('users')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artikel_kms');
        Schema::dropIfExists('dokumen');
        Schema::dropIfExists('pemeliharaan');
        Schema::dropIfExists('pengembalian');
        Schema::dropIfExists('detail_peminjaman');
        Schema::dropIfExists('peminjaman');
        Schema::dropIfExists('perangkat');
        Schema::dropIfExists('kategori_perangkat');
    }
};
