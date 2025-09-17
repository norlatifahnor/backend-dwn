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
        Schema::create('arsip', function (Blueprint $table) {
            $table->id();
            $table->string('judul_arsip');
            $table->text('deskripsi')->nullable();
            $table->string('nama_file'); 
            $table->unsignedBigInteger('kategori_id')->nullable();
            $table->unsignedBigInteger('komisi_id')->nullable();
            $table->date('tanggal_upload')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('alat_kelengkapan_id')->nullable();
            $table->timestamps();

            // Foreign key jika tabel lain sudah ada
            $table->foreign('kategori_id')->references('id')->on('kategori')->onDelete('set null');
            $table->foreign('komisi_id')->references('id')->on('komisi')->onDelete('set null');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('alat_kelengkapan_id')->references('id')->on('alat_kelengkapan')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arsip');
    }
};
