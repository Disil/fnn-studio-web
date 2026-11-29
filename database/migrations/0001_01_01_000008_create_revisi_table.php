<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('revisi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyek_id')->constrained('proyek')->cascadeOnDelete();
            $table->integer('revisi_ke');
            $table->text('tautan_preview');
            $table->text('catatan_klien')->nullable();
            $table->string('status_revisi', 25)->default('menunggu_review');
            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->unique(['proyek_id', 'revisi_ke'], 'uq_proyek_revisi_ke');
        });

        DB::statement("ALTER TABLE revisi ADD CONSTRAINT chk_revisi_ke CHECK (revisi_ke >= 1)");
        DB::statement("ALTER TABLE revisi ADD CONSTRAINT chk_status_revisi CHECK (status_revisi IN ('menunggu_review', 'perlu_perbaikan', 'disetujui'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('revisi');
    }
};
