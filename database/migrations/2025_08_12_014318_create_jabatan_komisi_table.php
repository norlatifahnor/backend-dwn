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
        Schema::create('jabatan_komisi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('anggota_id');
            $table->unsignedBigInteger('komisi_id');
            $table->string('jabatan');
            $table->string('periode');
            $table->timestamps();

            // Relasi (opsional, sesuaikan nama tabel aslinya)
            $table->foreign('anggota_id')->references('id')->on('anggota_dewan')->onDelete('cascade');
            $table->foreign('komisi_id')->references('id')->on('komisi')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jabatan_komisi');
    }
};
