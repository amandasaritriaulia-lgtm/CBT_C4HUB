<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortalSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PortalSettingController extends Controller
{
    private const FIELDS = [
        'site_name' => ['Nama portal', 100],
        'rayon_name' => ['Nama rayon', 100],
        'school_name' => ['Nama sekolah', 150],
        'nav_home' => ['Label navigasi beranda', 50],
        'nav_profile' => ['Label navigasi profil', 50],
        'nav_announcements' => ['Label navigasi pengumuman', 50],
        'nav_schedule' => ['Label navigasi jadwal', 50],
        'nav_gallery' => ['Label navigasi galeri', 50],
        'home_eyebrow' => ['Label beranda', 150],
        'home_title' => ['Judul utama beranda', 150],
        'home_description' => ['Deskripsi beranda', 2000],
        'home_primary_link' => ['Teks tombol utama beranda', 100],
        'home_secondary_link' => ['Teks tombol kedua beranda', 100],
        'home_announcement_eyebrow' => ['Label informasi beranda', 150],
        'home_announcement_title' => ['Judul pengumuman beranda', 150],
        'home_announcement_empty' => ['Teks jika belum ada pengumuman', 300],
        'home_intro_eyebrow' => ['Label pengenalan beranda', 150],
        'home_intro_title' => ['Judul pengenalan beranda', 150],
        'home_intro_description' => ['Deskripsi pengenalan beranda', 2000],
        'home_intro_link' => ['Teks tombol pengenalan beranda', 100],
        'home_explore_eyebrow' => ['Label bagian navigasi beranda', 150],
        'home_explore_title' => ['Judul bagian navigasi beranda', 150],
        'home_schedule_title' => ['Judul kartu jadwal beranda', 150],
        'home_schedule_description' => ['Deskripsi kartu jadwal beranda', 500],
        'home_gallery_title' => ['Judul kartu galeri beranda', 150],
        'home_gallery_description' => ['Deskripsi kartu galeri beranda', 500],
        'home_join_title' => ['Judul kartu pendaftaran beranda', 150],
        'home_join_description' => ['Deskripsi kartu pendaftaran beranda', 500],
        'profile_eyebrow' => ['Label profil', 150],
        'profile_title' => ['Judul profil', 150],
        'profile_description' => ['Deskripsi profil', 2000],
        'profile_vision_title' => ['Judul visi', 150],
        'profile_mission_title' => ['Judul misi', 150],
        'profile_vision' => ['Visi rayon', 2000],
        'profile_missions' => ['Misi rayon (satu misi per baris)', 5000],
        'profile_team_eyebrow' => ['Label tim rayon', 150],
        'profile_team_heading' => ['Judul bagian pengurus', 150],
        'piket_eyebrow' => ['Label bagian piket', 150],
        'piket_heading' => ['Judul bagian piket', 150],
        'piket_description' => ['Deskripsi bagian piket', 500],
        'achievement_eyebrow' => ['Label bagian prestasi', 150],
        'achievement_heading' => ['Judul bagian prestasi', 150],
        'achievement_description' => ['Deskripsi bagian prestasi', 500],
        'schedule_eyebrow' => ['Label halaman jadwal', 150],
        'schedule_title' => ['Judul halaman jadwal', 150],
        'schedule_description' => ['Deskripsi halaman jadwal', 500],
        'announcement_eyebrow' => ['Label halaman pengumuman', 150],
        'announcement_title' => ['Judul halaman pengumuman', 150],
        'announcement_description' => ['Deskripsi halaman pengumuman', 500],
        'gallery_eyebrow' => ['Label halaman galeri', 150],
        'gallery_title' => ['Judul halaman galeri', 150],
        'gallery_description' => ['Deskripsi halaman galeri', 500],
        'footer_description' => ['Teks footer', 300],
    ];

    public function edit(): View
    {
        return view('admin.portal-settings.edit', [
            'settings' => PortalSetting::query()->pluck('value', 'key'),
            'fields' => self::FIELDS,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [
            'settings' => ['required', 'array'],
            'home_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=6000,max_height=6000'],
        ];

        foreach (self::FIELDS as $key => [$label, $maximumLength]) {
            $rules["settings.{$key}"] = ['required', 'string', "max:{$maximumLength}"];
        }

        $validated = $request->validate($rules);
        $settings = $validated['settings'];
        $oldImage = PortalSetting::query()->where('key', 'home_image')->value('value');
        $newImage = null;

        if ($request->hasFile('home_image')) {
            $newImage = $request->file('home_image')->storePublicly('portal', 'public');

            if ($newImage === false) {
                return back()->withInput()->withErrors(['home_image' => 'Gambar beranda gagal disimpan. Silakan coba lagi.']);
            }
        }

        DB::transaction(function () use ($settings, $newImage): void {
            foreach ($settings as $key => $value) {
                if (array_key_exists($key, self::FIELDS)) {
                    PortalSetting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
                }
            }

            if ($newImage !== null) {
                PortalSetting::query()->updateOrCreate(['key' => 'home_image'], ['value' => $newImage]);
            }
        });

        if ($newImage !== null && $oldImage !== null && str_starts_with($oldImage, 'portal/')) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.portal-settings.edit')->with('success', 'Konten halaman berhasil diperbarui.');
    }
}
