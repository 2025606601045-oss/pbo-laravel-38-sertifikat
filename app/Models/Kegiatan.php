<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kegiatan extends Model
{
    protected $table = 'kegiatans';

    protected $fillable = [
        'nama_kegiatan',
        'jenis_kegiatan',
        'lokasi',
        'tanggal_mulai',
        'tanggal_selesai',
        'deskripsi',
        'status',
    ];

    // Relasi kegiatan dengan sertifikat
    public function sertifikats(): HasMany
    {
        return $this->hasMany(Sertifikat::class);
    }
}


