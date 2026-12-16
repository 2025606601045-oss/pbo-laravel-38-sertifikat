<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerifikasiLog extends Model
{
    protected $table = 'verifikasi_logs';

    protected $fillable = [
        'sertifikat_id',
        'nomor_sertifikat',
        'status_verifikasi',
        'keterangan',
        'waktu_verifikasi',
    ];

    protected $casts = [
        'waktu_verifikasi' => 'datetime',
    ];

    public function sertifikat(): BelongsTo
    {
        return $this->belongsTo(Sertifikat::class);
    }
}