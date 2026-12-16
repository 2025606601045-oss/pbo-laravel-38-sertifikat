<?php

namespace App\Contracts;

use App\Models\Sertifikat;
use Illuminate\Support\Collection;

interface SertifikatRepositoryInterface
{
    // Mengambil seluruh data sertifikat
    public function getAll(?string $search = null): Collection;

    // Mencari sertifikat berdasarkan nomor
    public function findByNumber(string $nomor): ?Sertifikat;

    // Menambahkan sertifikat baru
    public function create(array $data): Sertifikat;

    // Memperbarui sertifikat
    public function update(
        Sertifikat $sertifikat,
        array $data
    ): bool;

    // Menghapus sertifikat
    public function delete(Sertifikat $sertifikat): bool;

    // Mengambil sertifikat milik peserta tertentu
    public function findForParticipant(
        int $sertifikatId,
        string $email
    ): ?Sertifikat;
}

