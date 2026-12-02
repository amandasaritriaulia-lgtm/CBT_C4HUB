<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_kegiatans', function (Blueprint $table) {
            $table->foreignId('kategori_kegiatan_id')
                ->nullable()
                ->constrained('kategori_kegiatans')
                ->nullOnDelete();
            $table->unsignedInteger('jumlah_pendaftar')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_kegiatans', function (Blueprint $table) {
            $table->dropForeign(['kategori_kegiatan_id']);
            $table->dropColumn(['kategori_kegiatan_id', 'jumlah_pendaftar']);
        });
    }
};
