<?php

namespace App\Http\Controllers;

use App\Models\JabatanAlatKelengkapan;
use Illuminate\Http\Request;

class JabatanAlatKelengkapanController extends Controller
{
    /**
     * Tampilkan semua data jabatan alat kelengkapan.
     */
    public function index()
    {
        $data = JabatanAlatKelengkapan::all();
        return response()->json($data);
    }

    /**
     * Simpan jabatan alat kelengkapan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_jabatan' => 'required|string|max:255',
        ]);

        $jabatan = JabatanAlatKelengkapan::create($validated);

        return response()->json([
            'message' => 'Jabatan alat kelengkapan berhasil ditambahkan',
            'data' => $jabatan,
        ], 201);
    }

    /**
     * Tampilkan detail jabatan alat kelengkapan berdasarkan id.
     */
    public function show($id)
    {
        $jabatan = JabatanAlatKelengkapan::findOrFail($id);
        return response()->json($jabatan);
    }

    /**
     * Update data jabatan alat kelengkapan.
     */
    public function update(Request $request, $id)
    {
        $jabatan = JabatanAlatKelengkapan::findOrFail($id);

        $validated = $request->validate([
            'nama_jabatan' => 'required|string|max:255',
        ]);

        $jabatan->update($validated);

        return response()->json([
            'message' => 'Jabatan alat kelengkapan berhasil diperbarui',
            'data' => $jabatan,
        ]);
    }

    /**
     * Hapus data jabatan alat kelengkapan.
     */
    public function destroy($id)
    {
        $jabatan = JabatanAlatKelengkapan::findOrFail($id);
        $jabatan->delete();

        return response()->json([
            'message' => 'Jabatan alat kelengkapan berhasil dihapus'
        ]);
    }
}
