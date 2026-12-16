<?php

namespace App\Services;

use App\Contracts\VerifiableInterface;
use App\Models\Sertifikat;
use App\ValueObjects\CertificateNumber;
use InvalidArgumentException;

class CertificateVerifier implements VerifiableInterface
{
    // Memeriksa nomor dan status sertifikat
    public function verify(string $nomorSertifikat): bool
    {
        try {
            // Membuat objek nomor sertifikat
            $certificateNumber = new CertificateNumber(
                $nomorSertifikat
            );

            // Mengambil nomor melalui getter
            $nomor = $certificateNumber->getValue();

            // Memeriksa data sertifikat di database
            return Sertifikat::where(
                'nomor_sertifikat',
                $nomor
            )
                ->where('status', 'Aktif')
                ->exists();

        } catch (InvalidArgumentException $exception) {

            // Nomor tidak valid dianggap tidak ditemukan
            return false;
        }
    }
}
