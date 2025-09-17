<?php

namespace App\Http\Controllers;

use App\Models\KategoriArsip;
use Illuminate\Http\Request;

class KategoriArsipController extends Controller
{
    /**
     * Tampilkan semua kategori arsip.
     */
    public function index()
    {
        $kategori = KategoriArsip::all();
        return response()->json($kategori);
    }

    /**
     * Simpan kategori arsip baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:150',
            'deskripsi'     => 'nullable|string',
        ]);

        $kategori = KategoriArsip::create($validated);

        return response()->json([
            'message' => 'Kategori arsip berhasil ditambahkan',
            'data'    => $kategori,
        ], 201);
    }

    /**
     * Tampilkan detail kategori arsip berdasarkan ID.
     */
    public function show($id)
    {
        $kategori = KategoriArsip::findOrFail($id);
        return response()->json($kategori);
    }

    /**
     * Update kategori arsip.
     */
    public function update(Request $request, $id)
    {
        $kategori = KategoriArsip::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:150',
            'deskripsi'     => 'nullable|string',
        ]);

        $kategori->update($validated);

        return response()->json([
            'message' => 'Kategori arsip berhasil diperbarui',
            'data'    => $kategori,
        ]);
    }

    /**
     * Hapus kategori arsip.
     */
    public function destroy($id)
    {
        $kategori = KategoriArsip::findOrFail($id);
        $kategori->delete();

        return response()->json([
            'message' => 'Kategori arsip berhasil dihapus'
        ]);
    }
}
