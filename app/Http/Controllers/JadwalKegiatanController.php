<?php

namespace App\Http\Controllers;

use App\Models\JadwalKegiatan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class JadwalKegiatanController extends Controller
{
    public function index(): View
    {
        $jadwalKegiatans = JadwalKegiatan::query()
            ->orderBy('tanggal')
            ->orderBy('waktu_mulai')
            ->paginate(12);

        return view('user.schedule', compact('jadwalKegiatans'));
    }

    public function adminIndex(): View
    {
        $jadwalKegiatans = JadwalKegiatan::query()
            ->orderBy('tanggal')
            ->orderBy('waktu_mulai')
            ->paginate(12);

        return view('admin.schedule.index', compact('jadwalKegiatans'));
    }

    public function create(): View
    {
        return view('admin.schedule.create');
    }

    public function store(Request $request): RedirectResponse
    {
        JadwalKegiatan::create($this->validatedSchedule($request));

        return redirect()->route('admin.schedule.index')->with('success', 'Jadwal kegiatan berhasil ditambahkan.');
    }

    public function edit(JadwalKegiatan $jadwalKegiatan): View
    {
        return view('admin.schedule.edit', compact('jadwalKegiatan'));
    }

    public function update(Request $request, JadwalKegiatan $jadwalKegiatan): RedirectResponse
    {
        $jadwalKegiatan->update($this->validatedSchedule($request));

        return redirect()->route('admin.schedule.index')->with('success', 'Jadwal kegiatan berhasil diperbarui.');
    }

    public function destroy(JadwalKegiatan $jadwalKegiatan): RedirectResponse
    {
        $jadwalKegiatan->delete();

        return redirect()->route('admin.schedule.index')->with('success', 'Jadwal kegiatan berhasil dihapus.');
    }

    /**
     * @return array{judul: string, tanggal: string, waktu_mulai: string, waktu_selesai: ?string, lokasi: string, kategori: string, deskripsi: ?string}
     */
    private function validatedSchedule(Request $request): array
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'min:4', 'max:150'],
            'tanggal' => ['required', 'date'],
            'waktu_mulai' => ['required', 'date_format:H:i'],
            'waktu_selesai' => ['nullable', 'date_format:H:i', 'after_or_equal:waktu_mulai'],
            'lokasi' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
        ], [
            'judul.required' => 'Judul kegiatan wajib diisi.',
            'tanggal.required' => 'Tanggal kegiatan wajib diisi.',
            'waktu_mulai.required' => 'Waktu mulai wajib diisi.',
            'waktu_selesai.after_or_equal' => 'Waktu selesai harus setelah atau sama dengan waktu mulai.',
            'lokasi.required' => 'Lokasi kegiatan wajib diisi.',
            'kategori.required' => 'Kategori kegiatan wajib diisi.',
        ]);

        return $validated;
    }
}
