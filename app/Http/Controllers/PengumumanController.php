<?php

namespace App\Http\Controllers;

use App\Models\JadwalKegiatan;
use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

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
        $totalSiswa = User::where('role', '!=', 'admin')->count();
        $totalJadwal = JadwalKegiatan::count();

        return view('admin.dashboard', compact('pengumumans', 'totalPengumuman', 'totalSiswa', 'totalJadwal'));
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
        ]);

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
        ]);

        $pengumuman->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Pengumuman berhasil diubah.');
    }

    public function destroy(Pengumuman $pengumuman): RedirectResponse
    {
        $pengumuman->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
