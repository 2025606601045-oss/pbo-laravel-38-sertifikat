<?php


namespace App\Traits;

use App\Models\Sertifikat;
use Illuminate\Support\Str;

trait GeneratesCertificateNumber
{
    // Membuat nomor sertifikat yang unik
    protected function generateCertificateNumber(): string
    {
        do {
            $nomor = 'UMPRI-' .
                now()->format('Ymd') . '-' .
                strtoupper(Str::random(8));

        } while (
            Sertifikat::where('nomor_sertifikat', $nomor)->exists()
        );

        return $nomor;
    }
}
