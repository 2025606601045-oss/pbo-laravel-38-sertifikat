<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    // Menampilkan data kegiatan dan fitur pencarian
    public function index(Request $request)
    {
        $search = $request->input('search');

        $kegiatans = Kegiatan::query()
            ->when($search, function ($query, $search) {
                $query->where('nama_kegiatan', 'like', "%{$search}%")
                    ->orWhere('jenis_kegiatan', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        return view('admin.kegiatan.index', compact('kegiatans', 'search'));
    }

    // Menampilkan formulir tambah kegiatan
    public function create()
    {
        return view('admin.kegiatan.create');
    }

    // Menyimpan kegiatan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'jenis_kegiatan' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'deskripsi' => 'nullable|string',
            'status' => 'required|string|max:50',
        ]);

        Kegiatan::create($validated);

        return redirect()
            ->route('kegiatan.index')
            ->with('success', 'Data kegiatan berhasil ditambahkan!');
    }

    // Menampilkan formulir edit kegiatan
    public function edit(Kegiatan $kegiatan)
    {
        return view('admin.kegiatan.edit', compact('kegiatan'));
    }

    // Memperbarui data kegiatan
    public function update(Request $request, Kegiatan $kegiatan)
    {
        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'jenis_kegiatan' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'deskripsi' => 'nullable|string',
            'status' => 'required|string|max:50',
        ]);

        $kegiatan->update($validated);

        return redirect()
            ->route('kegiatan.index')
            ->with('success', 'Data kegiatan berhasil diperbarui!');
    }

    // Menghapus data kegiatan
    public function destroy(Kegiatan $kegiatan)
    {
        $kegiatan->delete();

        return redirect()
            ->route('kegiatan.index')
            ->with('success', 'Data kegiatan berhasil dihapus!');
    }
}
