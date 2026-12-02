<?php

namespace Database\Seeders;

use App\Models\JadwalKegiatan;
use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'adminaulia@c4hub.com'],
            [
                'name' => 'Admin C4',
                'username' => 'adminc4',
                'password' => Hash::make('12345678910'),
                'role' => 'admin',
            ],
        );

        Pengumuman::firstOrCreate(
            ['judul' => 'Kerja Bakti Lingkungan Rayon'],
            [
                'tanggal' => today(),
                'konten' => 'Seluruh siswa diharapkan mengikuti kerja bakti untuk menjaga kebersihan area rayon.',
            ],
        );

        $jadwalKegiatan = JadwalKegiatan::firstOrCreate(
            [
                'judul' => 'Kerja Bakti Rayon Cibedug 4',
                'tanggal' => today()->addDays(3)->toDateString(),
            ],
            [
                'waktu_mulai' => '08:00',
                'waktu_selesai' => '10:00',
                'lokasi' => 'Area Rayon Cibedug 4',
                'kategori' => 'Kegiatan rayon',
                'deskripsi' => 'Membersihkan area rayon bersama-sama.',
            ],
        );
    }
}
