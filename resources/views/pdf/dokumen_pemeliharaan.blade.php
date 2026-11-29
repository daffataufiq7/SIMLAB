<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dokumentasi Pemeliharaan - {{ $pemeliharaan->kode_pemeliharaan }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1E293B; line-height: 1.5; }
        .header { border-bottom: 2px solid #142B49; padding-bottom: 10px; margin-bottom: 15px; }
        .header-title { font-size: 15px; font-weight: bold; color: #142B49; margin: 0; }
        .header-sub { font-size: 11px; color: #475569; margin: 2px 0; }
        .doc-title { text-align: center; font-size: 13px; font-weight: bold; margin: 12px 0 4px 0; text-transform: uppercase; text-decoration: underline; }
        .doc-no { text-align: center; font-size: 10px; color: #64748B; margin-bottom: 15px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table.data th, table.data td { border: 1px solid #CBD5E1; padding: 7px 10px; text-align: left; }
        table.data th { background-color: #F1F5F9; width: 32%; color: #0F172A; }
        .footer-sign { width: 100%; margin-top: 35px; }
        .footer-sign td { width: 50%; text-align: center; vertical-align: top; }
    </style>
</head>
<body>
    <div class="header">
        <p class="header-title">SIMLAB – SISTEM INFORMASI MANAJEMEN LABORATORIUM KOMPUTER</p>
        <p class="header-sub">Program Studi Teknologi Informasi, Fakultas Teknik, Universitas Negeri Yogyakarta</p>
        <p class="header-sub">Modul Office Automation System (OAS) — Dokumentasi Teknis Pemeliharaan</p>
    </div>

    <div class="doc-title">
        {{ $kategori === 'dokumen_kerusakan' ? 'BERITA ACARA KERUSAKAN PERANGKAT' : 'DOKUMENTASI PEMELIHARAAN & PERBAIKAN PERANGKAT' }}
    </div>
    <div class="doc-no">Nomor Dokumen: {{ $kodeDokumen }} | Kode Pemeliharaan TPS: {{ $pemeliharaan->kode_pemeliharaan }}</div>

    <table class="data">
        <tr>
            <th>Kode Pemeliharaan</th>
            <td><strong>{{ $pemeliharaan->kode_pemeliharaan }}</strong></td>
        </tr>
        <tr>
            <th>Kode Inventaris Perangkat</th>
            <td><strong>{{ $pemeliharaan->perangkat->kode_inventaris ?? '-' }}</strong></td>
        </tr>
        <tr>
            <th>Nama &amp; Kategori Perangkat</th>
            <td>{{ $pemeliharaan->perangkat->nama_perangkat ?? '-' }} ({{ $pemeliharaan->perangkat->kategori->nama_kategori ?? '-' }})</td>
        </tr>
        <tr>
            <th>Lokasi Laboratorium</th>
            <td>{{ $pemeliharaan->perangkat->lokasi ?? '-' }}</td>
        </tr>
        <tr>
            <th>Tanggal Pemeriksaan Awal</th>
            <td>{{ $pemeliharaan->tanggal_pemeriksaan ? $pemeliharaan->tanggal_pemeriksaan->format('d/m/Y') : '-' }}</td>
        </tr>
        <tr>
            <th>Tanggal Penyelesaian</th>
            <td>{{ $pemeliharaan->tanggal_selesai ? $pemeliharaan->tanggal_selesai->format('d/m/Y') : 'Masih Dalam Penanganan' }}</td>
        </tr>
        <tr>
            <th>Deskripsi / Jenis Kerusakan</th>
            <td>{{ $pemeliharaan->deskripsi_kerusakan }}</td>
        </tr>
        <tr>
            <th>Tindakan Pemeliharaan / Perbaikan</th>
            <td>{{ $pemeliharaan->tindakan_perbaikan ?: 'Belum ada tindakan perbaikan akhir.' }}</td>
        </tr>
        <tr>
            <th>Status Penanganan</th>
            <td><strong>{{ $pemeliharaan->status_label }}</strong></td>
        </tr>
        <tr>
            <th>Hasil Pemeriksaan Akhir</th>
            <td>{{ $pemeliharaan->hasil_akhir_label }}</td>
        </tr>
        <tr>
            <th>Status Ketersediaan Perangkat Saat Ini</th>
            <td>{{ $pemeliharaan->perangkat->status_label ?? '-' }} (Kondisi: {{ $pemeliharaan->perangkat->kondisi_label ?? '-' }})</td>
        </tr>
        <tr>
            <th>Petugas Penanggung Jawab</th>
            <td>{{ $pemeliharaan->petugas->nama ?? '-' }} ({{ $pemeliharaan->petugas->nim_nip ?? '-' }})</td>
        </tr>
    </table>

    <table class="footer-sign">
        <tr>
            <td>
                Mengetahui,<br>
                Kepala Laboratorium Komputer<br><br><br><br>
                <strong><u>Dr. Eng. Hendra Pratama, M.Kom.</u></strong><br>
                NIP: 198204152008121003
            </td>
            <td>
                Yogyakarta, {{ $tanggalCetak->format('d/m/Y') }}<br>
                Petugas Teknis Laboratorium,<br><br><br><br>
                <strong><u>{{ $pemeliharaan->petugas->nama ?? 'Petugas Laboratorium' }}</u></strong><br>
                NIP/ID: {{ $pemeliharaan->petugas->nim_nip ?? '-' }}
            </td>
        </tr>
    </table>
</body>
</html>
