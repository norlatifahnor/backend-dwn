<?php

namespace App\Http\Controllers;

use App\Models\AlatKelengkapan;
use Illuminate\Http\Request;

class AlatKelengkapanController extends Controller
{
    /**
     * Tampilkan semua data alat kelengkapan.
     */
    public function index()
    {
        $data = AlatKelengkapan::all();
        return response()->json($data);
    }

    /**
     * Simpan data baru ke tabel alat_kelengkapan.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_alat_kelengkapan' => 'required|string|max:100',
        ]);

        $alat = AlatKelengkapan::create([
            'nama_alat_kelengkapan' => $request->nama_alat_kelengkapan,
        ]);

        return response()->json([
            'message' => 'Alat kelengkapan berhasil ditambahkan',
            'data' => $alat
        ], 201);
    }

    /**
     * Tampilkan detail alat kelengkapan berdasarkan ID.
     */
    public function show($id)
    {
        $alat = AlatKelengkapan::findOrFail($id);
        return response()->json($alat);
    }

    /**
     * Update data alat kelengkapan.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_alat_kelengkapan' => 'required|string|max:100',
        ]);

        $alat = AlatKelengkapan::findOrFail($id);
        $alat->update([
            'nama_alat_kelengkapan' => $request->nama_alat_kelengkapan,
        ]);

        return response()->json([
            'message' => 'Alat kelengkapan berhasil diupdate',
            'data' => $alat
        ]);
    }

    /**
     * Hapus data alat kelengkapan.
     */
    public function destroy($id)
    {
        $alat = AlatKelengkapan::findOrFail($id);
        $alat->delete();

        return response()->json([
            'message' => 'Alat kelengkapan berhasil dihapus'
        ]);
    }
}
