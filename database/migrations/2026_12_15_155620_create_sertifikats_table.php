<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sertifikats', function (Blueprint $table) {
            $table->id();

            // Relasi dengan tabel peserta
            $table->foreignId('peserta_id')
                ->constrained('pesertas')
                ->cascadeOnDelete();

            // Relasi dengan tabel kegiatan
            $table->foreignId('kegiatan_id')
                ->constrained('kegiatans')
                ->cascadeOnDelete();

            // Informasi sertifikat
            $table->string('nomor_sertifikat')->unique();
            $table->string('jenis_sertifikat');
            $table->date('tanggal_terbit');
            $table->string('qr_code')->nullable();
            $table->string('status')->default('Aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sertifikats');
    }
};

