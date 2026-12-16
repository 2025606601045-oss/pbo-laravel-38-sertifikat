<?php

namespace App\Repositories;

use App\Contracts\SertifikatRepositoryInterface;
use App\Models\Sertifikat;
use Illuminate\Support\Collection;

class EloquentSertifikatRepository implements SertifikatRepositoryInterface
{
    // Mengambil seluruh data sertifikat dengan pencarian
    public function getAll(?string $search = null): Collection
    {
        return Sertifikat::with(['peserta', 'kegiatan'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nomor_sertifikat', 'like', "%{$search}%")
                        ->orWhereHas('peserta', function ($subQuery) use ($search) {
                            $subQuery->where('nama', 'like', "%{$search}%");
                        })
                        ->orWhereHas('kegiatan', function ($subQuery) use ($search) {
                            $subQuery->where('nama_kegiatan', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->get();
    }

    // Mencari sertifikat berdasarkan nomor
    public function findByNumber(string $nomor): ?Sertifikat
    {
        return Sertifikat::with(['peserta', 'kegiatan'])
            ->where('nomor_sertifikat', $nomor)
            ->first();
    }

    // Menambahkan sertifikat baru
    public function create(array $data): Sertifikat
    {
        return Sertifikat::create($data);
    }

    // Memperbarui data sertifikat
    public function update(
        Sertifikat $sertifikat,
        array $data
    ): bool {
        return $sertifikat->update($data);
    }

    // Menghapus sertifikat
    public function delete(Sertifikat $sertifikat): bool
    {
        return (bool) $sertifikat->delete();
    }

    // Mengambil sertifikat milik peserta tertentu
    public function findForParticipant(
        int $sertifikatId,
        string $email
    ): ?Sertifikat {
        return Sertifikat::with(['peserta', 'kegiatan'])
            ->where('id', $sertifikatId)
            ->whereHas('peserta', function ($query) use ($email) {
                $query->where('email', $email);
            })
            ->first();
    }
}
