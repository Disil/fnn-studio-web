<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 250);
            $table->string('password', 255);
            $table->string('role', 20);
            $table->string('email', 100)->unique();
            $table->string('keahlian', 150)->nullable();
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        DB::statement("ALTER TABLE users ADD CONSTRAINT chk_role CHECK (role IN ('owner', 'staff', 'freelance'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
