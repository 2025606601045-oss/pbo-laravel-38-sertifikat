<?php

namespace App\Events;

use App\Models\Sertifikat;

class CertificateIssued
{
    // Menyimpan data sertifikat yang diterbitkan
    public function __construct(
        public readonly Sertifikat $sertifikat
    ) {
    }
}
