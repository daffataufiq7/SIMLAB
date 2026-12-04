<?php

namespace App\Http\Controllers;

use App\Models\KategoriPerangkat;
use App\Models\Perangkat;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Pengembalian;
use App\Models\Pemeliharaan;
use App\Models\Dokumen;
use App\Models\ArtikelKms;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MisController extends Controller
{
    /**
     * Hitung rentang tanggal filter periode MIS.
     */
    private function resolvePeriod(Request $request): array
    {
        $periode = $request->get('periode', '30_hari');
        $today = Carbon::today();

        switch ($periode) {
            case 'hari_ini':
                $start = $today->copy();
                $end = $today->copy();
                $label = 'Hari Ini (' . $today->format('d M Y') . ')';
                break;
            case '7_hari':
                $start = $today->copy()->subDays(6);
                $end = $today->copy();
                $label = '7 Hari Terakhir (' . $start->format('d M') . ' - ' . $end->format('d M Y') . ')';
                break;
            case 'bulan_ini':
                $start = $today->copy()->startOfMonth();
                $end = $today->copy()->endOfMonth();
                $label = 'Bulan Ini (' . $today->translatedFormat('F Y') . ')';
                break;
            case 'tahun_ini':
                $start = $today->copy()->startOfYear();
                $end = $today->copy()->endOfYear();
                $label = 'Tahun Ini (' . $today->format('Y') . ')';
                break;
            case 'custom':
                $start = $request->filled('dari') ? Carbon::parse($request->dari)->startOfDay() : $today->copy()->subDays(29);
                $end = $request->filled('sampai') ? Carbon::parse($request->sampai)->endOfDay() : $today->copy();
                $label = 'Rentang Khusus (' . $start->format('d/m/Y') . ' - ' . $end->format('d/m/Y') . ')';
                break;
            case '30_hari':
            default:
                $periode = '30_hari';
                $start = $today->copy()->subDays(29);
                $end = $today->copy();
                $label = '30 Hari Terakhir (' . $start->format('d M') . ' - ' . $end->format('d M Y') . ')';
                break;
        }

        return [
            'periode' => $periode,
            'start' => $start,
            'end' => $end,
            'label' => $label,
        ];
    }

    /**
     * Dashboard Manajerial MIS (Kepala Laboratorium).
     */
    public function dashboard(Request $request)
    {
        $periodInfo = $this->resolvePeriod($request);
        $start = $periodInfo['start'];
        $end = $periodInfo['end'];
        $today = Carbon::today();

        // 10.1 KPI Cards (Kondisi Inventaris Saat Ini + Transaksi sesuai Periode)
        $kpi = [
            'total_perangkat' => Perangkat::where('status_ketersediaan', '!=', 'nonaktif')->count(),
            'perangkat_tersedia' => Perangkat::where('status_ketersediaan', 'tersedia')->count(),
            'perangkat_dipinjam' => Perangkat::where('status_ketersediaan', 'dipinjam')->count(),
            'perangkat_perbaikan' => Perangkat::where('status_ketersediaan', 'dalam_perbaikan')->count(),
            'total_transaksi_periode' => Peminjaman::whereBetween('tanggal_pinjam', [$start->toDateString(), $end->toDateString()])->count(),
            'total_transaksi_all' => Peminjaman::count(),
            'transaksi_terlambat' => Peminjaman::where('status_peminjaman', 'dipinjam')
                ->whereDate('tanggal_rencana_kembali', '<', $today)
                ->count(),
            'perangkat_rusak' => Perangkat::whereIn('kondisi', ['rusak_ringan', 'rusak_berat'])
                ->where('status_ketersediaan', '!=', 'nonaktif')
                ->count(),
            'pemeliharaan_aktif' => Pemeliharaan::whereIn('status_pemeliharaan', ['menunggu_penanganan', 'dalam_proses'])->count(),
        ];

        // 10.2 Visualisasi Data (8 Grafik Chart.js)
        // 1 & 2: Tren Peminjaman & Pengembalian berdasarkan periode
        $trendLabels = [];
        $trendPinjam = [];
        $trendKembali = [];
        $diffDays = $start->diffInDays($end);

        if ($diffDays <= 35) {
            for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
                $trendLabels[] = $d->format('d M');
                $trendPinjam[] = Peminjaman::whereDate('tanggal_pinjam', $d)->count();
                $trendKembali[] = Pengembalian::whereDate('tanggal_kembali', $d)->count();
            }
        } else {
            // Kelompokkan per bulan
            $curr = $start->copy()->startOfMonth();
            while ($curr->lte($end)) {
                $trendLabels[] = $curr->format('M Y');
                $trendPinjam[] = Peminjaman::whereYear('tanggal_pinjam', $curr->year)
                    ->whereMonth('tanggal_pinjam', $curr->month)->count();
                $trendKembali[] = Pengembalian::whereYear('tanggal_kembali', $curr->year)
                    ->whereMonth('tanggal_kembali', $curr->month)->count();
                $curr->addMonth();
            }
        }

        // 3: Distribusi status perangkat
        $distribusiStatus = [
            'Tersedia' => $kpi['perangkat_tersedia'],
            'Dipinjam' => $kpi['perangkat_dipinjam'],
            'Dalam Perbaikan' => $kpi['perangkat_perbaikan'],
        ];

        // 4: Distribusi kondisi perangkat
        $distribusiKondisi = [
            'Baik' => Perangkat::where('kondisi', 'baik')->where('status_ketersediaan', '!=', 'nonaktif')->count(),
            'Rusak Ringan' => Perangkat::where('kondisi', 'rusak_ringan')->where('status_ketersediaan', '!=', 'nonaktif')->count(),
            'Rusak Berat' => Perangkat::where('kondisi', 'rusak_berat')->where('status_ketersediaan', '!=', 'nonaktif')->count(),
        ];

        // 5 & 6: Jumlah perangkat & jumlah kerusakan berdasarkan kategori
        $kategoriStats = KategoriPerangkat::withCount([
            'perangkat as total_unit' => function ($q) {
                $q->where('status_ketersediaan', '!=', 'nonaktif');
            },
            'perangkat as unit_tersedia' => function ($q) {
                $q->where('status_ketersediaan', 'tersedia');
            },
            'perangkat as unit_rusak' => function ($q) {
                $q->whereIn('kondisi', ['rusak_ringan', 'rusak_berat']);
            },
        ])->get();

        $kerusakanPerKategori = DB::table('kategori_perangkat')
            ->leftJoin('perangkat', 'kategori_perangkat.id_kategori', '=', 'perangkat.id_kategori')
            ->leftJoin('pemeliharaan', 'perangkat.id_perangkat', '=', 'pemeliharaan.id_perangkat')
            ->select('kategori_perangkat.nama_kategori', DB::raw('COUNT(pemeliharaan.id_pemeliharaan) as total_kerusakan'))
            ->groupBy('kategori_perangkat.id_kategori', 'kategori_perangkat.nama_kategori')
            ->orderBy('kategori_perangkat.id_kategori')
            ->get();

        // 7: Perangkat yang paling sering dipinjam (Top 8)
        $topPerangkat = Perangkat::with('kategori')
            ->withCount('detailPeminjaman as total_dipinjam')
            ->orderByDesc('total_dipinjam')
            ->take(8)
            ->get();

        // 8: Status pemeliharaan perangkat
        $distribusiPemeliharaan = [
            'Menunggu Penanganan' => Pemeliharaan::where('status_pemeliharaan', 'menunggu_penanganan')->count(),
            'Dalam Proses' => Pemeliharaan::where('status_pemeliharaan', 'dalam_proses')->count(),
            'Selesai' => Pemeliharaan::where('status_pemeliharaan', 'selesai')->count(),
        ];

        // 10.4 Tabel Monitoring
        $transaksiTerbaru = Peminjaman::with(['peminjam', 'detailPeminjaman.perangkat'])
            ->latest('id_peminjaman')
            ->take(6)
            ->get();

        $daftarTerlambat = Peminjaman::with(['peminjam', 'detailPeminjaman.perangkat'])
            ->where('status_peminjaman', 'dipinjam')
            ->whereDate('tanggal_rencana_kembali', '<', $today)
            ->orderBy('tanggal_rencana_kembali')
            ->get();

        $perangkatDalamPerbaikan = Perangkat::with('kategori')
            ->where('status_ketersediaan', 'dalam_perbaikan')
            ->get();

        $pemeliharaanTerbaru = Pemeliharaan::with(['perangkat', 'petugas'])
            ->latest('tanggal_pemeriksaan')
            ->take(6)
            ->get();

        $ringkasanOas = [
            'total_dokumen' => Dokumen::count(),
            'dokumen_otomatis' => Dokumen::where('is_otomatis', true)->count(),
            'terbaru' => Dokumen::latest('id_dokumen')->take(4)->get(),
        ];

        $ringkasanKms = [
            'total_artikel' => ArtikelKms::where('status_publikasi', 'dipublikasikan')->count(),
            'total_dibaca' => ArtikelKms::sum('jumlah_dibaca'),
            'terpopuler' => ArtikelKms::where('status_publikasi', 'dipublikasikan')->orderByDesc('jumlah_dibaca')->take(4)->get(),
        ];

        // 10.5 Informasi Pendukung Keputusan (Rule-Based dari Data Aktual Database)
        $dssInsights = $this->buildDecisionSupportInsights($kategoriStats, $daftarTerlambat);

        return view('mis.dashboard', compact(
            'periodInfo',
            'kpi',
            'trendLabels',
            'trendPinjam',
            'trendKembali',
            'distribusiStatus',
            'distribusiKondisi',
            'kategoriStats',
            'kerusakanPerKategori',
            'topPerangkat',
            'distribusiPemeliharaan',
            'transaksiTerbaru',
            'daftarTerlambat',
            'perangkatDalamPerbaikan',
            'pemeliharaanTerbaru',
            'ringkasanOas',
            'ringkasanKms',
            'dssInsights'
        ));
    }

    /**
     * Bangun Informasi Pendukung Keputusan berdasarkan aturan sederhana dari data aktual.
     */
    private function buildDecisionSupportInsights($kategoriStats, $daftarTerlambat): array
    {
        $insights = [];

        // 1. Kategori perangkat dengan frekuensi peminjaman tertinggi
        $topKategoriPinjam = DB::table('detail_peminjaman')
            ->join('perangkat', 'detail_peminjaman.id_perangkat', '=', 'perangkat.id_perangkat')
            ->join('kategori_perangkat', 'perangkat.id_kategori', '=', 'kategori_perangkat.id_kategori')
            ->select('kategori_perangkat.nama_kategori', DB::raw('COUNT(detail_peminjaman.id_detail) as frekuensi'))
            ->groupBy('kategori_perangkat.id_kategori', 'kategori_perangkat.nama_kategori')
            ->orderByDesc('frekuensi')
            ->first();

        if ($topKategoriPinjam) {
            $insights[] = [
                'judul' => 'Kategori Perangkat dengan Frekuensi Peminjaman Tertinggi',
                'kategori_badge' => 'Utilisasi Tinggi',
                'warna' => 'blue',
                'ikon' => 'trending-up',
                'nilai_utama' => "{$topKategoriPinjam->nama_kategori} ({$topKategoriPinjam->frekuensi}x peminjaman)",
                'alasan' => "Berdasarkan agregasi tabel detail_peminjaman, kategori {$topKategoriPinjam->nama_kategori} memiliki permintaan penggunaan tertinggi oleh mahasiswa.",
                'data_pendukung' => "Disarankan bagi Kepala Laboratorium untuk memprioritaskan jadwal pengecekan berkala pada kategori {$topKategoriPinjam->nama_kategori}.",
            ];
        }

        // 2. Perangkat yang memiliki riwayat kerusakan berulang / membutuhkan prioritas pemeliharaan
        $perangkatSeringRusak = Perangkat::with('kategori')
            ->has('pemeliharaan')
            ->withCount('pemeliharaan')
            ->orderByDesc('pemeliharaan_count')
            ->take(3)
            ->get();

        if ($perangkatSeringRusak->isNotEmpty()) {
            $listKode = $perangkatSeringRusak->map(fn($p) => "{$p->kode_inventaris} ({$p->pemeliharaan_count}x laporan)")->implode(', ');
            $insights[] = [
                'judul' => 'Perangkat dengan Riwayat Kerusakan & Prioritas Pemeliharaan',
                'kategori_badge' => 'Prioritas Teknis',
                'warna' => 'amber',
                'ikon' => 'wrench',
                'nilai_utama' => $perangkatSeringRusak->first()->kode_inventaris . ' — ' . $perangkatSeringRusak->first()->nama_perangkat,
                'alasan' => "Tercatat pada tabel pemeliharaan bahwa unit berikut memiliki riwayat gangguan teknis: {$listKode}.",
                'data_pendukung' => 'Informasi ini menjadi bahan evaluasi kelayakan teknis perangkat oleh Kepala Laboratorium bersama Petugas.',
            ];
        }

        // 3. Jumlah transaksi yang melewati batas pengembalian
        $lateCount = $daftarTerlambat->count();
        $insights[] = [
            'judul' => 'Evaluasi Kepatuhan & Transaksi Melewati Batas Pengembalian',
            'kategori_badge' => $lateCount > 0 ? 'Perlu Tindak Lanjut' : 'Terkendali',
            'warna' => $lateCount > 0 ? 'rose' : 'emerald',
            'ikon' => 'clock-alert',
            'nilai_utama' => "{$lateCount} Transaksi Aktif Terlambat",
            'alasan' => $lateCount > 0
                ? "Terdapat {$lateCount} transaksi berstatus Dipinjam yang melewati tanggal_rencana_kembali dibanding tanggal berjalan."
                : 'Seluruh transaksi peminjaman aktif masih berada dalam batas waktu rencana pengembalian.',
            'data_pendukung' => $lateCount > 0
                ? 'Peminjam terkait otomatis menerima pengingat melalui fitur pemberitahuan OAS.'
                : 'Tingkat kepatuhan pengembalian perangkat laboratorium berada dalam kondisi optimal.',
        ];

        // 4. Kategori perangkat dengan rasio ketersediaan rendah
        $lowAvail = $kategoriStats->filter(fn($k) => $k->total_unit > 0)
            ->sortBy(fn($k) => $k->unit_tersedia / max(1, $k->total_unit))
            ->first();

        if ($lowAvail) {
            $persen = round(($lowAvail->unit_tersedia / max(1, $lowAvail->total_unit)) * 100);
            $insights[] = [
                'judul' => 'Kategori Perangkat dengan Tingkat Ketersediaan Saat Ini Terendah',
                'kategori_badge' => 'Monitoring Stok',
                'warna' => 'purple',
                'ikon' => 'pie-chart',
                'nilai_utama' => "{$lowAvail->nama_kategori}: {$lowAvail->unit_tersedia} dari {$lowAvail->total_unit} unit tersedia ({$persen}%)",
                'alasan' => "Rasio unit berstatus Tersedia terhadap total unit fisik pada kategori {$lowAvail->nama_kategori} saat ini sebesar {$persen}%.",
                'data_pendukung' => 'Catatan: Informasi ini merupakan data pendukung evaluasi kapasitas, bukan keputusan pengadaan otomatis.',
            ];
        }

        return $insights;
    }

    /**
     * Halaman Monitoring Inventaris (Kepala Lab).
     */
    public function monitoringInventaris(Request $request)
    {
        return app(InventarisController::class)->index($request);
    }

    /**
     * Halaman Monitoring Transaksi (Kepala Lab).
     */
    public function monitoringTransaksi(Request $request)
    {
        return app(PeminjamanController::class)->index($request);
    }

    /**
     * Halaman Monitoring Kerusakan & Pemeliharaan (Kepala Lab).
     */
    public function monitoringPemeliharaan(Request $request)
    {
        return app(PemeliharaanController::class)->index($request);
    }

    /**
     * 10.6 Laporan Manajerial (7 Jenis Laporan + Filter + Cetak + Export PDF + Export CSV).
     */
    public function laporan(Request $request)
    {
        $data = $this->buildReportData($request);
        return view('mis.laporan', $data);
    }

    public function exportPdf(Request $request)
    {
        $data = $this->buildReportData($request);
        $data['tanggalCetak'] = Carbon::now();

        $pdf = Pdf::loadView('pdf.laporan_mis', $data)->setPaper('a4', 'landscape');
        $fileName = 'Laporan_MIS_' . Str::slug($data['judulLaporan'], '_') . '_' . Carbon::now()->format('Ymd_His') . '.pdf';

        return $pdf->download($fileName);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $data = $this->buildReportData($request);
        $fileName = 'Laporan_MIS_' . Str::slug($data['judulLaporan'], '_') . '_' . Carbon::now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [$data['judulLaporan'] . ' - SIMLAB FT UNY']);
            fputcsv($handle, ['Periode Laporan:', $data['periodeLabel'], 'Tanggal Pembuatan:', Carbon::now()->format('d/m/Y H:i')]);
            fputcsv($handle, []);
            fputcsv($handle, $data['headers']);

            foreach ($data['rows'] as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function buildReportData(Request $request): array
    {
        $jenis = $request->get('jenis', 'inventaris');
        $dari = $request->filled('dari') ? Carbon::parse($request->dari)->startOfDay() : Carbon::today()->subDays(60);
        $sampai = $request->filled('sampai') ? Carbon::parse($request->sampai)->endOfDay() : Carbon::today()->endOfDay();
        $kategoriId = $request->get('kategori');

        $daftarJenis = [
            'inventaris' => 'Laporan Inventaris Perangkat',
            'peminjaman' => 'Laporan Transaksi Peminjaman',
            'pengembalian' => 'Laporan Transaksi Pengembalian',
            'keterlambatan' => 'Laporan Keterlambatan Pengembalian',
            'kerusakan' => 'Laporan Kerusakan Perangkat',
            'pemeliharaan' => 'Laporan Pemeliharaan Perangkat',
            'penggunaan' => 'Laporan Penggunaan Perangkat',
        ];

        if (!array_key_exists($jenis, $daftarJenis)) {
            $jenis = 'inventaris';
        }

        $judulLaporan = $daftarJenis[$jenis];
        $periodeLabel = $jenis === 'inventaris'
            ? 'Status Inventaris Terkini per ' . Carbon::now()->format('d/m/Y')
            : $dari->format('d/m/Y') . ' s.d. ' . $sampai->format('d/m/Y');

        $headers = [];
        $rows = [];
        $ringkasan = [];

        switch ($jenis) {
            case 'inventaris':
                $q = Perangkat::with('kategori')->where('status_ketersediaan', '!=', 'nonaktif');
                if ($kategoriId) {
                    $q->where('id_kategori', $kategoriId);
                }
                if ($request->filled('status')) {
                    $q->where('status_ketersediaan', $request->status);
                }
                $items = $q->orderBy('kode_inventaris')->get();

                $headers = ['No', 'Kode Inventaris', 'Nama Perangkat', 'Kategori', 'Lokasi', 'Tahun', 'Kondisi', 'Status Ketersediaan'];
                foreach ($items as $i => $item) {
                    $rows[] = [
                        $i + 1,
                        $item->kode_inventaris,
                        $item->nama_perangkat,
                        $item->kategori->nama_kategori ?? '-',
                        $item->lokasi,
                        $item->tahun_pengadaan,
                        $item->kondisi_label,
                        $item->status_label,
                    ];
                }
                $ringkasan = [
                    'Total Unit Tercatat' => $items->count() . ' Unit',
                    'Unit Tersedia' => $items->where('status_ketersediaan', 'tersedia')->count() . ' Unit',
                    'Unit Dipinjam' => $items->where('status_ketersediaan', 'dipinjam')->count() . ' Unit',
                    'Unit Dalam Perbaikan' => $items->where('status_ketersediaan', 'dalam_perbaikan')->count() . ' Unit',
                ];
                break;

            case 'peminjaman':
                $q = Peminjaman::with(['peminjam', 'petugas', 'detailPeminjaman.perangkat'])
                    ->whereBetween('tanggal_pinjam', [$dari->toDateString(), $sampai->toDateString()]);
                if ($request->filled('status')) {
                    $q->where('status_peminjaman', $request->status);
                }
                $items = $q->orderByDesc('tanggal_pinjam')->get();

                $headers = ['No', 'Kode Peminjaman', 'Nama Peminjam', 'NIM/NIP', 'Daftar Perangkat', 'Tgl Pinjam', 'Rencana Kembali', 'Keperluan', 'Status'];
                foreach ($items as $i => $p) {
                    $alatStr = $p->detailPeminjaman->map(fn($d) => ($d->perangkat->kode_inventaris ?? '') . ' (' . ($d->perangkat->nama_perangkat ?? '') . ')')->implode('; ');
                    $rows[] = [
                        $i + 1,
                        $p->kode_peminjaman,
                        $p->peminjam->nama ?? '-',
                        $p->peminjam->nim_nip ?? '-',
                        $alatStr,
                        $p->tanggal_pinjam ? $p->tanggal_pinjam->format('d/m/Y') : '-',
                        $p->tanggal_rencana_kembali ? $p->tanggal_rencana_kembali->format('d/m/Y') : '-',
                        $p->keperluan,
                        $p->status_label,
                    ];
                }
                $ringkasan = [
                    'Total Transaksi' => $items->count() . ' Transaksi',
                    'Sedang Dipinjam' => $items->where('status_peminjaman', 'dipinjam')->count(),
                    'Selesai Dikembalikan' => $items->where('status_peminjaman', 'selesai')->count(),
                    'Menunggu / Ditolak' => $items->whereIn('status_peminjaman', ['menunggu_verifikasi', 'ditolak'])->count(),
                ];
                break;

            case 'pengembalian':
                $items = Pengembalian::with(['detailPeminjaman.peminjaman.peminjam', 'detailPeminjaman.perangkat.kategori', 'petugas'])
                    ->whereBetween('tanggal_kembali', [$dari->toDateString(), $sampai->toDateString()])
                    ->orderByDesc('tanggal_kembali')
                    ->get();

                $headers = ['No', 'Kode Pengembalian', 'Kode Peminjaman', 'Peminjam', 'Perangkat', 'Tgl Kembali Aktual', 'Kondisi Kembali', 'Keterlambatan', 'Pemeriksa'];
                foreach ($items as $i => $k) {
                    $p = $k->detailPeminjaman->peminjaman ?? null;
                    $pr = $k->detailPeminjaman->perangkat ?? null;
                    $rows[] = [
                        $i + 1,
                        $k->kode_pengembalian,
                        $p->kode_peminjaman ?? '-',
                        $p->peminjam->nama ?? '-',
                        ($pr->kode_inventaris ?? '-') . ' - ' . ($pr->nama_perangkat ?? '-'),
                        $k->tanggal_kembali ? $k->tanggal_kembali->format('d/m/Y') : '-',
                        $k->kondisi_kembali_label,
                        $k->keterlambatan_hari > 0 ? $k->keterlambatan_hari . ' Hari' : 'Tepat Waktu',
                        $k->petugas->nama ?? '-',
                    ];
                }
                $ringkasan = [
                    'Total Unit Dikembalikan' => $items->count() . ' Unit',
                    'Kondisi Baik' => $items->where('kondisi_kembali', 'baik')->count() . ' Unit',
                    'Kondisi Rusak' => $items->whereIn('kondisi_kembali', ['rusak_ringan', 'rusak_berat'])->count() . ' Unit',
                    'Dikembalikan Terlambat' => $items->where('keterlambatan_hari', '>', 0)->count() . ' Unit',
                ];
                break;

            case 'keterlambatan':
                // Gabungan transaksi aktif yang terlambat saat ini & pengembalian historis yang terlambat
                $aktifTerlambat = Peminjaman::with(['peminjam', 'detailPeminjaman.perangkat'])
                    ->where('status_peminjaman', 'dipinjam')
                    ->whereDate('tanggal_rencana_kembali', '<', Carbon::today())
                    ->get();

                $historisTerlambat = Pengembalian::with(['detailPeminjaman.peminjaman.peminjam', 'detailPeminjaman.perangkat'])
                    ->where('keterlambatan_hari', '>', 0)
                    ->whereBetween('tanggal_kembali', [$dari->toDateString(), $sampai->toDateString()])
                    ->get();

                $headers = ['No', 'Kode Transaksi', 'Nama Peminjam', 'NIM/NIP', 'Perangkat', 'Rencana Kembali', 'Tgl Kembali / Status', 'Durasi Terlambat'];
                $no = 1;
                foreach ($aktifTerlambat as $p) {
                    $alatStr = $p->detailPeminjaman->where('status_item', 'dipinjam')->map(fn($d) => $d->perangkat->kode_inventaris ?? '')->implode(', ');
                    $rows[] = [
                        $no++,
                        $p->kode_peminjaman,
                        $p->peminjam->nama ?? '-',
                        $p->peminjam->nim_nip ?? '-',
                        $alatStr,
                        $p->tanggal_rencana_kembali->format('d/m/Y'),
                        'Belum Dikembalikan (Aktif)',
                        $p->hari_terlambat_berjalan . ' Hari (Berjalan)',
                    ];
                }
                foreach ($historisTerlambat as $k) {
                    $p = $k->detailPeminjaman->peminjaman ?? null;
                    $pr = $k->detailPeminjaman->perangkat ?? null;
                    $rows[] = [
                        $no++,
                        $p->kode_peminjaman ?? '-',
                        $p->peminjam->nama ?? '-',
                        $p->peminjam->nim_nip ?? '-',
                        ($pr->kode_inventaris ?? '') . ' - ' . ($pr->nama_perangkat ?? ''),
                        $p && $p->tanggal_rencana_kembali ? $p->tanggal_rencana_kembali->format('d/m/Y') : '-',
                        'Sudah Kembali (' . ($k->tanggal_kembali ? $k->tanggal_kembali->format('d/m/Y') : '-') . ')',
                        $k->keterlambatan_hari . ' Hari',
                    ];
                }
                $ringkasan = [
                    'Total Kasus Keterlambatan' => count($rows) . ' Kasus',
                    'Masih Aktif (Belum Kembali)' => $aktifTerlambat->count() . ' Transaksi',
                    'Sudah Dikembalikan Terlambat' => $historisTerlambat->count() . ' Item',
                ];
                break;

            case 'kerusakan':
                $items = Perangkat::with(['kategori', 'pemeliharaan'])
                    ->whereIn('kondisi', ['rusak_ringan', 'rusak_berat'])
                    ->orderBy('kode_inventaris')
                    ->get();

                $headers = ['No', 'Kode Inventaris', 'Nama Perangkat', 'Kategori', 'Lokasi', 'Tingkat Kerusakan', 'Status Ketersediaan', 'Total Riwayat Perbaikan'];
                foreach ($items as $i => $pr) {
                    $rows[] = [
                        $i + 1,
                        $pr->kode_inventaris,
                        $pr->nama_perangkat,
                        $pr->kategori->nama_kategori ?? '-',
                        $pr->lokasi,
                        $pr->kondisi_label,
                        $pr->status_label,
                        $pr->pemeliharaan->count() . ' Kali',
                    ];
                }
                $ringkasan = [
                    'Total Perangkat Rusak Saat Ini' => $items->count() . ' Unit',
                    'Rusak Ringan' => $items->where('kondisi', 'rusak_ringan')->count() . ' Unit',
                    'Rusak Berat' => $items->where('kondisi', 'rusak_berat')->count() . ' Unit',
                ];
                break;

            case 'pemeliharaan':
                $items = Pemeliharaan::with(['perangkat.kategori', 'petugas'])
                    ->whereBetween('tanggal_pemeriksaan', [$dari->toDateString(), $sampai->toDateString()])
                    ->orderByDesc('tanggal_pemeriksaan')
                    ->get();

                $headers = ['No', 'Kode Pemeliharaan', 'Kode Inventaris', 'Nama Perangkat', 'Tgl Pemeriksaan', 'Deskripsi Kerusakan', 'Tindakan Perbaikan', 'Status', 'Hasil Akhir'];
                foreach ($items as $i => $m) {
                    $rows[] = [
                        $i + 1,
                        $m->kode_pemeliharaan,
                        $m->perangkat->kode_inventaris ?? '-',
                        $m->perangkat->nama_perangkat ?? '-',
                        $m->tanggal_pemeriksaan ? $m->tanggal_pemeriksaan->format('d/m/Y') : '-',
                        $m->deskripsi_kerusakan,
                        $m->tindakan_perbaikan ?: '-',
                        $m->status_label,
                        $m->hasil_akhir_label,
                    ];
                }
                $ringkasan = [
                    'Total Kegiatan Pemeliharaan' => $items->count() . ' Kegiatan',
                    'Menunggu Penanganan' => $items->where('status_pemeliharaan', 'menunggu_penanganan')->count(),
                    'Dalam Proses' => $items->where('status_pemeliharaan', 'dalam_proses')->count(),
                    'Selesai Diperbaiki' => $items->where('status_pemeliharaan', 'selesai')->count(),
                ];
                break;

            case 'penggunaan':
                $q = Perangkat::with('kategori')
                    ->withCount(['detailPeminjaman as frekuensi_pinjam' => function ($sub) use ($dari, $sampai) {
                        $sub->whereHas('peminjaman', function ($p) use ($dari, $sampai) {
                            $p->whereBetween('tanggal_pinjam', [$dari->toDateString(), $sampai->toDateString()]);
                        });
                    }]);
                if ($kategoriId) {
                    $q->where('id_kategori', $kategoriId);
                }
                $items = $q->orderByDesc('frekuensi_pinjam')->orderBy('kode_inventaris')->take(50)->get();

                $headers = ['No', 'Kode Inventaris', 'Nama Perangkat', 'Kategori', 'Lokasi', 'Frekuensi Dipinjam', 'Kondisi Saat Ini', 'Status Saat Ini'];
                foreach ($items as $i => $pr) {
                    $rows[] = [
                        $i + 1,
                        $pr->kode_inventaris,
                        $pr->nama_perangkat,
                        $pr->kategori->nama_kategori ?? '-',
                        $pr->lokasi,
                        $pr->frekuensi_pinjam . ' Kali',
                        $pr->kondisi_label,
                        $pr->status_label,
                    ];
                }
                $ringkasan = [
                    'Unit Dianalisis' => $items->count() . ' Unit',
                    'Total Frekuensi Penggunaan' => $items->sum('frekuensi_pinjam') . ' Peminjaman',
                    'Perangkat Terpopuler' => ($items->first()->kode_inventaris ?? '-') . ' (' . ($items->first()->frekuensi_pinjam ?? 0) . 'x)',
                ];
                break;
        }

        $kategoriList = KategoriPerangkat::orderBy('nama_kategori')->get();

        return [
            'jenis' => $jenis,
            'daftarJenis' => $daftarJenis,
            'judulLaporan' => $judulLaporan,
            'periodeLabel' => $periodeLabel,
            'dari' => $dari->format('Y-m-d'),
            'sampai' => $sampai->format('Y-m-d'),
            'kategoriId' => $kategoriId,
            'kategoriList' => $kategoriList,
            'headers' => $headers,
            'rows' => $rows,
            'ringkasan' => $ringkasan,
        ];
    }
}
