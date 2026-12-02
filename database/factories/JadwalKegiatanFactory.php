<?php

namespace Database\Factories;

use App\Models\JadwalKegiatan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JadwalKegiatan>
 */
class JadwalKegiatanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'judul' => fake()->sentence(3),
            'tanggal' => fake()->dateTimeBetween('now', '+2 months')->format('Y-m-d'),
            'waktu_mulai' => '08:00',
            'waktu_selesai' => '10:00',
            'lokasi' => fake()->city(),
            'kategori' => 'Kegiatan rayon',
            'deskripsi' => fake()->sentence(),
        ];
    }
}
