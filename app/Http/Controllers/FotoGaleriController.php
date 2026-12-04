<?php

namespace App\Http\Controllers;

use App\Models\FotoGaleri;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FotoGaleriController extends Controller
{
    public function index(): View
    {
        $fotoGaleris = FotoGaleri::latest()->paginate(12);

        return view('user.gallery', compact('fotoGaleris'));
    }

    public function adminIndex(): View
    {
        $fotoGaleris = FotoGaleri::latest()->paginate(12);

        return view('admin.gallery.index', compact('fotoGaleris'));
    }

    public function create(): View
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'min:2', 'max:150'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=6000,max_height=6000'],
        ], [
            'gambar.required' => 'Foto wajib diunggah.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'gambar.max' => 'Ukuran foto maksimal 5 MB.',
            'gambar.dimensions' => 'Dimensi foto terlalu besar.',
        ]);

        $gambar = $request->file('gambar')->storePublicly('galeri', 'public');

        if ($gambar === false) {
            return back()->withInput()->withErrors(['gambar' => 'Gambar gagal disimpan. Silakan coba lagi.']);
        }

        $validated['gambar'] = $gambar;
        FotoGaleri::create($validated);

        return redirect()->route('admin.gallery.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(FotoGaleri $fotoGaleri): View
    {
        return view('admin.gallery.edit', compact('fotoGaleri'));
    }

    public function update(Request $request, FotoGaleri $fotoGaleri): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'min:2', 'max:150'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=6000,max_height=6000'],
        ], [
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'gambar.max' => 'Ukuran foto maksimal 5 MB.',
            'gambar.dimensions' => 'Dimensi foto terlalu besar.',
        ]);

        $gambarLama = $fotoGaleri->gambar;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->storePublicly('galeri', 'public');

            if ($gambar === false) {
                return back()->withInput()->withErrors(['gambar' => 'Gambar gagal disimpan. Silakan coba lagi.']);
            }

            $validated['gambar'] = $gambar;
        } else {
            unset($validated['gambar']);
        }

        $fotoGaleri->update($validated);

        if ($gambarLama !== $fotoGaleri->gambar) {
            $this->deleteUploadedImage($gambarLama);
        }

        return redirect()->route('admin.gallery.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(FotoGaleri $fotoGaleri): RedirectResponse
    {
        $this->deleteUploadedImage($fotoGaleri->gambar);
        $fotoGaleri->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Foto galeri berhasil dihapus.');
    }

    private function deleteUploadedImage(string $path): void
    {
        if (str_starts_with($path, 'galeri/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
