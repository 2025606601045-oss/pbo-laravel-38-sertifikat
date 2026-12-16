<?php

namespace App\Http\Controllers;

use App\Models\Sertifikat;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Menampilkan laporan sertifikat
    public function index(Request $request)
    {
        $query = Sertifikat::with(['peserta', 'kegiatan']);

        // Pencarian berdasarkan nomor sertifikat,
        // nama peserta, atau nama kegiatan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nomor_sertifikat', 'like', "%{$search}%")
                    ->orWhereHas('peserta', function ($subQuery) use ($search) {
                        $subQuery->where('nama', 'like', "%{$search}%");
                    })
                    ->orWhereHas('kegiatan', function ($subQuery) use ($search) {
                        $subQuery->where('nama_kegiatan', 'like', "%{$search}%");
                    });
            });
        }

        // Filter tanggal mulai
        if ($request->filled('tanggal_dari')) {
            $query->whereDate(
                'tanggal_terbit',
                '>=',
                $request->tanggal_dari
            );
        }

        // Filter tanggal selesai
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate(
                'tanggal_terbit',
                '<=',
                $request->tanggal_sampai
            );
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Mengambil data laporan
        $sertifikats = (clone $query)
            ->latest()
            ->get();

        // Menghitung statistik berdasarkan hasil filter
        $totalSertifikat = (clone $query)->count();

        $sertifikatAktif = (clone $query)
            ->where('status', 'Aktif')
            ->count();

        $sertifikatTidakAktif = (clone $query)
            ->where('status', '!=', 'Aktif')
            ->count();

        return view('admin.laporan.index', compact(
            'sertifikats',
            'totalSertifikat',
            'sertifikatAktif',
            'sertifikatTidakAktif'
        ));
    }
}
