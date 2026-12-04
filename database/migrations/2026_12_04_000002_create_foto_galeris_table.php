<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foto_galeris', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 150);
            $table->string('kategori', 50)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('gambar');
            $table->timestamps();
        });

        $createdAt = now();

        DB::table('foto_galeris')->insert([
            [
                'judul' => 'Tahun baru bersama Cibedug 4',
                'kategori' => 'Kebersamaan',
                'deskripsi' => 'Momen kebersamaan siswa Rayon Cibedug 4.',
                'gambar' => 'images/galeri/foto 1.jpeg',
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ],
            [
                'judul' => 'Aksi bersih lingkungan',
                'kategori' => 'Kedisiplinan',
                'deskripsi' => 'Momen kebersamaan siswa Rayon Cibedug 4.',
                'gambar' => 'images/galeri/foto 8.jpeg',
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ],
            [
                'judul' => 'Angkatan 30 Cibedug 4 jadi petugas 17 Agustus',
                'kategori' => 'Kegiatan',
                'deskripsi' => 'Momen kebersamaan siswa Rayon Cibedug 4.',
                'gambar' => 'images/galeri/foto 3.jpeg',
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ],
            [
                'judul' => 'Foto pertama angkatan 30 Rayon Cibedug 4',
                'kategori' => 'Kegiatan',
                'deskripsi' => 'Momen kebersamaan siswa Rayon Cibedug 4.',
                'gambar' => 'images/galeri/foto 4.jpeg',
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ],
            [
                'judul' => 'Parade Budaya',
                'kategori' => 'Acara',
                'deskripsi' => 'Momen kebersamaan siswa Rayon Cibedug 4.',
                'gambar' => 'images/galeri/foto 6.jpeg',
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ],
            [
                'judul' => 'Cibedug 4 juara 3 dalam Parade Budaya',
                'kategori' => 'Kejuaraan',
                'deskripsi' => 'Momen kebersamaan siswa Rayon Cibedug 4.',
                'gambar' => 'images/galeri/foto 7.jpeg',
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('foto_galeris');
    }
};
