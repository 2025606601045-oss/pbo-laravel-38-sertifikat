<?php

namespace App\Services;

use App\Contracts\VerifiableInterface;
use App\Models\Sertifikat;
use App\ValueObjects\CertificateNumber;
use App\Exceptions\InvalidCertificateException;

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
            $sertifikat = Sertifikat::where(
                'nomor_sertifikat',
                $nomor
            )
                ->where('status', 'Aktif')
                ->exists();

            // Jika sertifikat tidak ditemukan atau tidak aktif
            if (!$sertifikat) {
                throw new InvalidCertificateException(
                    'Sertifikat tidak ditemukan atau sudah tidak aktif.'
                );
            }

            return true;

        } catch (\InvalidArgumentException $exception) {

            throw new InvalidCertificateException(
                'Format nomor sertifikat tidak valid.'
            );
        }
    }
}
