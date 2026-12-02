<?php

namespace Tests\Feature;

use App\Models\JadwalKegiatan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalKegiatanControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_schedule_shows_events_created_by_admin(): void
    {
        $event = JadwalKegiatan::factory()->create([
            'judul' => 'Pertemuan Rayon Cibedug',
            'tanggal' => '2026-12-10',
            'waktu_mulai' => '09:00',
            'waktu_selesai' => '10:30',
            'lokasi' => 'Aula Rayon',
        ]);

        $this->get(route('schedule'))
            ->assertOk()
            ->assertSee($event->judul)
            ->assertSee('09:00')
            ->assertSee('Aula Rayon');
    }

    public function test_admin_can_create_update_and_delete_a_schedule(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $payload = [
            'judul' => 'Kegiatan Kebersihan Rayon',
            'tanggal' => '2026-12-10',
            'waktu_mulai' => '08:00',
            'waktu_selesai' => '09:30',
            'lokasi' => 'Area Rayon C4',
            'kategori' => 'Kegiatan rayon',
            'deskripsi' => 'Kerja bakti bersama seluruh warga rayon.',
        ];

        $this->actingAs($admin)
            ->post(route('admin.schedule.store'), $payload)
            ->assertRedirect(route('admin.schedule.index'));

        $event = JadwalKegiatan::firstOrFail();
        $this->assertDatabaseHas('jadwal_kegiatans', [
            'id' => $event->id,
            'judul' => 'Kegiatan Kebersihan Rayon',
            'lokasi' => 'Area Rayon C4',
        ]);

        $this->put(route('admin.schedule.update', $event), [
            ...$payload,
            'judul' => 'Evaluasi Kegiatan Rayon',
            'tanggal' => '2026-12-12',
        ])->assertRedirect(route('admin.schedule.index'));

        $this->assertDatabaseHas('jadwal_kegiatans', [
            'id' => $event->id,
            'judul' => 'Evaluasi Kegiatan Rayon',
        ]);
        $this->assertSame('2026-12-12', $event->fresh()->tanggal->toDateString());

        $this->delete(route('admin.schedule.destroy', $event))
            ->assertRedirect(route('admin.schedule.index'));

        $this->assertDatabaseMissing('jadwal_kegiatans', ['id' => $event->id]);
    }

    public function test_student_cannot_manage_schedules(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);

        $this->actingAs($student)
            ->get(route('admin.schedule.index'))
            ->assertForbidden();
    }

    public function test_admin_cannot_save_a_schedule_with_end_time_before_start_time(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $payload = [
            'judul' => 'Kegiatan Rayon Cibedug',
            'tanggal' => '2026-12-10',
            'waktu_mulai' => '10:00',
            'waktu_selesai' => '09:00',
            'lokasi' => 'Aula Rayon',
            'kategori' => 'Kegiatan rayon',
            'deskripsi' => 'Kegiatan bersama siswa rayon.',
        ];

        $this->actingAs($admin)
            ->post(route('admin.schedule.store'), $payload)
            ->assertSessionHasErrors([
                'waktu_selesai' => 'Waktu selesai harus setelah atau sama dengan waktu mulai.',
            ]);

        $this->assertDatabaseCount('jadwal_kegiatans', 0);
    }
}
