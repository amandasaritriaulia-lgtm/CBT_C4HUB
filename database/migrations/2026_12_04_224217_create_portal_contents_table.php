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
        if (! Schema::hasTable('portal_contents')) {
            Schema::create('portal_contents', function (Blueprint $table) {
                $table->id();
                $table->string('section', 30)->index();
                $table->string('title', 150);
                $table->string('subtitle', 150)->nullable();
                $table->text('content')->nullable();
                $table->string('source', 30)->nullable();
                $table->string('image')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        $records = [
            ['section' => 'statistik', 'title' => 'Siswa aktif', 'subtitle' => null, 'content' => '0', 'source' => 'students'],
            ['section' => 'statistik', 'title' => 'Hari piket', 'subtitle' => null, 'content' => '0', 'source' => 'piket_days'],
            ['section' => 'statistik', 'title' => 'Rayon', 'subtitle' => null, 'content' => 'Cibedug 4', 'source' => null],
            ['section' => 'statistik', 'title' => 'Sekolah', 'subtitle' => null, 'content' => 'SMK Wikrama Bogor', 'source' => null],
            ['section' => 'piket', 'title' => 'SENIN', 'subtitle' => 'Ahmad Rizky', 'content' => null],
            ['section' => 'piket', 'title' => 'SENIN', 'subtitle' => 'Bima Pratama', 'content' => null],
            ['section' => 'piket', 'title' => 'SENIN', 'subtitle' => 'Cantika Putri', 'content' => null],
            ['section' => 'piket', 'title' => 'SELASA', 'subtitle' => 'Daffa Ardiansyah', 'content' => null],
            ['section' => 'piket', 'title' => 'SELASA', 'subtitle' => 'Erina Sulistyo', 'content' => null],
            ['section' => 'piket', 'title' => 'SELASA', 'subtitle' => 'Fajar Sidik', 'content' => null],
            ['section' => 'piket', 'title' => 'RABU', 'subtitle' => 'Gita Gutawa', 'content' => null],
            ['section' => 'piket', 'title' => 'RABU', 'subtitle' => 'Hilman Syah', 'content' => null],
            ['section' => 'piket', 'title' => 'RABU', 'subtitle' => 'Indah Permata', 'content' => null],
            ['section' => 'piket', 'title' => 'KAMIS', 'subtitle' => 'Kevin Julio', 'content' => null],
            ['section' => 'piket', 'title' => 'KAMIS', 'subtitle' => 'Lukman Hakim', 'content' => null],
            ['section' => 'piket', 'title' => 'KAMIS', 'subtitle' => 'Maya Safira', 'content' => null],
            ['section' => 'piket', 'title' => 'JUMAT', 'subtitle' => 'Naufal Zaki', 'content' => null],
            ['section' => 'piket', 'title' => 'JUMAT', 'subtitle' => 'Olivia Zalianty', 'content' => null],
            ['section' => 'piket', 'title' => 'JUMAT', 'subtitle' => 'Rian Pratama', 'content' => null],
            ['section' => 'pengurus', 'title' => 'Pembimbing Rayon', 'subtitle' => 'Yesy Novita Dewi', 'content' => 'Pendamping kegiatan dan perkembangan siswa.'],
            ['section' => 'pengurus', 'title' => 'Ketua Rayon', 'subtitle' => 'Daniyal', 'content' => 'Koordinator komunikasi dan kegiatan rayon.'],
            ['section' => 'pengurus', 'title' => 'Siswa Cibedug 4', 'subtitle' => null, 'content' => 'Keluarga besar yang tumbuh bersama.'],
            ['section' => 'prestasi', 'title' => 'Juara 1 LKS Web Technologies', 'subtitle' => 'Penghargaan', 'content' => 'Tingkat Kota Bogor - Mengembangkan portal berbasis Laravel & REST API.'],
            ['section' => 'prestasi', 'title' => 'Junior Web Developer BNSP', 'subtitle' => 'Sertifikat', 'content' => 'Sertifikasi standar kompetensi nasional Republik Indonesia.'],
            ['section' => 'prestasi', 'title' => 'Rayon Terbersih & Tertib', 'subtitle' => 'Kedisiplinan', 'content' => 'Penghargaan evaluasi kedisiplinan dan kebersihan lingkungan sekolah.'],
        ];
        $timestamp = now();

        if (DB::table('portal_contents')->count() === 0) {
            DB::table('portal_contents')->insert(
                collect($records)->values()->map(fn (array $record, int $index): array => [
                    ...[
                        'section' => null,
                        'title' => null,
                        'subtitle' => null,
                        'content' => null,
                        'source' => null,
                        'image' => null,
                    ],
                    ...$record,
                    'sort_order' => $index,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ])->all(),
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portal_contents');
    }
};
