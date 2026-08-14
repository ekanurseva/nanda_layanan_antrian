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
        Schema::create('berkas', function (Blueprint $table) {
            $table->id('berkas_id');

            // Relasi ke tabel antrian
            $table->unsignedBigInteger('antrian_id');

            // Informasi berkas yang diperiksa secara offline
            $table->string('nama_berkas', 100);

            // Catatan dari admin
            $table->text('catatan_admin')->nullable();

            // Status pemeriksaan berkas
            $table->enum('status', [
                'menunggu',
                'diverifikasi',
                'kurang',
                'selesai'
            ])->default('menunggu');

            // Tanggal penyerahan/pemeriksaan berkas
            $table->date('tanggal');

            // Foreign key ke tabel antrian
            $table->foreign('antrian_id')
                ->references('antrian_id')
                ->on('antrian')
                ->onDelete('cascade');
        });
    }

    /**
     * Membatalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('berkas');
    }
};