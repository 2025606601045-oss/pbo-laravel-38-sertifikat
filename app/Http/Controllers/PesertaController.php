<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PesertaController extends Controller
{
    // Menampilkan seluruh data dan mencari peserta
    public function index(Request $request)
    {
        $search = $request->input('search');

        $pesertas = Peserta::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('npm', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('admin.peserta.index', compact('pesertas', 'search'));
    }

    // Menampilkan formulir tambah peserta
    public function create()
    {
        return view('admin.peserta.create');
    }

    // Menyimpan peserta baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'npm' => 'required|string|max:50|unique:pesertas,npm',
            'email' => 'required|email|max:255|unique:pesertas,email',
            'no_hp' => 'nullable|string|max:20',
            'program_studi' => 'required|string|max:255',
        ]);

        Peserta::create($validated);

        return redirect()
            ->route('peserta.index')
            ->with('success', 'Data peserta berhasil ditambahkan!');
    }

    // Menampilkan formulir edit peserta
    public function edit(Peserta $peserta)
    {
        return view('admin.peserta.edit', compact('peserta'));
    }

    // Memperbarui data peserta
    public function update(Request $request, Peserta $peserta)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'npm' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pesertas', 'npm')->ignore($peserta->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('pesertas', 'email')->ignore($peserta->id),
            ],
            'no_hp' => 'nullable|string|max:20',
            'program_studi' => 'required|string|max:255',
        ]);

        $peserta->update($validated);

        return redirect()
            ->route('peserta.index')
            ->with('success', 'Data peserta berhasil diperbarui!');
    }

    // Menghapus data peserta
    public function destroy(Peserta $peserta)
    {
        $peserta->delete();

        return redirect()
            ->route('peserta.index')
            ->with('success', 'Data peserta berhasil dihapus!');
    }
}
