<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id('user_id');
            $table->string('nama_lengkap', 100);
            $table->string('nik', 20);
            $table->text('alamat');
            $table->string('no_hp', 20);
            $table->string('email')->unique();
            $table->string('password', 255);
            $table->string('username', 50)->unique();
            $table->enum('role', ['admin', 'masyarakat'])->default('masyarakat');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
