<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Peserta extends Model
{
    protected $table = 'pesertas';

    // Data yang boleh diisi
    protected $fillable = [
        'nama',
        'npm',
        'email',
        'no_hp',
        'program_studi',
    ];

    // Relasi peserta dengan banyak sertifikat
    public function sertifikats(): HasMany
    {
        return $this->hasMany(Sertifikat::class, 'peserta_id');
    }
}
