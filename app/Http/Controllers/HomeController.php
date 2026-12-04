<?php

namespace App\Http\Controllers;

use App\Models\FotoGaleri;
use App\Models\PortalContent;
use App\Models\PortalSetting;
use App\Models\JadwalKegiatan;
use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $pengumumans = Pengumuman::latest()->take(3)->get();
        $totalSiswa = User::where('role', 'siswa')->count();
        $piketGroups = PortalContent::query()
            ->where('section', 'piket')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('title');
        $homeStats = PortalContent::query()
            ->where('section', 'statistik')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $prestasi = PortalContent::query()
            ->where('section', 'prestasi')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $statValues = [
            'students' => $totalSiswa,
            'piket_days' => $piketGroups->count(),
            'announcements' => Pengumuman::count(),
            'schedules' => JadwalKegiatan::count(),
            'gallery' => FotoGaleri::count(),
        ];
        $homeStats->each(function (PortalContent $stat) use ($statValues): void {
            $stat->display_value = $stat->source === null
                ? $stat->content
                : (string) ($statValues[$stat->source] ?? $stat->content);
        });

        return view('home', [
            'pengumumans' => $pengumumans,
            'totalSiswa' => $totalSiswa,
            'piketGroups' => $piketGroups,
            'homeStats' => $homeStats,
            'prestasi' => $prestasi,
        ]);
    }

    public function profile(): View
    {
        $pengurus = PortalContent::query()
            ->where('section', 'pengurus')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('user.profile', compact('pengurus'));
    }

    public function dashboard(): View
    {
        $pengumumans = Pengumuman::latest()->take(3)->get();
        $jadwalKegiatans = JadwalKegiatan::query()
            ->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal')
            ->orderBy('waktu_mulai')
            ->take(3)
            ->get();
        $jumlahJadwal = JadwalKegiatan::whereDate('tanggal', '>=', today())->count();
        $jumlahFotoGaleri = FotoGaleri::count();

        return view('user.dashboard', compact('pengumumans', 'jadwalKegiatans', 'jumlahJadwal', 'jumlahFotoGaleri'));
    }
}
