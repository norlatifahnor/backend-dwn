<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('suara_sah', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_dewan');
            $table->unsignedBigInteger('id_dapil');
            $table->integer('jumlah_suara_sah');
            $table->timestamps();

            // Relasi (opsional, sesuaikan dengan tabel yang ada)
            $table->foreign('id_dewan')->references('id')->on('anggota_dewan')->onDelete('cascade');
            $table->foreign('id_dapil')->references('id')->on('dapil')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suara_sah');
    }
};
