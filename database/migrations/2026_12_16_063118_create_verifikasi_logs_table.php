<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verifikasi_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sertifikat_id')
                ->nullable()
                ->constrained('sertifikats')
                ->nullOnDelete();

            $table->string('nomor_sertifikat');
            $table->string('status_verifikasi');
            $table->text('keterangan')->nullable();
            $table->timestamp('waktu_verifikasi')->useCurrent();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verifikasi_logs');
    }
};
