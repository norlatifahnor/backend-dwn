<?php

namespace App\Http\Controllers;

use App\Models\Komisi;
use Illuminate\Http\Request;

class KomisiController extends Controller
{
    /**
     * Tampilkan semua data komisi.
     */
    public function index()
    {
        $komisi = Komisi::all();
        return response()->json($komisi);
    }

    /**
     * Simpan komisi baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_komisi' => 'required|string|max:100|unique:komisi,nama_komisi',
        ]);

        $komisi = Komisi::create($validated);

        return response()->json([
            'message' => 'Komisi berhasil ditambahkan',
            'data'    => $komisi
        ], 201);
    }

    /**
     * Tampilkan detail satu komisi.
     */
    public function show($id)
    {
        $komisi = Komisi::findOrFail($id);
        return response()->json($komisi);
    }

    /**
     * Update komisi.
     */
    public function update(Request $request, $id)
    {
        $komisi = Komisi::findOrFail($id);

        $validated = $request->validate([
            'nama_komisi' => 'required|string|max:100|unique:komisi,nama_komisi,' . $komisi->id,
        ]);

        $komisi->update($validated);

        return response()->json([
            'message' => 'Komisi berhasil diperbarui',
            'data'    => $komisi
        ]);
    }

    /**
     * Hapus komisi.
     */
    public function destroy($id)
    {
        $komisi = Komisi::findOrFail($id);
        $komisi->delete();

        return response()->json([
            'message' => 'Komisi berhasil dihapus'
        ]);
    }
}
