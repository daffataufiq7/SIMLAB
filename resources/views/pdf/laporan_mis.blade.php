<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judulLaporan }} - SIMLAB UNY</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1E293B; }
        .header { border-bottom: 2px solid #142B49; padding-bottom: 8px; margin-bottom: 12px; }
        .header-title { font-size: 14px; font-weight: bold; color: #142B49; margin: 0; }
        .header-sub { font-size: 10px; color: #475569; margin: 2px 0; }
        .report-title { font-size: 12px; font-weight: bold; text-transform: uppercase; margin: 8px 0 4px 0; }
        .summary-box { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        .summary-box td { background: #F1F5F9; border: 1px solid #CBD5E1; padding: 6px 10px; font-size: 10px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #CBD5E1; padding: 5px 6px; text-align: left; }
        table.data th { background: #142B49; color: #FFFFFF; font-size: 9px; }
    </style>
</head>
<body>
    <div class="header">
        <p class="header-title">SIMLAB – SISTEM INFORMASI MANAJEMEN LABORATORIUM KOMPUTER</p>
        <p class="header-sub">Program Studi Teknologi Informasi, Fakultas Teknik, Universitas Negeri Yogyakarta</p>
        <p class="header-sub">Modul Management Information System (MIS) — Laporan Manajerial Resmi</p>
    </div>

    <div class="report-title">{{ $judulLaporan }}</div>
    <p style="margin: 0 0 10px 0; color: #475569;">
        <strong>Periode Laporan:</strong> {{ $periodeLabel }} |
        <strong>Tanggal Pembuatan:</strong> {{ $tanggalCetak->format('d/m/Y H:i') }} WIB
    </p>

    @if(!empty($ringkasan))
    <table class="summary-box">
        <tr>
            @foreach($ringkasan as $label => $val)
                <td><strong>{{ $label }}:</strong> {{ $val }}</td>
            @endforeach
        </tr>
    </table>
    @endif

    <table class="data">
        <thead>
            <tr>
                @foreach($headers as $h)
                    <th>{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    @foreach($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headers) }}" style="text-align: center; padding: 12px;">Tidak ada data pada periode/filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
