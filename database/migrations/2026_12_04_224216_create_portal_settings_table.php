<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('portal_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        $settings = [
            'site_name' => 'C4 Hub',
            'rayon_name' => 'Rayon Cibedug 4',
            'school_name' => 'SMK Wikrama Bogor',
            'nav_home' => 'Beranda',
            'nav_profile' => 'Profil',
            'nav_announcements' => 'Pengumuman',
            'nav_schedule' => 'Jadwal',
            'nav_gallery' => 'Galeri',
            'home_eyebrow' => 'Portal resmi Rayon Cibedug 4',
            'home_title' => 'Selamat datang di C4 Hub',
            'home_description' => 'Pusat informasi, kegiatan, dan cerita kebersamaan Rayon Cibedug 4 · SMK Wikrama Bogor.',
            'home_image' => 'images/galeri/foto 6.jpeg',
            'home_primary_link' => 'Jelajahi pengumuman',
            'home_secondary_link' => 'Kenali rayon kami',
            'home_announcement_eyebrow' => 'Informasi terbaru',
            'home_announcement_title' => 'Pengumuman',
            'home_announcement_empty' => 'Informasi terbaru akan muncul di sini.',
            'home_intro_eyebrow' => 'Tentang kami',
            'home_intro_title' => 'Belajar, bertumbuh, dan saling mendukung',
            'home_intro_description' => 'C4 Hub menjadi ruang bersama untuk mengikuti kabar rayon, melihat jadwal kegiatan, dan menyimpan momen kebersamaan siswa Cibedug 4.',
            'home_intro_link' => 'Lihat profil rayon',
            'profile_eyebrow' => 'Kenali kami',
            'profile_title' => 'Tentang Rayon Cibedug 4',
            'profile_description' => 'C4 Hub adalah pusat informasi dan kegiatan siswa Rayon Cibedug 4, SMK Wikrama Bogor. Kami bertumbuh bersama melalui kedisiplinan, kepedulian, semangat belajar, dan kebersamaan.',
            'profile_vision_title' => 'Visi rayon',
            'profile_mission_title' => 'Misi rayon',
            'profile_vision' => 'Membangun lingkungan rayon yang nyaman, disiplin, saling menghargai, dan mendukung setiap siswa untuk berkembang.',
            'profile_missions' => "Menjaga kebersihan dan kerapian lingkungan bersama.\nMendorong budaya belajar dan saling membantu.\nMenyampaikan informasi kegiatan secara terbuka.",
            'profile_team_eyebrow' => 'Tim rayon',
            'profile_team_heading' => 'Pembimbing dan pengurus',
            'piket_eyebrow' => 'Kedisiplinan harian',
            'home_explore_eyebrow' => 'Jelajahi C4 Hub',
            'home_explore_title' => 'Semua yang kamu perlukan, di satu tempat',
            'home_schedule_title' => 'Jadwal kegiatan',
            'home_schedule_description' => 'Lihat agenda dan kegiatan terdekat rayon.',
            'home_gallery_title' => 'Galeri rayon',
            'home_gallery_description' => 'Kenang kembali momen seru bersama C4.',
            'home_join_title' => 'Gabung ke C4 Hub',
            'home_join_description' => 'Buat akun untuk melihat dashboard siswa.',
            'piket_heading' => 'Jadwal piket kebersihan rayon',
            'piket_description' => 'Tanggung jawab petugas piket untuk menjaga kebersihan dan kerapian rayon.',
            'achievement_eyebrow' => 'Apresiasi dan karya',
            'achievement_heading' => 'Prestasi siswa Cibedug 4',
            'achievement_description' => 'Bukti dedikasi siswa Cibedug 4 di bidang kejuruan dan non-akademik.',
            'schedule_eyebrow' => 'Catat tanggalnya',
            'schedule_description' => 'Agenda bersama keluarga besar Rayon Cibedug 4.',
            'schedule_title' => 'Jadwal kegiatan',
            'announcement_eyebrow' => 'Papan informasi',
            'announcement_description' => 'Kabar dan informasi terbaru untuk keluarga Cibedug 4.',
            'announcement_title' => 'Pengumuman rayon',
            'gallery_eyebrow' => 'Dokumentasi dan memori',
            'gallery_description' => 'Momen kebersamaan, kegiatan, dan cerita siswa C4.',
            'gallery_title' => 'Galeri Cibedug 4',
            'footer_description' => 'Portal informasi dan kegiatan Rayon Cibedug 4 · SMK Wikrama Bogor',
        ];
        $timestamp = now();

        DB::table('portal_settings')->insert(
            collect($settings)->map(fn (string $value, string $key): array => [
                'key' => $key,
                'value' => $value,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ])->all(),
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portal_settings');
    }
};
