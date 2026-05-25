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
        Schema::create('kegiatans', function (Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('program_studi')->default('Teknologi Informasi');
            $table->integer('tahun');
            $table->enum('kategori', ['Rekognisi', 'Kompetisi', 'Sertifikasi']);
            $table->date('tanggal');
            $table->enum('tingkat', ['International', 'Nasional', 'Provinsi', 'Kota', 'Lokal']);
            $table->string('kegiatan');
            $table->enum('kepesertaan', ['Individu', 'Kelompok']);
            $table->text('keterangan')->nullable();
            $table->string('surat_tugas')->nullable();
            $table->string('bukti_kegiatan')->nullable();
            $table->string('laporan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kegiatans');
    }
};
