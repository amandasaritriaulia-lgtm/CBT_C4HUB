<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::unprepared(
                'CREATE TRIGGER pendaftaran_kegiatans_after_insert
                AFTER INSERT ON pendaftaran_kegiatans
                FOR EACH ROW
                UPDATE jadwal_kegiatans
                SET jumlah_pendaftar = jumlah_pendaftar + 1
                WHERE id = NEW.jadwal_kegiatan_id'
            );
            DB::unprepared(
                'CREATE TRIGGER pendaftaran_kegiatans_after_delete
                AFTER DELETE ON pendaftaran_kegiatans
                FOR EACH ROW
                UPDATE jadwal_kegiatans
                SET jumlah_pendaftar = jumlah_pendaftar - 1
                WHERE id = OLD.jadwal_kegiatan_id AND jumlah_pendaftar > 0'
            );

            return;
        }

        if ($driver === 'sqlite') {
            DB::unprepared(
                'CREATE TRIGGER pendaftaran_kegiatans_after_insert
                AFTER INSERT ON pendaftaran_kegiatans
                BEGIN
                    UPDATE jadwal_kegiatans
                    SET jumlah_pendaftar = jumlah_pendaftar + 1
                    WHERE id = NEW.jadwal_kegiatan_id;
                END'
            );
            DB::unprepared(
                'CREATE TRIGGER pendaftaran_kegiatans_after_delete
                AFTER DELETE ON pendaftaran_kegiatans
                BEGIN
                    UPDATE jadwal_kegiatans
                    SET jumlah_pendaftar = jumlah_pendaftar - 1
                    WHERE id = OLD.jadwal_kegiatan_id AND jumlah_pendaftar > 0;
                END'
            );

            return;
        }

        throw new RuntimeException("Registration triggers are not configured for the [$driver] database driver.");
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS pendaftaran_kegiatans_after_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS pendaftaran_kegiatans_after_delete');
    }
};
