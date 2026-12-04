<?php

namespace Tests\Feature;

use App\Models\FotoGaleri;
use App\Models\Pengumuman;
use App\Models\PortalContent;
use App\Models\PortalSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_landing_page_and_public_sections(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Selamat datang di C4 Hub');
        $this->get(route('profile'))->assertOk()->assertSee('Tentang Rayon Cibedug 4');
        $this->get(route('schedule'))->assertOk()->assertSee('Jadwal kegiatan');
        $this->get(route('gallery'))
            ->assertOk()
            ->assertSee('Galeri Cibedug 4')
            ->assertSee('Tahun baru bersama Cibedug 4');
    }

    public function test_user_can_register_and_reach_dashboard(): void
    {
        $response = $this->post(route('register.post'), [
            'name' => 'Rayon Student',
            'email' => 'student@example.test',
            'username' => 'rayonstudent',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'student@example.test',
            'username' => 'rayonstudent',
            'role' => 'siswa',
        ]);
        $this->get(route('dashboard'))->assertOk()->assertSee('Halo, Rayon Student!');
    }

    public function test_user_can_log_in_and_change_password(): void
    {
        $user = User::factory()->create([
            'email' => 'student@example.test',
            'password' => Hash::make('old-password-123'),
        ]);

        $this->post(route('login.post'), [
            'email' => $user->email,
            'password' => 'old-password-123',
        ])->assertRedirect(route('dashboard'));

        $this->put(route('password.update'), [
            'current_password' => 'old-password-123',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
    }

    public function test_admin_can_manage_announcements_while_students_cannot_access_admin(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);
        $this->actingAs($student)->get(route('admin.dashboard'))->assertForbidden();

        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->post(route('admin.announcements.store'), [
            'judul' => 'Informasi Kegiatan Rayon',
            'tanggal' => '2026-11-21',
            'konten' => 'Kegiatan rayon akan dilaksanakan sesuai jadwal yang telah diumumkan.',
            'gambar' => UploadedFile::fake()->image('informasi.png'),
        ])->assertRedirect(route('admin.dashboard'));

        $announcement = Pengumuman::firstOrFail();
        Storage::disk('public')->assertExists($announcement->gambar);
        $this->get(route('announcements.show', $announcement))
            ->assertOk()
            ->assertSee('Informasi Kegiatan Rayon')
            ->assertSee(asset('storage/' . $announcement->gambar));

        $this->put(route('admin.announcements.update', $announcement), [
            'judul' => 'Perubahan Jadwal Rayon',
            'tanggal' => '2026-11-22',
            'konten' => 'Jadwal kegiatan rayon mengalami perubahan dan informasi ini adalah pembaruan.',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('pengumumen', ['id' => $announcement->id, 'judul' => 'Perubahan Jadwal Rayon']);

        $this->delete(route('admin.announcements.destroy', $announcement))->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseMissing('pengumumen', ['id' => $announcement->id]);
        Storage::disk('public')->assertMissing($announcement->gambar);
    }

    public function test_admin_can_add_an_image_to_an_existing_announcement_from_its_detail_page(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $announcement = Pengumuman::create([
            'judul' => 'Informasi Kerja Bakti',
            'tanggal' => '2026-12-04',
            'konten' => 'Siswa akan mengikuti kerja bakti bersama di lingkungan rayon.',
        ]);

        $this->actingAs($admin)
            ->get(route('announcements.show', $announcement))
            ->assertOk()
            ->assertSee(route('admin.announcements.edit', $announcement))
            ->assertSee('Tambah gambar');

        $this->put(route('admin.announcements.update', $announcement), [
            'judul' => $announcement->judul,
            'tanggal' => '2026-12-04',
            'konten' => $announcement->konten,
            'gambar' => UploadedFile::fake()->image('kerja-bakti.png'),
        ])->assertRedirect(route('admin.dashboard'));

        $announcement->refresh();
        Storage::disk('public')->assertExists($announcement->gambar);
        $this->get(route('announcements.show', $announcement))
            ->assertOk()
            ->assertSee(asset('storage/' . $announcement->gambar))
            ->assertDontSee('Tambah gambar');
    }

    public function test_admin_can_edit_site_text_and_dynamic_homepage_content(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $settings = PortalSetting::query()->pluck('value', 'key')->except('home_image')->all();
        $settings['home_title'] = 'Rayon Cibedug Berkarya';
        $heroImage = UploadedFile::fake()->image('hero-baru.png');

        $this->actingAs($admin)
            ->put(route('admin.portal-settings.update'), [
                'settings' => $settings,
                'home_image' => $heroImage,
            ])
            ->assertRedirect(route('admin.portal-settings.edit'));

        $heroImagePath = PortalSetting::query()->where('key', 'home_image')->value('value');
        Storage::disk('public')->assertExists($heroImagePath);
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Rayon Cibedug Berkarya')
            ->assertSee(asset('storage/' . $heroImagePath));

        $this->post(route('admin.portal-content.store', 'piket'), [
            'title' => 'SABTU',
            'subtitle' => 'Petugas Baru',
            'sort_order' => 25,
        ])->assertRedirect(route('admin.portal-content.index', 'piket'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('SABTU')
            ->assertSee('Petugas Baru');

        $this->get(route('admin.portal-content.index', 'section-tidak-valid'))
            ->assertNotFound();

        $record = PortalContent::where('section', 'piket')->where('title', 'SABTU')->firstOrFail();
        $this->delete(route('admin.portal-content.destroy', ['piket', $record]))
            ->assertRedirect(route('admin.portal-content.index', 'piket'));
    }

    public function test_admin_gallery_photos_are_managed_and_displayed_on_the_gallery_page(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $photo = UploadedFile::fake()->image('kegiatan.png');
        $deskripsi = '<script>alert("xss")</script>';

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.gallery.index'));

        $this->actingAs($admin)
            ->post(route('admin.gallery.store'), [
                'judul' => 'Kegiatan Olahraga Rayon',
                'kategori' => 'Kebersamaan',
                'deskripsi' => $deskripsi,
                'gambar' => $photo,
            ])
            ->assertRedirect(route('admin.gallery.index'));

        $fotoGaleri = FotoGaleri::where('judul', 'Kegiatan Olahraga Rayon')->firstOrFail();
        $gambarLama = $fotoGaleri->gambar;
        Storage::disk('public')->assertExists($fotoGaleri->gambar);

        $this->get(route('gallery'))
            ->assertOk()
            ->assertSee('Kegiatan Olahraga Rayon')
            ->assertSee(asset('storage/' . $fotoGaleri->gambar))
            ->assertSee($deskripsi)
            ->assertDontSee('<script>alert("xss")</script>');
        $this->get(route('home'))->assertDontSee('Kegiatan Olahraga Rayon');

        $replacement = UploadedFile::fake()->image('kegiatan-baru.png');
        $this->put(route('admin.gallery.update', $fotoGaleri), [
            'judul' => 'Pertemuan Rayon',
            'kategori' => 'Kegiatan',
            'deskripsi' => 'Foto kegiatan terbaru rayon.',
            'gambar' => $replacement,
        ])->assertRedirect(route('admin.gallery.index'));

        $fotoGaleri->refresh();
        Storage::disk('public')->assertMissing($gambarLama);
        $this->assertDatabaseHas('foto_galeris', [
            'id' => $fotoGaleri->id,
            'judul' => 'Pertemuan Rayon',
        ]);
        Storage::disk('public')->assertExists($fotoGaleri->gambar);

        $this->delete(route('admin.gallery.destroy', $fotoGaleri))
            ->assertRedirect(route('admin.gallery.index'));
        Storage::disk('public')->assertMissing($fotoGaleri->gambar);
        $this->get(route('gallery'))->assertDontSee('Pertemuan Rayon');
    }

    public function test_students_cannot_manage_gallery_photos_and_invalid_uploads_are_rejected(): void
    {
        Storage::fake('public');
        $student = User::factory()->create(['role' => 'siswa']);
        $this->actingAs($student)
            ->get(route('admin.gallery.index'))
            ->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->post(route('admin.gallery.store'), [
                'judul' => 'Foto Tidak Valid',
                'gambar' => UploadedFile::fake()->create('catatan.txt', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors(['gambar' => 'File yang diunggah harus berupa gambar.']);

        $this->assertDatabaseMissing('foto_galeris', ['judul' => 'Foto Tidak Valid']);
        Storage::disk('public')->assertEmpty();
    }
}
