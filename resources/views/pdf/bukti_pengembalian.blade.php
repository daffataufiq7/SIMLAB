<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pengembalian Perangkat - {{ $peminjaman->kode_peminjaman }}</title>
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
        .footer-sign { width: 100%; margin-top: 30px; }
        .footer-sign td { width: 50%; text-align: center; vertical-align: top; }
    </style>
</head>
<body>
    <div class="header">
        <p class="header-title">SIMLAB – SISTEM INFORMASI MANAJEMEN LABORATORIUM KOMPUTER</p>
        <p class="header-sub">Program Studi Teknologi Informasi, Fakultas Teknik, Universitas Negeri Yogyakarta</p>
        <p class="header-sub">Modul Office Automation System (OAS) — Berita Acara Pengembalian Perangkat</p>
    </div>

    <div class="doc-title">BUKTI PENGEMBALIAN &amp; PEMERIKSAAN PERANGKAT</div>
    <div class="doc-no">Nomor Dokumen: {{ $kodeDokumen }} | Kode Transaksi TPS: {{ $peminjaman->kode_peminjaman }}</div>

    <table class="info">
        <tr>
            <td width="22%"><strong>Nama Peminjam</strong></td>
            <td width="28%">: {{ $peminjaman->peminjam->nama ?? '-' }}</td>
            <td width="22%"><strong>Tanggal Peminjaman</strong></td>
            <td width="28%">: {{ $peminjaman->tanggal_pinjam ? $peminjaman->tanggal_pinjam->format('d/m/Y') : '-' }}</td>
        </tr>
        <tr>
            <td><strong>NIM / NIP</strong></td>
            <td>: {{ $peminjaman->peminjam->nim_nip ?? '-' }}</td>
            <td><strong>Rencana Pengembalian</strong></td>
            <td>: {{ $peminjaman->tanggal_rencana_kembali ? $peminjaman->tanggal_rencana_kembali->format('d/m/Y') : '-' }}</td>
        </tr>
        <tr>
            <td><strong>Keperluan</strong></td>
            <td>: {{ $peminjaman->keperluan }}</td>
            <td><strong>Status Transaksi</strong></td>
            <td>: <strong>{{ strtoupper($peminjaman->status_label) }}</strong></td>
        </tr>
    </table>

    <p style="font-weight: bold; margin-bottom: 6px;">Rincian Pemeriksaan Pengembalian Perangkat:</p>
    <table class="data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="16%">Kode Inventaris</th>
                <th width="22%">Nama Perangkat</th>
                <th width="13%">Tgl Kembali</th>
                <th width="14%">Kondisi Akhir</th>
                <th width="12%">Keterlambatan</th>
                <th width="18%">Catatan Pemeriksaan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjaman->detailPeminjaman as $idx => $detail)
            @php $kembali = $detail->pengembalian; @endphp
            <tr>
                <td>{{ $idx + 1 }}</td>
                <td><strong>{{ $detail->perangkat->kode_inventaris ?? '-' }}</strong></td>
                <td>{{ $detail->perangkat->nama_perangkat ?? '-' }}</td>
                <td>{{ $kembali && $kembali->tanggal_kembali ? $kembali->tanggal_kembali->format('d/m/Y') : 'Belum Kembali' }}</td>
                <td>{{ $kembali ? $kembali->kondisi_kembali_label : '-' }}</td>
                <td>{{ $kembali ? ($kembali->keterlambatan_hari > 0 ? $kembali->keterlambatan_hari . ' Hari' : 'Tepat Waktu') : '-' }}</td>
                <td>{{ $kembali ? ($kembali->catatan_pemeriksaan ?: 'Kondisi sesuai') : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="footer-sign">
        <tr>
            <td>
                Yang Mengembalikan,<br><br><br><br>
                <strong><u>{{ $peminjaman->peminjam->nama ?? '-' }}</u></strong><br>
                NIM/NIP: {{ $peminjaman->peminjam->nim_nip ?? '-' }}
            </td>
            <td>
                Yogyakarta, {{ $tanggalCetak->format('d/m/Y') }}<br>
                Petugas Pemeriksa,<br><br><br><br>
                <strong><u>{{ $peminjaman->petugas->nama ?? 'Petugas Laboratorium' }}</u></strong><br>
                NIP/ID: {{ $peminjaman->petugas->nim_nip ?? '-' }}
            </td>
        </tr>
    </table>
</body>
</html>
