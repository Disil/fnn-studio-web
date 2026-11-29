<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_layanan_id')->constrained('jenis_layanan')->restrictOnDelete();
            $table->decimal('harga_dasar', 15, 2);
            $table->string('satuan', 20)->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        DB::statement("ALTER TABLE paket ADD CONSTRAINT chk_harga_dasar CHECK (harga_dasar > 0)");
        DB::statement("ALTER TABLE paket ADD CONSTRAINT chk_satuan CHECK (satuan IN ('paket', 'menit', 'modul'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('paket');
    }
};
