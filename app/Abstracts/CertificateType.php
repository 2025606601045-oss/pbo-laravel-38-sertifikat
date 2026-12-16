<?php

namespace App\Abstracts;

abstract class CertificateType
{
    // Method abstrak untuk nama jenis sertifikat
    abstract public function getLabel(): string;

    // Method abstrak untuk deskripsi sertifikat
    abstract public function getDescription(): string;

    // Method umum yang dapat digunakan class turunan
    public function getCertificateTitle(): string
    {
        return 'Sertifikat ' . $this->getLabel();
    }
}
