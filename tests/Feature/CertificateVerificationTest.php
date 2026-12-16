<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

class CertificateVerificationTest extends TestCase
{
    use RefreshDatabase;

    // Menguji halaman utama
    public function test_halaman_utama_dapat_dibuka(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    // Menguji nomor sertifikat tidak valid
    public function test_nomor_sertifikat_tidak_valid(): void
    {
        $response = $this->get('/verifikasi/TEST-TIDAK-VALID');

        $response->assertStatus(200);

        $response->assertSee('SERTIFIKAT TIDAK DITEMUKAN');
    }

    // Membuat data peserta, kegiatan, dan sertifikat untuk pengujian
    private function buatSertifikat(string $status, string $nomor): void
    {
        $pesertaId = DB::table('pesertas')->insertGetId([
            'nama' => 'Andi Saputra',
            'npm' => 'TEST001',
            'email' => 'andi@test.com',
            'no_hp' => '081234567890',
            'program_studi' => 'Sistem Informasi',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $kegiatanId = DB::table('kegiatans')->insertGetId([
            'nama_kegiatan' => 'Pelatihan Desain Grafis',
            'jenis_kegiatan' => 'Pelatihan',
            'lokasi' => 'UMPRI',
            'tanggal_mulai' => '2026-12-15',
            'tanggal_selesai' => '2026-12-15',
            'deskripsi' => 'Pengujian sertifikat',
            'status' => 'Aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('sertifikats')->insert([
            'peserta_id' => $pesertaId,
            'kegiatan_id' => $kegiatanId,
            'nomor_sertifikat' => $nomor,
            'jenis_sertifikat' => 'Sertifikat Partisipasi',
            'tanggal_terbit' => '2026-12-16',
            'qr_code' => null,
            'status' => $status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // Menguji sertifikat yang masih aktif
    public function test_sertifikat_aktif_dinyatakan_valid(): void
    {
        $nomor = 'UMPRI-TEST-AKTIF-001';

        $this->buatSertifikat('Aktif', $nomor);

        $response = $this->get('/verifikasi/' . $nomor);

        $response->assertStatus(200);

        $response->assertSee('SERTIFIKAT VALID');

        $response->assertSee('Andi Saputra');
    }

    // Menguji sertifikat yang tidak aktif
    public function test_sertifikat_tidak_aktif(): void
    {
        $nomor = 'UMPRI-TEST-NONAKTIF-001';

        $this->buatSertifikat('Tidak Aktif', $nomor);

        $response = $this->get('/verifikasi/' . $nomor);

        $response->assertStatus(200);

        $response->assertSee('SERTIFIKAT TIDAK AKTIF');

        $response->assertSee('Andi Saputra');
    }
}
