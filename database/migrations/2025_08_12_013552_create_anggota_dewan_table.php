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
        Schema::create('anggota', function (Blueprint $table) {
            $table->id(); // primary key
            $table->string('nama', 150);
            $table->string('username', 100)->unique();
            $table->string('password', 225);
            $table->string('nik', 20)->unique()->nullable();
            $table->string('email', 150)->unique()->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->string('kab_kota', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('kelurahan', 100)->nullable();
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('agama', 50)->nullable();
            $table->string('pendidikan_terakhir', 100)->nullable();
            $table->text('riwayat_pekerjaan')->nullable();
            $table->date('menjabat_sejak')->nullable();
            $table->string('foto')->nullable(); // bisa untuk path foto
            $table->unsignedBigInteger('fraksi_id')->nullable();
            $table->unsignedBigInteger('dapil_id')->nullable();
            $table->timestamps();

            // Foreign key opsional (kalau tabel fraksi & dapil sudah ada)
            // $table->foreign('fraksi_id')->references('id')->on('fraksi')->onDelete('set null');
            // $table->foreign('dapil_id')->references('id')->on('dapil')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggota');
    }
};
