<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sertifikat extends Model
{
    protected $table = 'sertifikats';

    protected $fillable = [
        'peserta_id',
        'kegiatan_id',
        'nomor_sertifikat',
        'jenis_sertifikat',
        'tanggal_terbit',
        'qr_code',
        'status',
    ];

    // Relasi sertifikat dengan peserta
    public function peserta(): BelongsTo
    {
        return $this->belongsTo(Peserta::class);
    }

    // Relasi sertifikat dengan kegiatan
    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class);
    }

    // Relasi sertifikat dengan riwayat verifikasi
    public function verifikasiLogs(): HasMany
    {
        return $this->hasMany(VerifikasiLog::class, 'sertifikat_id');
    }
}
