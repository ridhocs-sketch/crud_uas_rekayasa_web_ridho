<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    // Halaman Beranda publik (bisa diakses tanpa login)
    public function beranda()
    {
        $totalBuku = Buku::count();
        $bukuTerbaru = Buku::latest()->take(4)->get();

        return view('public.beranda', compact('totalBuku', 'bukuTerbaru'));
    }

    // Halaman Koleksi buku publik (bisa diakses tanpa login)
    public function katalog(Request $request)
    {
        $query = Buku::query();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('id_buku', 'like', "%{$q}%")
                    ->orWhere('judul_buku', 'like', "%{$q}%")
                    ->orWhere('penulis', 'like', "%{$q}%")
                    ->orWhere('penerbit', 'like', "%{$q}%");
            });
        }

        $bukus = $query->latest()->get();

        return view('public.katalog', compact('bukus'));
    }

    // Halaman Detail buku publik (bisa diakses tanpa login)
    public function showPublic(Buku $buku)
    {
        return view('public.detail', compact('buku'));
    }

    // Halaman Layanan perpustakaan (bisa diakses tanpa login)
    public function layanan()
    {
        return view('public.layanan');
    }

    // Halaman Profil Developer (bisa diakses tanpa login)
    public function profilDeveloper()
    {
        return view('public.profil');
    }

    // Halaman Dashboard admin (setelah login)
    public function dashboard()
    {
        $totalBuku = Buku::count();
        $bukuBergambar = Buku::whereNotNull('gambar')->where('gambar', '!=', '')->count();
        $tahunTerbaru = Buku::max('tahun_terbit') ?? '-';
        $bukuTerbaru = Buku::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalBuku', 'bukuBergambar', 'tahunTerbaru', 'bukuTerbaru'));
    }

    // Halaman daftar data CRUD (setelah login)
    public function index()
    {
        $bukus = Buku::latest()->get();

        return view('admin.buku.index', compact('bukus'));
    }

    public function create()
    {
        return view('admin.buku.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_buku' => ['required', 'string', 'max:30', 'unique:buku,id_buku'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'judul_buku' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'penerbit' => ['required', 'string', 'max:255'],
            'tahun_terbit' => ['required', 'integer', 'min:1900', 'max:' . date('Y')],
        ]);

        if ($request->hasFile('gambar')) {
            $folder = public_path('uploads/buku');
            if (!file_exists($folder)) {
                mkdir($folder, 0755, true);
            }

            $file = $request->file('gambar');
            $namaFile = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($folder, $namaFile);
            $validated['gambar'] = $namaFile;
        }

        Buku::create($validated);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function show(Buku $buku)
    {
        return view('admin.buku.show', compact('buku'));
    }

    public function edit(Buku $buku)
    {
        return view('admin.buku.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'id_buku' => ['required', 'string', 'max:30', 'unique:buku,id_buku,' . $buku->id],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'judul_buku' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'penerbit' => ['required', 'string', 'max:255'],
            'tahun_terbit' => ['required', 'integer', 'min:1900', 'max:' . date('Y')],
        ]);

        if ($request->hasFile('gambar')) {
            $this->hapusGambarLama($buku->gambar);

            $folder = public_path('uploads/buku');
            if (!file_exists($folder)) {
                mkdir($folder, 0755, true);
            }

            $file = $request->file('gambar');
            $namaFile = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($folder, $namaFile);
            $validated['gambar'] = $namaFile;
        }

        $buku->update($validated);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        $this->hapusGambarLama($buku->gambar);
        $buku->delete();

        return redirect()->route('admin.buku.index')
            ->with('success', 'Data buku berhasil dihapus.');
    }

    public function exportPdf()
    {
        $bukus = Buku::orderBy('id_buku')->get();
        $pdf = Pdf::loadView('admin.buku.pdf', compact('bukus'))->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-data-buku-perpustakaan.pdf');
    }

    private function hapusGambarLama(?string $namaFile): void
    {
        if (!$namaFile) {
            return;
        }

        foreach (['uploads/buku/' . $namaFile, 'uploads/' . $namaFile] as $relPath) {
            $fullPath = public_path($relPath);
            if (file_exists($fullPath)) {
                @unlink($fullPath);
            }
        }
    }
}