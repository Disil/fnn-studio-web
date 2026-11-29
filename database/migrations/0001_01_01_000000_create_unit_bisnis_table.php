<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_bisnis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_unit', 100);
            $table->string('lokasi', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_bisnis');
    }
};
