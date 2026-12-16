<?php

namespace App\CertificateTypes;

use App\Abstracts\CertificateType;

class CompetencyCert extends CertificateType
{
    // Nama jenis sertifikat
    public function getLabel(): string
    {
        return 'Kompetensi';
    }

    // Deskripsi sertifikat
    public function getDescription(): string
    {
        return 'Sertifikat diberikan kepada peserta yang telah menunjukkan kemampuan atau kompetensi tertentu.';
    }
}
