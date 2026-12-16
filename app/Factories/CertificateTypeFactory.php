<?php

namespace App\Factories;

use App\Abstracts\CertificateType;
use App\CertificateTypes\ParticipationCert;
use App\CertificateTypes\CompetencyCert;
use InvalidArgumentException;

class CertificateTypeFactory
{
    // Membuat objek berdasarkan jenis sertifikat
    public static function make(string $jenis): CertificateType
    {
        $jenis = strtolower(trim($jenis));

        if (str_contains($jenis, 'partisipasi')) {
            return new ParticipationCert();
        }

        if (str_contains($jenis, 'kompetensi')) {
            return new CompetencyCert();
        }

        throw new InvalidArgumentException(
            'Jenis sertifikat tidak dikenal: ' . $jenis
        );
    }
}
