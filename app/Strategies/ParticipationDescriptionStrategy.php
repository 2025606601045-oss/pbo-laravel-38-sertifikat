<?php

namespace App\Strategies;

use App\Contracts\CertificateDescriptionStrategy;
use App\Models\Sertifikat;

class ParticipationDescriptionStrategy implements CertificateDescriptionStrategy
{
    // Membuat deskripsi sertifikat partisipasi
    public function generateDescription(
        Sertifikat $sertifikat
    ): string {
        $namaPeserta = $sertifikat->peserta?->nama ?? 'Peserta';

        $namaKegiatan = $sertifikat->kegiatan?->nama_kegiatan
            ?? 'kegiatan';

        return $namaPeserta .
            ' telah berpartisipasi dan mengikuti kegiatan ' .
            $namaKegiatan .
            ' yang diselenggarakan oleh UMPRI.';
    }
}
