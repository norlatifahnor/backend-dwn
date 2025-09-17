<?php

namespace App\Http\Controllers;

use App\Models\SuaraSah;
use Illuminate\Http\Request;

class SuaraSahController extends Controller
{
    /**
     * Tampilkan semua data suara sah.
     */
    public function index()
    {
        $suara = SuaraSah::with(['dewan', 'dapil'])->get();
        return response()->json($suara);
    }

    /**
     * Simpan data suara sah baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_dewan' => 'required|exists:anggota_dewan,id',
            'id_dapil' => 'required|exists:dapil,id',
            'jumlah_suara_sah' => 'required|integer|min:0',
        ]);

        $suara = SuaraSah::create($validated);

        return response()->json([
            'message' => 'Data suara sah berhasil ditambahkan',
            'data'    => $suara
        ], 201);
    }

    /**
     * Tampilkan detail suara sah.
     */
    public function show($id)
    {
        $suara = SuaraSah::with(['dewan', 'dapil'])->findOrFail($id);
        return response()->json($suara);
    }

    /**
     * Update data suara sah.
     */
    public function update(Request $request, $id)
    {
        $suara = SuaraSah::findOrFail($id);

        $validated = $request->validate([
            'id_dewan' => 'required|exists:anggota_dewan,id',
            'id_dapil' => 'required|exists:dapil,id',
            'jumlah_suara_sah' => 'required|integer|min:0',
        ]);

        $suara->update($validated);

        return response()->json([
            'message' => 'Data suara sah berhasil diperbarui',
            'data'    => $suara
        ]);
    }

    /**
     * Hapus data suara sah.
     */
    public function destroy($id)
    {
        $suara = SuaraSah::findOrFail($id);
        $suara->delete();

        return response()->json([
            'message' => 'Data suara sah berhasil dihapus'
        ]);
    }
}
