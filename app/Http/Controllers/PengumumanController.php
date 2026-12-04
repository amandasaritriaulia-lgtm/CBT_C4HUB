<?php

namespace App\Http\Controllers;

use App\Models\FotoGaleri;
use App\Models\JadwalKegiatan;
use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengumumanController extends Controller
{
    public function publicIndex(): View
    {
        $pengumumans = Pengumuman::latest('tanggal')->paginate(8);

        return view('user.announcements.index', compact('pengumumans'));
    }

    public function show(Pengumuman $pengumuman): View
    {
        return view('user.announcements.show', compact('pengumuman'));
    }

    public function index(): View
    {
        $pengumumans = Pengumuman::latest()->paginate(10);
        $totalPengumuman = Pengumuman::count();
        $totalSiswa = User::where('role', 'siswa')->count();
        $totalJadwal = JadwalKegiatan::count();
        $totalFotoGaleri = FotoGaleri::count();

        return view('admin.dashboard', compact('pengumumans', 'totalPengumuman', 'totalSiswa', 'totalJadwal', 'totalFotoGaleri'));
    }

    public function create(): View
    {
        return view('admin.announcements.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'min:4', 'max:150'],
            'tanggal' => ['required', 'date'],
            'konten' => ['required', 'string', 'min:10'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=6000,max_height=6000'],
        ], [
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, PNG, atau WebP.',
            'gambar.max' => 'Ukuran gambar maksimal 5 MB.',
            'gambar.dimensions' => 'Dimensi gambar terlalu besar.',
        ]);

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->storePublicly('pengumuman', 'public');

            if ($gambar === false) {
                return back()->withInput()->withErrors(['gambar' => 'Gambar gagal disimpan. Silakan coba lagi.']);
            }

            $validated['gambar'] = $gambar;
        }

        Pengumuman::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Pengumuman baru berhasil ditambahkan.');
    }

    public function edit(Pengumuman $pengumuman): View
    {
        return view('admin.announcements.edit', compact('pengumuman'));
    }

    public function update(Request $request, Pengumuman $pengumuman): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'min:4', 'max:150'],
            'tanggal' => ['required', 'date'],
            'konten' => ['required', 'string', 'min:10'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=6000,max_height=6000'],
        ], [
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, PNG, atau WebP.',
            'gambar.max' => 'Ukuran gambar maksimal 5 MB.',
            'gambar.dimensions' => 'Dimensi gambar terlalu besar.',
        ]);

        $gambarLama = $pengumuman->gambar;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->storePublicly('pengumuman', 'public');

            if ($gambar === false) {
                return back()->withInput()->withErrors(['gambar' => 'Gambar gagal disimpan. Silakan coba lagi.']);
            }

            $validated['gambar'] = $gambar;
        } else {
            unset($validated['gambar']);
        }

        $pengumuman->update($validated);

        if ($gambarLama !== $pengumuman->gambar && $gambarLama !== null) {
            Storage::disk('public')->delete($gambarLama);
        }

        return redirect()->route('admin.dashboard')->with('success', 'Pengumuman berhasil diubah.');
    }

    public function destroy(Pengumuman $pengumuman): RedirectResponse
    {
        if ($pengumuman->gambar !== null) {
            Storage::disk('public')->delete($pengumuman->gambar);
        }

        $pengumuman->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
