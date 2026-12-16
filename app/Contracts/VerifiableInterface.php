<?php

namespace App\Contracts;

interface VerifiableInterface
{
    // Kontrak untuk memverifikasi sertifikat
    public function verify(string $nomorSertifikat): bool;
}
