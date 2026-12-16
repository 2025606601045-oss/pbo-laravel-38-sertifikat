<?php

namespace App\Http\Controllers;

use App\Models\Sertifikat;
use App\Models\Peserta;
use App\Models\Kegiatan;
use App\Models\VerifikasiLog;

use App\Contracts\SertifikatRepositoryInterface;

use App\Events\CertificateIssued;

use App\Services\CertificateVerifier;
use App\Services\CertificateDescriptionContext;

use App\Traits\GeneratesCertificateNumber;

use App\Factories\CertificateTypeFactory;

use App\Strategies\ParticipationDescriptionStrategy;
use App\Strategies\CompetencyDescriptionStrategy;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use SimpleSoftwareIO\QrCode\Facades\QrCode;

use InvalidArgumentException;

class SertifikatController extends Controller
{
    // Menggunakan Trait untuk membuat nomor sertifikat
    use GeneratesCertificateNumber;

    // Menampilkan daftar sertifikat menggunakan Repository
    public function index(
        Request $request,
        SertifikatRepositoryInterface $repository
    ) {
        $search = $request->input('search');

        $sertifikats = $repository->getAll($search);

        return view('admin.sertifikat.index', compact(
            'sertifikats',
            'search'
        ));
    }

    // Menampilkan formulir penerbitan
    public function create()
    {
        $pesertas = Peserta::orderBy('nama')->get();
        $kegiatans = Kegiatan::orderBy('nama_kegiatan')->get();

        return view('admin.sertifikat.create', compact(
            'pesertas',
            'kegiatans'
        ));
    }

    // Menyimpan sertifikat menggunakan Factory, Trait, Repository, dan Event
    public function store(
        Request $request,
        SertifikatRepositoryInterface $repository
    ) {
        $validated = $request->validate([
            'peserta_id' => 'required|exists:pesertas,id',
            'kegiatan_id' => 'required|exists:kegiatans,id',
            'jenis_sertifikat' => 'required|string|max:255',
            'tanggal_terbit' => 'required|date',
            'status' => 'required|string|max:50',
        ]);

        // Membuat objek jenis sertifikat menggunakan Factory
        try {
            $certificateType = CertificateTypeFactory::make(
                $validated['jenis_sertifikat']
            );

            $validated['jenis_sertifikat'] =
                $certificateType->getCertificateTitle();

        } catch (InvalidArgumentException $exception) {
            return back()
                ->withErrors([
                    'jenis_sertifikat' => $exception->getMessage()
                ])
                ->withInput();
        }

        // Membuat nomor sertifikat menggunakan Trait
        $nomor = $this->generateCertificateNumber();

        $validated['nomor_sertifikat'] = $nomor;

        // Membuat URL halaman verifikasi
        $urlVerifikasi = route('sertifikat.verifikasi', [
            'nomor' => $nomor
        ]);

        // Membuat QR Code dalam format SVG
        $qrCode = QrCode::format('svg')
            ->size(300)
            ->margin(2)
            ->generate($urlVerifikasi);

        // Menyimpan file QR Code
        $namaFile = 'qrcodes/' . $nomor . '.svg';

        Storage::disk('public')->put($namaFile, $qrCode);

        $validated['qr_code'] = $namaFile;

        // Menyimpan data melalui Repository
        $sertifikat = $repository->create($validated);

        // Menjalankan Event setelah sertifikat berhasil disimpan
        event(new CertificateIssued($sertifikat));

        return redirect()
            ->route('sertifikat.index')
            ->with('success', 'Sertifikat dan QR Code berhasil diterbitkan!');
    }

    // Menampilkan formulir edit
    public function edit(Sertifikat $sertifikat)
    {
        $pesertas = Peserta::orderBy('nama')->get();
        $kegiatans = Kegiatan::orderBy('nama_kegiatan')->get();

        return view('admin.sertifikat.edit', compact(
            'sertifikat',
            'pesertas',
            'kegiatans'
        ));
    }

    // Memperbarui sertifikat menggunakan Repository
    public function update(
        Request $request,
        Sertifikat $sertifikat,
        SertifikatRepositoryInterface $repository
    ) {
        $validated = $request->validate([
            'peserta_id' => 'required|exists:pesertas,id',
            'kegiatan_id' => 'required|exists:kegiatans,id',
            'jenis_sertifikat' => 'required|string|max:255',
            'tanggal_terbit' => 'required|date',
            'status' => 'required|string|max:50',
        ]);

        $repository->update($sertifikat, $validated);

        return redirect()
            ->route('sertifikat.index')
            ->with('success', 'Sertifikat berhasil diperbarui!');
    }

    // Menghapus sertifikat beserta QR Code
    public function destroy(
        Sertifikat $sertifikat,
        SertifikatRepositoryInterface $repository
    ) {
        if ($sertifikat->qr_code) {
            Storage::disk('public')->delete($sertifikat->qr_code);
        }

        $repository->delete($sertifikat);

        return redirect()
            ->route('sertifikat.index')
            ->with('success', 'Sertifikat berhasil dihapus!');
    }

    // Memverifikasi sertifikat dan mencatat riwayat pemeriksaan
    public function verifikasi(
        $nomor,
        CertificateVerifier $verifier,
        SertifikatRepositoryInterface $repository
    ) {
        $sertifikat = $repository->findByNumber($nomor);

        try {
            $isValid = $verifier->verify($nomor);

            $statusVerifikasi = 'valid';
            $keterangan = 'Sertifikat berhasil diverifikasi dan dinyatakan valid.';

        } catch (\App\Exceptions\InvalidCertificateException $exception) {
            $isValid = false;

            $statusVerifikasi = 'tidak_valid';
            $keterangan = $exception->getMessage();
        }

        // Menyimpan riwayat verifikasi ke database
        VerifikasiLog::create([
            'sertifikat_id' => $sertifikat?->id,
            'nomor_sertifikat' => $nomor,
            'status_verifikasi' => $statusVerifikasi,
            'keterangan' => $keterangan,
            'waktu_verifikasi' => now(),
        ]);

        return view('verifikasi', compact(
            'sertifikat',
            'isValid'
        ));
    }

    // Menampilkan sertifikat untuk dicetak menggunakan Strategy Pattern
    public function cetak(
        Sertifikat $sertifikat,
        SertifikatRepositoryInterface $repository
    ) {
        // Mengambil sertifikat milik peserta yang sedang login
        $dataSertifikat = $repository->findForParticipant(
            $sertifikat->id,
            auth()->user()->email
        );

        // Memeriksa hak akses peserta
        if (!$dataSertifikat) {
            abort(403, 'Anda tidak memiliki akses ke sertifikat ini.');
        }

        // Memilih strategi berdasarkan jenis sertifikat
        if (
            str_contains(
                strtolower($dataSertifikat->jenis_sertifikat),
                'kompetensi'
            )
        ) {
            $strategy = new CompetencyDescriptionStrategy();
        } else {
            $strategy = new ParticipationDescriptionStrategy();
        }

        // Membuat Context dengan strategi yang dipilih
        $context = new CertificateDescriptionContext($strategy);

        // Menghasilkan deskripsi berdasarkan strategi
        $deskripsi = $context->generateDescription($dataSertifikat);

        // Menampilkan halaman cetak sertifikat
        return view('peserta.sertifikat-cetak', [
            'sertifikat' => $dataSertifikat,
            'deskripsi' => $deskripsi
        ]);
    }
}
