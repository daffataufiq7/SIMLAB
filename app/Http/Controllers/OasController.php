<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Peminjaman;
use App\Models\Pemeliharaan;
use App\Services\OasDocumentService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OasController extends Controller
{
    public function index(Request $request)
    {
        $daftarKategori = Dokumen::daftarKategori();

        $countsByKategori = [
            'semua' => Dokumen::count(),
        ];
        foreach (array_keys($daftarKategori) as $katKey) {
            $countsByKategori[$katKey] = Dokumen::where('kategori_dokumen', $katKey)->count();
        }

        $query = Dokumen::with(['pengunggah', 'peminjaman.peminjam', 'pemeliharaan.perangkat']);

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('judul_dokumen', 'like', "%{$q}%")
                    ->orWhere('kode_dokumen', 'like', "%{$q}%")
                    ->orWhere('nama_file', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kategori') && $request->kategori !== 'semua') {
            $query->where('kategori_dokumen', $request->kategori);
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_dokumen', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_dokumen', '<=', $request->tanggal_sampai);
        }

        $dokumenList = $query->latest('id_dokumen')->paginate(10)->withQueryString();
        $peminjamanList = Peminjaman::with('peminjam')->latest('id_peminjaman')->take(25)->get();

        return view('oas.index', compact(
            'dokumenList',
            'daftarKategori',
            'countsByKategori',
            'peminjamanList'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if (!in_array($user->role, ['petugas', 'admin'], true)) {
            abort(403, 'Hanya Petugas Laboratorium atau Admin yang dapat mengunggah dokumen administrasi.');
        }

        $validated = $request->validate([
            'judul_dokumen' => ['required', 'string', 'max:200'],
            'kategori_dokumen' => ['required', Rule::in(array_keys(Dokumen::daftarKategori()))],
            'id_peminjaman' => ['nullable', 'exists:peminjaman,id_peminjaman'],
            'tanggal_dokumen' => ['required', 'date'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'file_dokumen' => ['required', 'file', 'mimes:pdf,docx,xlsx,jpg,jpeg,png', 'max:5120'],
        ], [
            'file_dokumen.mimes' => 'Format file harus PDF, DOCX, XLSX, JPG, atau PNG.',
            'file_dokumen.max' => 'Ukuran file maksimal adalah 5 MB.',
        ]);

        $file = $request->file('file_dokumen');
        $ext = strtoupper($file->getClientOriginalExtension());
        $safeBase = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $fileName = $safeBase . '_' . time() . '.' . strtolower($ext);
        $relativePath = 'dokumen_oas/' . $fileName;

        Storage::disk('local')->put($relativePath, file_get_contents($file->getRealPath()));

        $nextNum = (Dokumen::max('id_dokumen') ?? 0) + 1;
        $kodeDokumen = sprintf('DOC-OAS-%s-%03d', Carbon::now()->format('Ym'), $nextNum);

        $dokumen = Dokumen::create([
            'kode_dokumen' => $kodeDokumen,
            'id_user' => $user->id_user,
            'id_peminjaman' => ($validated['id_peminjaman'] ?? null) ?: null,
            'judul_dokumen' => $validated['judul_dokumen'],
            'kategori_dokumen' => $validated['kategori_dokumen'],
            'nama_file' => $fileName,
            'path_file' => $relativePath,
            'tipe_file' => $ext,
            'ukuran_file' => $file->getSize(),
            'deskripsi' => $validated['deskripsi'] ?? null,
            'is_otomatis' => false,
            'tanggal_dokumen' => $validated['tanggal_dokumen'],
        ]);

        return redirect()->route('oas.index')
            ->with('success', "Dokumen administrasi {$dokumen->kode_dokumen} ({$dokumen->judul_dokumen}) berhasil diunggah ke OAS.");
    }

    public function show($id)
    {
        $user = Auth::user();
        $dokumen = Dokumen::with(['pengunggah', 'peminjaman.peminjam', 'peminjaman.petugas', 'peminjaman.detailPeminjaman.perangkat.kategori', 'peminjaman.detailPeminjaman.pengembalian', 'pemeliharaan.perangkat.kategori', 'pemeliharaan.petugas'])
            ->findOrFail($id);

        // Otorisasi akses: Mahasiswa hanya boleh melihat dokumen SOP publik atau bukti transaksi miliknya sendiri
        if ($user->role === 'mahasiswa') {
            $isMilikSendiri = $dokumen->peminjaman && $dokumen->peminjaman->id_user === $user->id_user;
            $isSopPublik = $dokumen->kategori_dokumen === 'dokumen_sop';

            if (!$isMilikSendiri && !$isSopPublik) {
                abort(403, 'Anda tidak memiliki izin untuk melihat dokumen internal laboratorium ini.');
            }
        }

        return view('oas.show', compact('dokumen'));
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if (!in_array($user->role, ['petugas', 'admin'], true)) {
            abort(403);
        }

        $dokumen = Dokumen::findOrFail($id);

        $validated = $request->validate([
            'judul_dokumen' => ['required', 'string', 'max:200'],
            'kategori_dokumen' => ['required', Rule::in(array_keys(Dokumen::daftarKategori()))],
            'tanggal_dokumen' => ['required', 'date'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ]);

        $dokumen->update($validated);

        return redirect()->route('oas.show', $dokumen->id_dokumen)
            ->with('success', "Metadata dokumen {$dokumen->kode_dokumen} berhasil diperbarui.");
    }

    public function download($id)
    {
        $user = Auth::user();
        $dokumen = Dokumen::with(['peminjaman', 'pemeliharaan'])->findOrFail($id);

        if ($user->role === 'mahasiswa') {
            $isMilikSendiri = $dokumen->peminjaman && $dokumen->peminjaman->id_user === $user->id_user;
            $isSopPublik = $dokumen->kategori_dokumen === 'dokumen_sop';

            if (!$isMilikSendiri && !$isSopPublik) {
                abort(403, 'Akses unduhan ditolak. Anda hanya dapat mengunduh bukti transaksi milik sendiri atau dokumen SOP publik.');
            }
        }

        // Jika file fisik belum tersedia atau dokumen otomatis dari TPS, re-generate secara on-the-fly
        if (!Storage::disk('local')->exists($dokumen->path_file)) {
            if ($dokumen->id_peminjaman && $dokumen->kategori_dokumen === 'formulir_peminjaman') {
                OasDocumentService::generateBuktiPeminjaman($dokumen->peminjaman, $dokumen->id_user);
            } elseif ($dokumen->id_peminjaman && $dokumen->kategori_dokumen === 'formulir_pengembalian') {
                OasDocumentService::generateBuktiPengembalian($dokumen->peminjaman, $dokumen->id_user);
            } elseif ($dokumen->id_pemeliharaan) {
                OasDocumentService::generateDokumenPemeliharaan($dokumen->pemeliharaan, $dokumen->id_user, $dokumen->kategori_dokumen);
            } elseif (str_ends_with(strtolower($dokumen->nama_file), '.pdf')) {
                $html = "<div style='font-family:sans-serif;padding:24px;'>"
                    . "<h2 style='margin:0 0 8px 0;'>SIMLAB UNY — Dokumen Resmi Laboratorium</h2>"
                    . "<hr><p><b>Kode Dokumen:</b> " . e($dokumen->kode_dokumen) . "</p>"
                    . "<p><b>Judul:</b> " . e($dokumen->judul_dokumen) . "</p>"
                    . "<p><b>Tanggal Dokumen:</b> " . e($dokumen->tanggal_dokumen) . "</p>"
                    . "<p><b>Deskripsi:</b><br>" . nl2br(e($dokumen->deskripsi ?? '-')) . "</p>"
                    . "</div>";
                $pdfContent = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)->output();
                Storage::disk('local')->put($dokumen->path_file, $pdfContent);
            }
        }

        if (!Storage::disk('local')->exists($dokumen->path_file)) {
            return back()->with('error', 'File fisik dokumen tidak ditemukan di penyimpanan.');
        }

        return Storage::disk('local')->download($dokumen->path_file, $dokumen->nama_file);
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if (!in_array($user->role, ['petugas', 'admin'], true)) {
            abort(403);
        }

        $dokumen = Dokumen::findOrFail($id);
        if (Storage::disk('local')->exists($dokumen->path_file)) {
            Storage::disk('local')->delete($dokumen->path_file);
        }

        $kode = $dokumen->kode_dokumen;
        $dokumen->delete();

        return redirect()->route('oas.index')
            ->with('success', "Dokumen {$kode} berhasil dihapus dari modul OAS.");
    }
}
