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
        Schema::create('keanggotaan_alat_kelengkapan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('anggota_id')->nullable();
            $table->string('nama_non_anggota')->nullable();
            $table->unsignedBigInteger('alat_kelengkapan_id');
            $table->unsignedBigInteger('jabatan_id');
            $table->string('periode');
            $table->timestamps();

            // Relasi ke anggota_dewan (nullable)
            $table->foreign('anggota_id')->references('id')->on('anggota_dewan')->onDelete('set null');

            // Relasi ke alat kelengkapan
            $table->foreign('alat_kelengkapan_id')->references('id')->on('alat_kelengkapan')->onDelete('cascade');

            // Relasi ke jabatan alat kelengkapan
            $table->foreign('jabatan_id')->references('id')->on('jabatan_alat_kelengkapan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keanggotaan_alat_kelengkapan');
    }
};
