<?php

namespace App\Strategies;

use App\Contracts\CertificateDescriptionStrategy;
use App\Models\Sertifikat;

class CompetencyDescriptionStrategy implements CertificateDescriptionStrategy
{
    // Membuat deskripsi sertifikat kompetensi
    public function generateDescription(
        Sertifikat $sertifikat
    ): string {
        $namaPeserta = $sertifikat->peserta?->nama ?? 'Peserta';

        $namaKegiatan = $sertifikat->kegiatan?->nama_kegiatan
            ?? 'kegiatan';

        return $namaPeserta .
            ' telah menunjukkan kompetensi dan kemampuan dalam kegiatan ' .
            $namaKegiatan .
            ' yang diselenggarakan oleh UMPRI.';
    }
}
