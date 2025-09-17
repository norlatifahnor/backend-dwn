<?php

namespace App\Http\Controllers;

use App\Models\JabatanUmum;
use Illuminate\Http\Request;

class JabatanUmumController extends Controller
{
    /**
     * Tampilkan semua data jabatan umum.
     */
    public function index()
    {
        $data = JabatanUmum::with('anggotaDewan')->get();
        return response()->json($data);
    }

    /**
     * Simpan data jabatan umum baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggota_dewan,id',
            'jabatan'    => 'required|string|max:150',
            'periode'    => 'required|string|max:50',
        ]);

        $jabatanUmum = JabatanUmum::create($validated);

        return response()->json([
            'message' => 'Jabatan umum berhasil ditambahkan',
            'data'    => $jabatanUmum->load('anggotaDewan'),
        ], 201);
    }

    /**
     * Tampilkan detail satu jabatan umum.
     */
    public function show($id)
    {
        $jabatanUmum = JabatanUmum::with('anggotaDewan')->findOrFail($id);
        return response()->json($jabatanUmum);
    }

    /**
     * Update data jabatan umum.
     */
    public function update(Request $request, $id)
    {
        $jabatanUmum = JabatanUmum::findOrFail($id);

        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggota_dewan,id',
            'jabatan'    => 'required|string|max:150',
            'periode'    => 'required|string|max:50',
        ]);

        $jabatanUmum->update($validated);

        return response()->json([
            'message' => 'Jabatan umum berhasil diperbarui',
            'data'    => $jabatanUmum->load('anggotaDewan'),
        ]);
    }

    /**
     * Hapus data jabatan umum.
     */
    public function destroy($id)
    {
        $jabatanUmum = JabatanUmum::findOrFail($id);
        $jabatanUmum->delete();

        return response()->json([
            'message' => 'Jabatan umum berhasil dihapus'
        ]);
    }
}
