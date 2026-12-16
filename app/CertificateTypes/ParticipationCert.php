<?php

namespace App\CertificateTypes;

use App\Abstracts\CertificateType;

class ParticipationCert extends CertificateType
{
    // Nama jenis sertifikat
    public function getLabel(): string
    {
        return 'Partisipasi';
    }

    // Deskripsi sertifikat
    public function getDescription(): string
    {
        return 'Sertifikat diberikan kepada peserta yang telah mengikuti kegiatan.';
    }
}
