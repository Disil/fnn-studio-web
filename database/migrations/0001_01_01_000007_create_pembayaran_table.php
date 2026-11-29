<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyek_id')->constrained('proyek')->restrictOnDelete();
            $table->string('nomor_invoice', 50)->unique();
            $table->string('jenis_pembayaran', 20);
            $table->decimal('jumlah', 15, 2);
            $table->string('metode_pembayaran', 30)->nullable();
            $table->string('status_pembayaran', 20)->default('belum_bayar');
            $table->timestamp('tanggal_bayar')->nullable();
            $table->string('bukti_bayar_path', 255)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        DB::statement("ALTER TABLE pembayaran ADD CONSTRAINT chk_jenis_pembayaran CHECK (jenis_pembayaran IN ('dp', 'termin', 'pelunasan'))");
        DB::statement("ALTER TABLE pembayaran ADD CONSTRAINT chk_jumlah CHECK (jumlah > 0)");
        DB::statement("ALTER TABLE pembayaran ADD CONSTRAINT chk_metode_pembayaran CHECK (metode_pembayaran IN ('transfer_bank', 'qris', 'tunai'))");
        DB::statement("ALTER TABLE pembayaran ADD CONSTRAINT chk_status_pembayaran CHECK (status_pembayaran IN ('belum_bayar', 'menunggu_verifikasi', 'lunas', 'gagal', 'refund'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
