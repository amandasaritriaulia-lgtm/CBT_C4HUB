<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_kegiatan_id')
                ->unique()
                ->constrained('pendaftaran_kegiatans')
                ->cascadeOnDelete();
            $table->string('status', 20)->default('belum_hadir');
            $table->timestamp('waktu_hadir')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi_kegiatans');
    }
};
