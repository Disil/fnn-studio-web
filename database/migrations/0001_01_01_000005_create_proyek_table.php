<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proyek', function (Blueprint $table) {
            $table->id();
            $table->string('kode_proyek', 30)->unique();
            $table->foreignId('klien_id')->constrained('klien')->restrictOnDelete();
            $table->foreignId('paket_id')->constrained('paket')->restrictOnDelete();
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('judul_proyek', 150);
            $table->decimal('kuantitas', 10, 2)->default(1);
            $table->decimal('total_harga', 15, 2);
            $table->integer('maks_revisi')->default(0);
            $table->string('status', 30)->default('pending');
            $table->date('tenggat_waktu')->nullable();
            $table->text('catatan_brief')->nullable();
            $table->timestamps();
        });

        DB::statement("ALTER TABLE proyek ADD CONSTRAINT chk_kuantitas CHECK (kuantitas > 0)");
        DB::statement("ALTER TABLE proyek ADD CONSTRAINT chk_total_harga CHECK (total_harga >= 0)");
        DB::statement("ALTER TABLE proyek ADD CONSTRAINT chk_maks_revisi CHECK (maks_revisi >= 0)");
        DB::statement("ALTER TABLE proyek ADD CONSTRAINT chk_status CHECK (status IN ('pending', 'terjadwal', 'in_progress', 'revisi', 'selesai', 'dibatalkan'))");

        // CRITICAL: Partial unique index — 1 freelancer hanya boleh pegang 1 proyek aktif
        DB::statement("
            CREATE UNIQUE INDEX idx_one_active_project_per_freelancer
            ON proyek (assigned_user_id)
            WHERE status IN ('in_progress', 'revisi') AND assigned_user_id IS NOT NULL
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('proyek');
    }
};
