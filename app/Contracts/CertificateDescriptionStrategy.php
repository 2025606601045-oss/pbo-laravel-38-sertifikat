<?php

namespace App\Contracts;

use App\Models\Sertifikat;

interface CertificateDescriptionStrategy
{
    // Kontrak untuk membuat deskripsi sertifikat
    public function generateDescription(
        Sertifikat $sertifikat
    ): string;
}
