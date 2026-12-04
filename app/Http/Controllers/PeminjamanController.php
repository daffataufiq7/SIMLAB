<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\KategoriPerangkat;
use App\Models\Perangkat;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Services\OasDocumentService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /**
     * Daftar seluruh transaksi peminjaman (Petugas).
     */
    public function index(Request $request)
    {
        $totalTransaksi = Peminjaman::count();
        $menungguCount = Peminjaman::where('status_peminjaman', 'menunggu_verifikasi')->count();
        $dipinjamCount = Peminjaman::where('status_peminjaman', 'dipinjam')->count();
        $selesaiCount = Peminjaman::where('status_peminjaman', 'selesai')->count();
        $terlambatCount = Peminjaman::where('status_peminjaman', 'dipinjam')
            ->whereDate('tanggal_rencana_kembali', '<', Carbon::today())
            ->count();

        $query = Peminjaman::with(['peminjam', 'petugas', 'detailPeminjaman.perangkat']);

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_peminjaman', 'like', "%{$q}%")
                    ->orWhere('keperluan', 'like', "%{$q}%")
                    ->orWhereHas('peminjam', function ($u) use ($q) {
                        $u->where('nama', 'like', "%{$q}%")->orWhere('nim_nip', 'like', "%{$q}%");
                    })
                    ->orWhereHas('detailPeminjaman.perangkat', function ($p) use ($q) {
                        $p->where('kode_inventaris', 'like', "%{$q}%")->orWhere('nama_perangkat', 'like', "%{$q}%");
                    });
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'terlambat') {
                $query->where('status_peminjaman', 'dipinjam')
                      ->whereDate('tanggal_rencana_kembali', '<', Carbon::today());
            } else {
                $query->where('status_peminjaman', $request->status);
            }
        }

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->sampai);
        }

        $peminjamanList = $query->latest('id_peminjaman')->paginate(12)->withQueryString();

        return view('tps.peminjaman.index', compact(
            'peminjamanList',
            'totalTransaksi',
            'menungguCount',
            'dipinjamCount',
            'selesaiCount',
            'terlambatCount'
        ));
    }

    /**
     * Halaman Verifikasi Pengajuan Peminjaman (Petugas).
     */
    public function verifikasiList(Request $request)
    {
        $menungguCount = Peminjaman::where('status_peminjaman', 'menunggu_verifikasi')->count();
        $disetujuiCount = Peminjaman::whereIn('status_peminjaman', ['dipinjam', 'selesai'])->count();
        $ditolakCount = Peminjaman::where('status_peminjaman', 'ditolak')->count();
        $totalBulanIni = Peminjaman::whereMonth('tanggal_pengajuan', Carbon::now()->month)
            ->whereYear('tanggal_pengajuan', Carbon::now()->year)
            ->count();

        $query = Peminjaman::with(['peminjam', 'petugas', 'detailPeminjaman.perangkat.kategori']);

        $statusFilter = $request->get('status', 'menunggu_verifikasi');
        if ($statusFilter !== 'semua') {
            $query->where('status_peminjaman', $statusFilter);
        }

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_peminjaman', 'like', "%{$q}%")
                    ->orWhere('keperluan', 'like', "%{$q}%")
                    ->orWhereHas('peminjam', function ($u) use ($q) {
                        $u->where('nama', 'like', "%{$q}%")->orWhere('nim_nip', 'like', "%{$q}%");
                    });
            });
        }

        $pengajuanList = $query->orderByRaw("CASE status_peminjaman WHEN 'menunggu_verifikasi' THEN 1 WHEN 'dipinjam' THEN 2 WHEN 'selesai' THEN 3 WHEN 'ditolak' THEN 4 ELSE 5 END")
            ->latest('id_peminjaman')
            ->paginate(10)
            ->withQueryString();

        return view('tps.peminjaman.verifikasi', compact(
            'pengajuanList',
            'statusFilter',
            'menungguCount',
            'disetujuiCount',
            'ditolakCount',
            'totalBulanIni'
        ));
    }

    /**
     * Transaksi Aktif & Pengajuan Milik Mahasiswa Sendiri.
     */
    public function transaksiSaya(Request $request)
    {
        $user = Auth::user();
        $query = Peminjaman::with(['petugas', 'detailPeminjaman.perangkat.kategori', 'detailPeminjaman.pengembalian', 'dokumen'])
            ->where('id_user', $user->id_user);

        if ($request->filled('status')) {
            $query->where('status_peminjaman', $request->status);
        }

        $peminjamanList = $query->latest('id_peminjaman')->paginate(10)->withQueryString();

        return view('tps.peminjaman.mahasiswa_list', [
            'peminjamanList' => $peminjamanList,
            'judulHalaman' => 'Transaksi Peminjaman Saya',
            'subJudul' => 'Pantau status pengajuan, peminjaman aktif, dan unduh bukti peminjaman resmi dari OAS.',
            'mode' => 'aktif',
        ]);
    }

    /**
     * Riwayat Peminjaman Mahasiswa Sendiri.
     */
    public function riwayatMahasiswa(Request $request)
    {
        $user = Auth::user();
        $query = Peminjaman::with(['petugas', 'detailPeminjaman.perangkat.kategori', 'detailPeminjaman.pengembalian', 'dokumen'])
            ->where('id_user', $user->id_user);

        if ($request->filled('status')) {
            $query->where('status_peminjaman', $request->status);
        }

        $peminjamanList = $query->latest('id_peminjaman')->paginate(10)->withQueryString();

        return view('tps.peminjaman.mahasiswa_list', [
            'peminjamanList' => $peminjamanList,
            'judulHalaman' => 'Riwayat Peminjaman Perangkat',
            'subJudul' => 'Arsip seluruh riwayat pengajuan, peminjaman selesai, dan bukti pengembalian perangkat laboratorium.',
            'mode' => 'riwayat',
        ]);
    }

    /**
     * Form Pengajuan Peminjaman (Mahasiswa atau Input Langsung oleh Petugas).
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        $perangkatTersedia = Perangkat::with('kategori')
            ->where('status_ketersediaan', 'tersedia')
            ->where('kondisi', 'baik')
            ->orderBy('id_kategori')
            ->orderBy('kode_inventaris')
            ->get();

        $kategoriList = KategoriPerangkat::orderBy('nama_kategori')->get();
        $preselectedId = $request->get('perangkat_id');

        $daftarMahasiswa = [];
        if ($user->role === 'petugas') {
            $daftarMahasiswa = User::where('role', 'mahasiswa')
                ->where('status_akun', 'aktif')
                ->orderBy('nama')
                ->get();
        }

        return view('tps.peminjaman.create', compact(
            'user',
            'perangkatTersedia',
            'kategoriList',
            'preselectedId',
            'daftarMahasiswa'
        ));
    }

    /**
     * Simpan Pengajuan Peminjaman ke tabel peminjaman & detail_peminjaman.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'tanggal_pinjam' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_rencana_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'keperluan' => ['required', 'string', 'max:255'],
            'catatan_peminjam' => ['nullable', 'string', 'max:500'],
            'perangkat_ids' => ['required', 'array', 'min:1'],
            'perangkat_ids.*' => ['required', 'integer', 'distinct', 'exists:perangkat,id_perangkat'],
        ];

        if ($user->role === 'petugas') {
            $rules['id_user_peminjam'] = ['required', 'exists:users,id_user'];
            $rules['langsung_setujui'] = ['nullable', 'boolean'];
        }

        $validated = $request->validate($rules, [
            'tanggal_pinjam.after_or_equal' => 'Tanggal peminjaman tidak boleh di masa lalu.',
            'tanggal_rencana_kembali.after_or_equal' => 'Tanggal rencana pengembalian tidak boleh lebih awal dari tanggal peminjaman.',
            'perangkat_ids.required' => 'Pilih minimal satu unit perangkat fisik yang akan dipinjam.',
            'perangkat_ids.*.distinct' => 'Satu unit perangkat fisik tidak boleh dipilih dua kali dalam satu transaksi.',
        ]);

        $idPeminjam = $user->role === 'petugas' ? (int) $validated['id_user_peminjam'] : $user->id_user;
        $langsungSetujui = $user->role === 'petugas' && $request->boolean('langsung_setujui');

        try {
            $peminjaman = DB::transaction(function () use ($validated, $idPeminjam, $user, $langsungSetujui) {
                $perangkatUnits = Perangkat::whereIn('id_perangkat', $validated['perangkat_ids'])
                    ->lockForUpdate()
                    ->get();

                if ($perangkatUnits->count() !== count($validated['perangkat_ids'])) {
                    throw new \RuntimeException('Sebagian perangkat yang dipilih tidak ditemukan.');
                }

                foreach ($perangkatUnits as $unit) {
                    if ($unit->status_ketersediaan !== 'tersedia') {
                        throw new \RuntimeException("Perangkat {$unit->kode_inventaris} ({$unit->nama_perangkat}) saat ini tidak tersedia (Status: {$unit->status_label}).");
                    }
                    if ($unit->kondisi !== 'baik') {
                        throw new \RuntimeException("Perangkat {$unit->kode_inventaris} ({$unit->nama_perangkat}) sedang dalam kondisi {$unit->kondisi_label} dan tidak dapat dipinjam.");
                    }
                }

                $nextNum = (Peminjaman::max('id_peminjaman') ?? 0) + 1;
                $kodePeminjaman = sprintf('PJ-%s-%04d', Carbon::now()->format('Ymd'), $nextNum);

                // Perangkat tidak langsung berubah menjadi Dipinjam ketika pengajuan masih menunggu verifikasi
                $statusAwal = $langsungSetujui ? 'dipinjam' : 'menunggu_verifikasi';

                $peminjaman = Peminjaman::create([
                    'kode_peminjaman' => $kodePeminjaman,
                    'id_user' => $idPeminjam,
                    'id_petugas' => $langsungSetujui ? $user->id_user : null,
                    'tanggal_pengajuan' => Carbon::today(),
                    'tanggal_pinjam' => $validated['tanggal_pinjam'],
                    'tanggal_rencana_kembali' => $validated['tanggal_rencana_kembali'],
                    'keperluan' => $validated['keperluan'],
                    'catatan_peminjam' => $validated['catatan_peminjam'] ?? null,
                    'catatan_petugas' => $langsungSetujui ? 'Dicatat dan diverifikasi langsung oleh petugas laboratorium.' : null,
                    'status_peminjaman' => $statusAwal,
                    'waktu_verifikasi' => $langsungSetujui ? Carbon::now() : null,
                ]);

                foreach ($perangkatUnits as $unit) {
                    DetailPeminjaman::create([
                        'id_peminjaman' => $peminjaman->id_peminjaman,
                        'id_perangkat' => $unit->id_perangkat,
                        'kondisi_awal' => $unit->kondisi,
                        'status_item' => $langsungSetujui ? 'dipinjam' : 'menunggu',
                    ]);

                    if ($langsungSetujui) {
                        $unit->update(['status_ketersediaan' => 'dipinjam']);
                    }
                }

                if ($langsungSetujui) {
                    OasDocumentService::generateBuktiPeminjaman($peminjaman, $user->id_user);
                }

                return $peminjaman;
            });
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        if ($langsungSetujui) {
            return redirect()->route('peminjaman.show', $peminjaman->id_peminjaman)
                ->with('success', "Transaksi peminjaman {$peminjaman->kode_peminjaman} berhasil dicatat, status perangkat menjadi Dipinjam, dan dokumen Bukti Peminjaman OAS telah dibuat.");
        }

        return redirect()->route('peminjaman.show', $peminjaman->id_peminjaman)
            ->with('success', "Pengajuan peminjaman {$peminjaman->kode_peminjaman} berhasil disimpan dengan status Menunggu Verifikasi Petugas.");
    }

    /**
     * Detail Transaksi Peminjaman.
     */
    public function show($id)
    {
        $user = Auth::user();
        $peminjaman = Peminjaman::with([
            'peminjam',
            'petugas',
            'detailPeminjaman.perangkat.kategori',
            'detailPeminjaman.pengembalian.petugas',
            'dokumen',
        ])->findOrFail($id);

        // Mahasiswa hanya dapat mengakses transaksi miliknya sendiri
        if ($user->role === 'mahasiswa' && $peminjaman->id_user !== $user->id_user) {
            abort(403, 'Anda hanya diizinkan mengakses data transaksi peminjaman milik Anda sendiri.');
        }

        return view('tps.peminjaman.show', compact('peminjaman'));
    }

    /**
     * Form Edit / Update Transaksi Peminjaman (TPS Update Transaksi).
     */
    public function edit($id)
    {
        $user = Auth::user();
        $peminjaman = Peminjaman::with([
            'peminjam',
            'petugas',
            'detailPeminjaman.perangkat.kategori',
        ])->findOrFail($id);

        // Mahasiswa hanya dapat mengedit transaksi miliknya yang masih berstatus menunggu_verifikasi
        if ($user->role === 'mahasiswa') {
            if ($peminjaman->id_user !== $user->id_user) {
                abort(403, 'Anda hanya dapat mengakses transaksi peminjaman milik Anda sendiri.');
            }
            if ($peminjaman->status_peminjaman !== 'menunggu_verifikasi') {
                return redirect()->route('peminjaman.show', $peminjaman->id_peminjaman)
                    ->with('error', 'Transaksi yang telah diverifikasi atau selesai tidak dapat diubah oleh mahasiswa.');
            }
        }

        // Ambil unit yang sedang dipinjam pada transaksi ini
        $currentPerangkatIds = $peminjaman->detailPeminjaman->pluck('id_perangkat')->all();

        // Ambil semua perangkat yang tersedia ditambah perangkat yang ada di transaksi ini
        $perangkatTersedia = Perangkat::with('kategori')
            ->where(function ($q) use ($currentPerangkatIds) {
                $q->where('status_ketersediaan', 'tersedia')
                  ->orWhereIn('id_perangkat', $currentPerangkatIds);
            })
            ->where('kondisi', 'baik')
            ->orderBy('id_kategori')
            ->orderBy('kode_inventaris')
            ->get();

        $kategoriList = KategoriPerangkat::orderBy('nama_kategori')->get();

        $daftarMahasiswa = [];
        if ($user->role === 'petugas') {
            $daftarMahasiswa = User::where('role', 'mahasiswa')
                ->where('status_akun', 'aktif')
                ->orderBy('nama')
                ->get();
        }

        return view('tps.peminjaman.edit', compact(
            'peminjaman',
            'user',
            'perangkatTersedia',
            'currentPerangkatIds',
            'kategoriList',
            'daftarMahasiswa'
        ));
    }

    /**
     * Proses Update Transaksi Peminjaman (TPS Update Transaksi).
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();

        $peminjaman = Peminjaman::with('detailPeminjaman.perangkat')->findOrFail($id);

        if ($user->role === 'mahasiswa') {
            if ($peminjaman->id_user !== $user->id_user) {
                abort(403, 'Akses ditolak.');
            }
            if ($peminjaman->status_peminjaman !== 'menunggu_verifikasi') {
                return redirect()->route('peminjaman.show', $peminjaman->id_peminjaman)
                    ->with('error', 'Transaksi yang telah diverifikasi atau selesai tidak dapat diubah oleh mahasiswa.');
            }
        }

        $rules = [
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_rencana_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'keperluan' => ['required', 'string', 'max:255'],
            'catatan_peminjam' => ['nullable', 'string', 'max:500'],
        ];

        // Jika transaksi masih menunggu_verifikasi, boleh mengubah pilihan unit perangkat
        if ($peminjaman->status_peminjaman === 'menunggu_verifikasi') {
            $rules['perangkat_ids'] = ['required', 'array', 'min:1'];
            $rules['perangkat_ids.*'] = ['required', 'integer', 'distinct', 'exists:perangkat,id_perangkat'];
            if ($user->role === 'petugas') {
                $rules['id_user_peminjam'] = ['required', 'exists:users,id_user'];
            }
        }

        if ($user->role === 'petugas') {
            $rules['catatan_petugas'] = ['nullable', 'string', 'max:500'];
            $rules['status_peminjaman'] = ['nullable', 'in:menunggu_verifikasi,dipinjam,ditolak,selesai'];
        }

        $validated = $request->validate($rules, [
            'tanggal_rencana_kembali.after_or_equal' => 'Tanggal rencana pengembalian tidak boleh lebih awal dari tanggal peminjaman.',
            'perangkat_ids.required' => 'Pilih minimal satu unit perangkat fisik yang akan dipinjam.',
            'perangkat_ids.*.distinct' => 'Satu unit perangkat fisik tidak boleh dipilih dua kali.',
        ]);

        try {
            DB::transaction(function () use ($peminjaman, $validated, $user) {
                $peminjamanLocked = Peminjaman::with('detailPeminjaman')->lockForUpdate()->findOrFail($peminjaman->id_peminjaman);
                $oldStatus = $peminjamanLocked->status_peminjaman;

                $updateData = [
                    'tanggal_pinjam' => $validated['tanggal_pinjam'],
                    'tanggal_rencana_kembali' => $validated['tanggal_rencana_kembali'],
                    'keperluan' => $validated['keperluan'],
                    'catatan_peminjam' => $validated['catatan_peminjam'] ?? null,
                ];

                if ($user->role === 'petugas') {
                    if (isset($validated['id_user_peminjam']) && $oldStatus === 'menunggu_verifikasi') {
                        $updateData['id_user'] = (int) $validated['id_user_peminjam'];
                    }
                    if (array_key_exists('catatan_petugas', $validated)) {
                        $updateData['catatan_petugas'] = $validated['catatan_petugas'];
                    }
                }

                // 1. Sinkronkan daftar unit perangkat terlebih dahulu jika masih menunggu_verifikasi
                if ($oldStatus === 'menunggu_verifikasi' && isset($validated['perangkat_ids'])) {
                    DetailPeminjaman::where('id_peminjaman', $peminjamanLocked->id_peminjaman)
                        ->whereNotIn('id_perangkat', $validated['perangkat_ids'])
                        ->delete();

                    $existingPerangkatIds = DetailPeminjaman::where('id_peminjaman', $peminjamanLocked->id_peminjaman)
                        ->pluck('id_perangkat')
                        ->map(fn($pid) => (int) $pid)
                        ->all();

                    $newIds = array_values(array_diff(array_map('intval', $validated['perangkat_ids']), $existingPerangkatIds));
                    if (!empty($newIds)) {
                        $newUnits = Perangkat::whereIn('id_perangkat', $newIds)->lockForUpdate()->get();
                        foreach ($newUnits as $unit) {
                            if ($unit->status_ketersediaan !== 'tersedia' || $unit->kondisi !== 'baik') {
                                throw new \RuntimeException("Perangkat {$unit->kode_inventaris} ({$unit->nama_perangkat}) tidak tersedia atau kondisi tidak baik.");
                            }
                            DetailPeminjaman::create([
                                'id_peminjaman' => $peminjamanLocked->id_peminjaman,
                                'id_perangkat' => $unit->id_perangkat,
                                'kondisi_awal' => $unit->kondisi,
                                'status_item' => 'menunggu',
                            ]);
                        }
                    }

                    $peminjamanLocked->load('detailPeminjaman');
                }

                // 2. Proses transisi status oleh petugas (jika diubah)
                $shouldGenerateOas = false;
                if ($user->role === 'petugas' && !empty($validated['status_peminjaman'])) {
                    $newStatus = $validated['status_peminjaman'];

                    if ($oldStatus === 'menunggu_verifikasi' && $newStatus === 'dipinjam') {
                        $unitIds = $peminjamanLocked->detailPeminjaman->pluck('id_perangkat')->all();
                        $units = Perangkat::whereIn('id_perangkat', $unitIds)->lockForUpdate()->get()->keyBy('id_perangkat');

                        foreach ($peminjamanLocked->detailPeminjaman as $det) {
                            $unit = $units->get($det->id_perangkat);
                            if (!$unit || $unit->status_ketersediaan !== 'tersedia' || $unit->kondisi !== 'baik') {
                                $label = $unit ? "{$unit->kode_inventaris} ({$unit->nama_perangkat})" : "#{$det->id_perangkat}";
                                throw new \RuntimeException("Perangkat {$label} sudah tidak tersedia untuk dipinjam.");
                            }
                            $det->update(['status_item' => 'dipinjam']);
                            $unit->update(['status_ketersediaan' => 'dipinjam']);
                        }

                        $updateData['id_petugas'] = $user->id_user;
                        $updateData['waktu_verifikasi'] = Carbon::now();
                        $shouldGenerateOas = true;
                    } elseif ($newStatus === 'ditolak' && $oldStatus !== 'ditolak') {
                        if ($oldStatus === 'selesai') {
                            throw new \RuntimeException('Transaksi yang sudah selesai tidak dapat diubah menjadi Ditolak.');
                        }
                        foreach ($peminjamanLocked->detailPeminjaman as $det) {
                            if ($det->status_item === 'dipinjam') {
                                Perangkat::where('id_perangkat', $det->id_perangkat)->update(['status_ketersediaan' => 'tersedia']);
                            }
                            $det->update(['status_item' => 'ditolak']);
                        }
                        $updateData['id_petugas'] = $user->id_user;
                        $updateData['waktu_verifikasi'] = Carbon::now();
                    } elseif ($newStatus === 'selesai' && $oldStatus !== 'selesai') {
                        $belumKembali = DetailPeminjaman::where('id_peminjaman', $peminjamanLocked->id_peminjaman)
                            ->where('status_item', 'dipinjam')
                            ->count();
                        if ($belumKembali > 0 || $oldStatus === 'menunggu_verifikasi') {
                            throw new \RuntimeException('Untuk menyelesaikan peminjaman, silakan catat pengembalian unit melalui menu Pengembalian Perangkat.');
                        }
                    }

                    $updateData['status_peminjaman'] = $newStatus;
                }

                // 3. Simpan perubahan utama transaksi sebelum membuat PDF OAS
                $peminjamanLocked->update($updateData);

                if ($shouldGenerateOas) {
                    OasDocumentService::generateBuktiPeminjaman($peminjamanLocked->fresh(), $user->id_user);
                }
            });

            return redirect()->route('peminjaman.show', $peminjaman->id_peminjaman)
                ->with('success', "Transaksi peminjaman {$peminjaman->kode_peminjaman} berhasil diperbarui.");
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Petugas menyetujui pengajuan peminjaman.
     */
    public function approve(Request $request, $id)
    {
        $petugas = Auth::user();

        $request->validate([
            'catatan_petugas' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $peminjaman = DB::transaction(function () use ($id, $petugas, $request) {
                $peminjaman = Peminjaman::with('detailPeminjaman')
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($peminjaman->status_peminjaman !== 'menunggu_verifikasi') {
                    throw new \RuntimeException('Pengajuan ini sudah diverifikasi sebelumnya.');
                }

                $perangkatIds = $peminjaman->detailPeminjaman->pluck('id_perangkat')->all();
                $units = Perangkat::whereIn('id_perangkat', $perangkatIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id_perangkat');

                // Validasi ulang ketersediaan seluruh perangkat
                foreach ($peminjaman->detailPeminjaman as $detail) {
                    $unit = $units->get($detail->id_perangkat);
                    if (!$unit || $unit->status_ketersediaan !== 'tersedia') {
                        throw new \RuntimeException(
                            "Verifikasi gagal: Perangkat " . ($unit->kode_inventaris ?? '#') . " (" . ($unit->nama_perangkat ?? '-') . ") saat ini sedang tidak tersedia (Status: " . ($unit->status_label ?? '-') . "). Cegah dua transaksi aktif menggunakan perangkat fisik yang sama."
                        );
                    }
                }

                // Perbarui status transaksi & perangkat
                $peminjaman->update([
                    'id_petugas' => $petugas->id_user,
                    'status_peminjaman' => 'dipinjam',
                    'catatan_petugas' => $request->input('catatan_petugas') ?: 'Pengajuan disetujui dan perangkat diserahkan dalam kondisi baik.',
                    'waktu_verifikasi' => Carbon::now(),
                ]);

                foreach ($peminjaman->detailPeminjaman as $detail) {
                    $detail->update(['status_item' => 'dipinjam']);
                    $units->get($detail->id_perangkat)->update(['status_ketersediaan' => 'dipinjam']);
                }

                // Buat dokumen bukti peminjaman otomatis pada OAS
                OasDocumentService::generateBuktiPeminjaman($peminjaman, $petugas->id_user);

                return $peminjaman;
            });
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('peminjaman.show', $peminjaman->id_peminjaman)
            ->with('success', "Pengajuan {$peminjaman->kode_peminjaman} disetujui! Status perangkat telah diperbarui menjadi Dipinjam dan Bukti Peminjaman PDF otomatis tersimpan di OAS.");
    }

    /**
     * Petugas menolak pengajuan peminjaman.
     */
    public function reject(Request $request, $id)
    {
        $petugas = Auth::user();

        $request->validate([
            'catatan_petugas' => ['required', 'string', 'max:500'],
        ], [
            'catatan_petugas.required' => 'Alasan penolakan wajib diisi agar mahasiswa mengetahui penyebab penolakan.',
        ]);

        try {
            $peminjaman = DB::transaction(function () use ($id, $petugas, $request) {
                $peminjaman = Peminjaman::with('detailPeminjaman')
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($peminjaman->status_peminjaman !== 'menunggu_verifikasi') {
                    throw new \RuntimeException('Hanya pengajuan berstatus Menunggu Verifikasi yang dapat ditolak.');
                }

                // Jika pengajuan ditolak, status transaksi menjadi Ditolak dan perangkat TIDAK berubah menjadi Dipinjam
                $peminjaman->update([
                    'id_petugas' => $petugas->id_user,
                    'status_peminjaman' => 'ditolak',
                    'catatan_petugas' => $request->input('catatan_petugas'),
                    'waktu_verifikasi' => Carbon::now(),
                ]);

                foreach ($peminjaman->detailPeminjaman as $detail) {
                    $detail->update(['status_item' => 'ditolak']);
                }

                return $peminjaman;
            });
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('peminjaman.show', $peminjaman->id_peminjaman)
            ->with('success', "Pengajuan {$peminjaman->kode_peminjaman} telah ditolak. Status perangkat tetap terjaga dan tidak berubah menjadi Dipinjam.");
    }
}
