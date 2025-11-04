<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id('laporan_id');
            $table->unsignedBigInteger('antrian_id');
            $table->integer('total')->default(0);
            $table->string('periode', 20);
            $table->timestamp('generated_at')->useCurrent();

            // Relasi ke tabel antrian
            $table->foreign('antrian_id')->references('antrian_id')->on('antrian')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
