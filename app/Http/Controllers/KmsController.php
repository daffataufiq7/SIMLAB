<?php

namespace App\Http\Controllers;

use App\Models\ArtikelKms;
use App\Models\Dokumen;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KmsController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $canManage = in_array($user->role, ['petugas', 'admin'], true);
        $daftarKategori = ArtikelKms::daftarKategori();

        $baseQuery = ArtikelKms::with('penulis');
        if (!$canManage) {
            $baseQuery->where('status_publikasi', 'dipublikasikan');
        }

        $countsByKategori = [
            'semua' => (clone $baseQuery)->count(),
        ];
        foreach (array_keys($daftarKategori) as $katKey) {
            $countsByKategori[$katKey] = (clone $baseQuery)->where('kategori_artikel', $katKey)->count();
        }

        $query = clone $baseQuery;

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('judul_artikel', 'like', "%{$q}%")
                    ->orWhere('ringkasan', 'like', "%{$q}%")
                    ->orWhere('isi_artikel', 'like', "%{$q}%")
                    ->orWhere('tag_perangkat', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kategori') && $request->kategori !== 'semua') {
            $query->where('kategori_artikel', $request->kategori);
        }

        if ($canManage && $request->filled('status')) {
            $query->where('status_publikasi', $request->status);
        }

        $artikelList = $query->latest('tanggal_publikasi')->latest('id_artikel')->paginate(9)->withQueryString();

        $artikelPopuler = ArtikelKms::where('status_publikasi', 'dipublikasikan')
            ->orderByDesc('jumlah_dibaca')
            ->take(5)
            ->get();

        $dokumenSop = Dokumen::where('kategori_dokumen', 'dokumen_sop')
            ->latest('tanggal_dokumen')
            ->take(5)
            ->get();

        return view('kms.index', compact(
            'user',
            'canManage',
            'daftarKategori',
            'countsByKategori',
            'artikelList',
            'artikelPopuler',
            'dokumenSop'
        ));
    }

    public function create(Request $request)
    {
        $daftarKategori = ArtikelKms::daftarKategori();
        $prefillJudul = $request->get('judul');
        $prefillKategori = $request->get('kategori', 'troubleshooting');
        $prefillTag = $request->get('tag');

        return view('kms.create', compact('daftarKategori', 'prefillJudul', 'prefillKategori', 'prefillTag'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'judul_artikel' => ['required', 'string', 'max:200'],
            'kategori_artikel' => ['required', Rule::in(array_keys(ArtikelKms::daftarKategori()))],
            'ringkasan' => ['required', 'string', 'max:400'],
            'isi_artikel' => ['required', 'string', 'min:40'],
            'tag_perangkat' => ['nullable', 'string', 'max:100'],
            'status_publikasi' => ['required', Rule::in(['draft', 'dipublikasikan'])],
            'tanggal_publikasi' => ['required', 'date'],
        ]);

        $nextNum = (ArtikelKms::max('id_artikel') ?? 0) + 1;
        $kodeArtikel = sprintf('KMS-%s-%03d', Carbon::now()->format('Y'), $nextNum);
        $slug = Str::slug($validated['judul_artikel']) . '-' . $nextNum;

        $artikel = ArtikelKms::create([
            'kode_artikel' => $kodeArtikel,
            'id_penulis' => $user->id_user,
            'judul_artikel' => $validated['judul_artikel'],
            'slug' => $slug,
            'kategori_artikel' => $validated['kategori_artikel'],
            'ringkasan' => $validated['ringkasan'],
            'isi_artikel' => $validated['isi_artikel'],
            'tag_perangkat' => $validated['tag_perangkat'] ?? null,
            'status_publikasi' => $validated['status_publikasi'],
            'jumlah_dibaca' => 1,
            'tanggal_publikasi' => $validated['tanggal_publikasi'],
        ]);

        return redirect()->route('kms.show', $artikel->id_artikel)
            ->with('success', "Artikel pengetahuan {$artikel->kode_artikel} berhasil disimpan ke Knowledge Base (KMS).");
    }

    public function show($id)
    {
        $user = Auth::user();
        $canManage = in_array($user->role, ['petugas', 'admin'], true);

        $artikel = ArtikelKms::with('penulis')->findOrFail($id);

        if (!$canManage && $artikel->status_publikasi !== 'dipublikasikan') {
            abort(403, 'Artikel ini masih berstatus Draft dan belum dipublikasikan untuk pengguna.');
        }

        $artikel->increment('jumlah_dibaca');

        $artikelTerkait = ArtikelKms::where('status_publikasi', 'dipublikasikan')
            ->where('id_artikel', '!=', $artikel->id_artikel)
            ->where('kategori_artikel', $artikel->kategori_artikel)
            ->latest('tanggal_publikasi')
            ->take(4)
            ->get();

        return view('kms.show', compact('artikel', 'artikelTerkait', 'canManage'));
    }

    public function edit($id)
    {
        $artikel = ArtikelKms::findOrFail($id);
        $daftarKategori = ArtikelKms::daftarKategori();

        return view('kms.edit', compact('artikel', 'daftarKategori'));
    }

    public function update(Request $request, $id)
    {
        $artikel = ArtikelKms::findOrFail($id);

        $validated = $request->validate([
            'judul_artikel' => ['required', 'string', 'max:200'],
            'kategori_artikel' => ['required', Rule::in(array_keys(ArtikelKms::daftarKategori()))],
            'ringkasan' => ['required', 'string', 'max:400'],
            'isi_artikel' => ['required', 'string', 'min:40'],
            'tag_perangkat' => ['nullable', 'string', 'max:100'],
            'status_publikasi' => ['required', Rule::in(['draft', 'dipublikasikan'])],
            'tanggal_publikasi' => ['required', 'date'],
        ]);

        $artikel->update($validated);

        return redirect()->route('kms.show', $artikel->id_artikel)
            ->with('success', "Artikel {$artikel->kode_artikel} berhasil diperbarui.");
    }

    public function destroy($id)
    {
        $artikel = ArtikelKms::findOrFail($id);
        $judul = $artikel->judul_artikel;
        $artikel->delete();

        return redirect()->route('kms.index')
            ->with('success', "Artikel \"{$judul}\" berhasil dihapus dari Knowledge Base.");
    }
}
