<?php

namespace App\Http\Controllers;

use App\Models\JadwalKegiatan;
use App\Models\Pengumuman;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $pengumumans = Pengumuman::latest()->take(3)->get();

        $pikets = [
            ['hari' => 'SENIN', 'members' => ['Ahmad Rizky', 'Bima Pratama', 'Cantika Putri']],
            ['hari' => 'SELASA', 'members' => ['Daffa Ardiansyah', 'Erina Sulistyo', 'Fajar Sidik']],
            ['hari' => 'RABU', 'members' => ['Gita Gutawa', 'Hilman Syah', 'Indah Permata']],
            ['hari' => 'KAMIS', 'members' => ['Kevin Julio', 'Lukman Hakim', 'Maya Safira']],
            ['hari' => 'JUMAT', 'members' => ['Naufal Zaki', 'Olivia Zalianty', 'Rian Pratama']],
        ];

        return view('home', compact('pengumumans', 'pikets'));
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

        return view('user.dashboard', compact('pengumumans', 'jadwalKegiatans', 'jumlahJadwal'));
    }
}
