<?php

namespace App\Services;

use App\Contracts\CertificateDescriptionStrategy;
use App\Models\Sertifikat;

class CertificateDescriptionContext
{
    // Menyimpan strategi yang sedang digunakan
    private CertificateDescriptionStrategy $strategy;

    // Constructor
    public function __construct(
        CertificateDescriptionStrategy $strategy
    ) {
        $this->strategy = $strategy;
    }

    // Mengganti strategi secara dinamis
    public function setStrategy(
        CertificateDescriptionStrategy $strategy
    ): void {
        $this->strategy = $strategy;
    }

    // Menghasilkan deskripsi berdasarkan strategi
    public function generateDescription(
        Sertifikat $sertifikat
    ): string {
        return $this->strategy->generateDescription($sertifikat);
    }
}
