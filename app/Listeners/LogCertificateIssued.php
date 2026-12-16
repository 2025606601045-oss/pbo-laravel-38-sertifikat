<?php

namespace App\Listeners;

use App\Events\CertificateIssued;
use Illuminate\Support\Facades\Log;

class LogCertificateIssued
{
    // Mencatat aktivitas penerbitan sertifikat
    public function handle(CertificateIssued $event): void
    {
        Log::info('Sertifikat berhasil diterbitkan', [
            'id_sertifikat' => $event->sertifikat->id,
            'nomor_sertifikat' => $event->sertifikat->nomor_sertifikat,
            'peserta_id' => $event->sertifikat->peserta_id,
            'waktu_penerbitan' => now()->toDateTimeString(),
        ]);
    }
}
