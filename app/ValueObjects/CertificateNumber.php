<?php

namespace App\ValueObjects;

use InvalidArgumentException;

final class CertificateNumber
{
    // Property private untuk melindungi data
    private string $value;

    // Constructor
    public function __construct(string $value)
    {
        $this->setValue($value);
    }

    // Setter untuk mengubah nomor sertifikat
    public function setValue(string $value): void
    {
        $value = trim($value);

        if ($value === '') {
            throw new InvalidArgumentException(
                'Nomor sertifikat tidak boleh kosong.'
            );
        }

        if (strlen($value) > 100) {
            throw new InvalidArgumentException(
                'Nomor sertifikat terlalu panjang.'
            );
        }

        $this->value = $value;
    }

    // Getter untuk mengambil nomor sertifikat
    public function getValue(): string
    {
        return $this->value;
    }
}
