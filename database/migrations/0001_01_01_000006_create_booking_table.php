<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyek_id')->unique()->constrained('proyek')->cascadeOnDelete();
            $table->date('tanggal_sesi');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('lokasi_sesi', 255)->default('Studio Ciracas, Jakarta Timur');
            $table->string('status_kehadiran', 20)->default('dijadwalkan');
            $table->text('catatan_booking')->nullable();
            $table->timestamps();
        });

        DB::statement("ALTER TABLE booking ADD CONSTRAINT chk_status_kehadiran CHECK (status_kehadiran IN ('dijadwalkan', 'berlangsung', 'hadir', 'reschedule', 'batal'))");
        DB::statement("ALTER TABLE booking ADD CONSTRAINT chk_waktu_sesi CHECK (jam_selesai > jam_mulai)");

        // Index untuk mencegah bentrok jadwal
        DB::statement("CREATE INDEX idx_booking_tanggal_jam ON booking (tanggal_sesi, jam_mulai, jam_selesai)");
    }

    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};
