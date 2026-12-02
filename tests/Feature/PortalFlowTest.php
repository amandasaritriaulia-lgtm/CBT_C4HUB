<?php

namespace Tests\Feature;

use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PortalFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_landing_page_and_public_sections(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Selamat datang di C4 Hub');
        $this->get(route('profile'))->assertOk()->assertSee('Tentang Rayon Cibedug 4');
        $this->get(route('schedule'))->assertOk()->assertSee('Jadwal kegiatan');
        $this->get(route('gallery'))->assertOk()->assertSee('Galeri Cibedug 4');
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

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->post(route('admin.announcements.store'), [
            'judul' => 'Informasi Kegiatan Rayon',
            'tanggal' => '2026-11-21',
            'konten' => 'Kegiatan rayon akan dilaksanakan sesuai jadwal yang telah diumumkan.',
        ])->assertRedirect(route('admin.dashboard'));

        $announcement = Pengumuman::firstOrFail();
        $this->get(route('announcements.show', $announcement))->assertOk()->assertSee('Informasi Kegiatan Rayon');

        $this->put(route('admin.announcements.update', $announcement), [
            'judul' => 'Perubahan Jadwal Rayon',
            'tanggal' => '2026-11-22',
            'konten' => 'Jadwal kegiatan rayon mengalami perubahan dan informasi ini adalah pembaruan.',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('pengumumen', ['id' => $announcement->id, 'judul' => 'Perubahan Jadwal Rayon']);

        $this->delete(route('admin.announcements.destroy', $announcement))->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseMissing('pengumumen', ['id' => $announcement->id]);
    }
}
