<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Peminjaman Perangkat - {{ $peminjaman->kode_peminjaman }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1E293B; line-height: 1.4; }
        .header { border-bottom: 2px solid #142B49; padding-bottom: 10px; margin-bottom: 15px; }
        .header-title { font-size: 15px; font-weight: bold; color: #142B49; margin: 0; }
        .header-sub { font-size: 11px; color: #475569; margin: 2px 0; }
        .doc-title { text-align: center; font-size: 13px; font-weight: bold; margin: 12px 0 4px 0; text-transform: uppercase; text-decoration: underline; }
        .doc-no { text-align: center; font-size: 10px; color: #64748B; margin-bottom: 15px; }
        table.info { width: 100%; margin-bottom: 15px; border-collapse: collapse; }
        table.info td { padding: 4px 6px; vertical-align: top; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table.data th, table.data td { border: 1px solid #CBD5E1; padding: 6px 8px; text-align: left; }
        table.data th { background-color: #142B49; color: #FFFFFF; font-size: 10px; }
        .badge { display: inline-block; padding: 2px 6px; font-size: 9px; font-weight: bold; border-radius: 3px; background: #DBEAFE; color: #1D4ED8; }
        .footer-sign { width: 100%; margin-top: 30px; }
        .footer-sign td { width: 50%; text-align: center; vertical-align: top; }
        .note-box { background: #F8FAFC; border: 1px solid #E2E8F0; padding: 8px 10px; font-size: 10px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <p class="header-title">SIMLAB – SISTEM INFORMASI MANAJEMEN LABORATORIUM KOMPUTER</p>
        <p class="header-sub">Program Studi Teknologi Informasi, Fakultas Teknik, Universitas Negeri Yogyakarta</p>
        <p class="header-sub">Modul Office Automation System (OAS) — Dokumen Otomatis Terintegrasi TPS</p>
    </div>

    <div class="doc-title">BUKTI PEMINJAMAN PERANGKAT LABORATORIUM</div>
    <div class="doc-no">Nomor Dokumen: {{ $kodeDokumen }} | Kode Transaksi TPS: {{ $peminjaman->kode_peminjaman }}</div>

    <table class="info">
        <tr>
            <td width="22%"><strong>Nama Peminjam</strong></td>
            <td width="28%">: {{ $peminjaman->peminjam->nama ?? '-' }}</td>
            <td width="22%"><strong>Tanggal Pengajuan</strong></td>
            <td width="28%">: {{ $peminjaman->tanggal_pengajuan ? $peminjaman->tanggal_pengajuan->format('d/m/Y') : '-' }}</td>
        </tr>
        <tr>
            <td><strong>NIM / NIP</strong></td>
            <td>: {{ $peminjaman->peminjam->nim_nip ?? '-' }}</td>
            <td><strong>Tanggal Peminjaman</strong></td>
            <td>: {{ $peminjaman->tanggal_pinjam ? $peminjaman->tanggal_pinjam->format('d/m/Y') : '-' }}</td>
        </tr>
        <tr>
            <td><strong>Program Studi / Unit</strong></td>
            <td>: {{ $peminjaman->peminjam->prodi_unit ?? 'Teknologi Informasi' }}</td>
            <td><strong>Rencana Pengembalian</strong></td>
            <td>: {{ $peminjaman->tanggal_rencana_kembali ? $peminjaman->tanggal_rencana_kembali->format('d/m/Y') : '-' }}</td>
        </tr>
        <tr>
            <td><strong>Keperluan</strong></td>
            <td>: {{ $peminjaman->keperluan }}</td>
            <td><strong>Status Transaksi</strong></td>
            <td>: <span class="badge">{{ strtoupper($peminjaman->status_label) }}</span></td>
        </tr>
        <tr>
            <td><strong>Petugas Verifikasi</strong></td>
            <td>: {{ $peminjaman->petugas->nama ?? 'Petugas Laboratorium' }}</td>
            <td><strong>Catatan Peminjam</strong></td>
            <td>: {{ $peminjaman->catatan_peminjam ?: '-' }}</td>
        </tr>
    </table>

    <p style="font-weight: bold; margin-bottom: 6px;">Daftar Unit Fisik Perangkat yang Dipinjam:</p>
    <table class="data">
        <thead>
            <tr>
                <th width="6%">No</th>
                <th width="20%">Kode Inventaris</th>
                <th width="28%">Nama Perangkat</th>
                <th width="18%">Kategori</th>
                <th width="16%">Lokasi Lab</th>
                <th width="12%">Kondisi Awal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjaman->detailPeminjaman as $idx => $detail)
            <tr>
                <td>{{ $idx + 1 }}</td>
                <td><strong>{{ $detail->perangkat->kode_inventaris ?? '-' }}</strong></td>
                <td>{{ $detail->perangkat->nama_perangkat ?? '-' }}</td>
                <td>{{ $detail->perangkat->kategori->nama_kategori ?? '-' }}</td>
                <td>{{ $detail->perangkat->lokasi ?? '-' }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $detail->kondisi_awal)) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="note-box">
        <strong>Ketentuan Peminjaman Laboratorium:</strong>
        <ol style="margin: 4px 0 0 16px; padding: 0;">
            <li>Peminjam wajib menjaga keutuhan dan fungsi perangkat fisik sesuai kode inventaris yang tertera di atas.</li>
            <li>Perangkat wajib dikembalikan tepat waktu maksimal pada tanggal rencana pengembalian kepada petugas laboratorium.</li>
            <li>Segala kerusakan perangkat akan diperiksa oleh petugas saat pengembalian dan dicatat dalam sistem TPS &amp; Pemeliharaan.</li>
        </ol>
    </div>

    <table class="footer-sign">
        <tr>
            <td>
                Peminjam Perangkat,<br><br><br><br>
                <strong><u>{{ $peminjaman->peminjam->nama ?? '-' }}</u></strong><br>
                NIM/NIP: {{ $peminjaman->peminjam->nim_nip ?? '-' }}
            </td>
            <td>
                Yogyakarta, {{ $tanggalCetak->format('d/m/Y') }}<br>
                Petugas Laboratorium,<br><br><br><br>
                <strong><u>{{ $peminjaman->petugas->nama ?? 'Petugas Laboratorium' }}</u></strong><br>
                NIP/ID: {{ $peminjaman->petugas->nim_nip ?? '-' }}
            </td>
        </tr>
    </table>
</body>
</html>
