<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration.
     */
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id('pengaduan_id');

            // Relasi ke tabel users
            $table->unsignedBigInteger('user_id');

            // Judul pengaduan
            $table->string('judul', 150);

            // Isi pengaduan layanan
            $table->text('isi');

            // Waktu pengaduan dibuat
            $table->timestamp('created_at')->useCurrent();

            // Foreign key ke tabel users
            $table->foreign('user_id')
                ->references('user_id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    /**
     * Membatalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};