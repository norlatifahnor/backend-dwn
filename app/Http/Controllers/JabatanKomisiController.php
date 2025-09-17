<?php

namespace App\Http\Controllers;

use App\Models\JabatanKomisi;
use Illuminate\Http\Request;

class JabatanKomisiController extends Controller
{
    /**
     * Tampilkan semua data jabatan komisi.
     */
    public function index()
    {
        $data = JabatanKomisi::with(['anggotaDewan', 'komisi'])->get();
        return response()->json($data);
    }

    /**
     * Simpan data jabatan komisi baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggota_dewan,id',
            'komisi_id' => 'required|exists:komisi,id',
            'jabatan'   => 'required|string|max:150',
            'periode'   => 'required|string|max:50',
        ]);

        $jabatanKomisi = JabatanKomisi::create($validated);

        return response()->json([
            'message' => 'Jabatan komisi berhasil ditambahkan',
            'data'    => $jabatanKomisi->load(['anggotaDewan', 'komisi']),
        ], 201);
    }

    /**
     * Tampilkan detail satu data jabatan komisi.
     */
    public function show($id)
    {
        $jabatanKomisi = JabatanKomisi::with(['anggotaDewan', 'komisi'])->findOrFail($id);
        return response()->json($jabatanKomisi);
    }

    /**
     * Update data jabatan komisi.
     */
    public function update(Request $request, $id)
    {
        $jabatanKomisi = JabatanKomisi::findOrFail($id);

        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggota_dewan,id',
            'komisi_id'  => 'required|exists:komisi,id',
            'jabatan'    => 'required|string|max:150',
            'periode'    => 'required|string|max:50',
        ]);

        $jabatanKomisi->update($validated);

        return response()->json([
            'message' => 'Jabatan komisi berhasil diperbarui',
            'data'    => $jabatanKomisi->load(['anggotaDewan', 'komisi']),
        ]);
    }

    /**
     * Hapus data jabatan komisi.
     */
    public function destroy($id)
    {
        $jabatanKomisi = JabatanKomisi::findOrFail($id);
        $jabatanKomisi->delete();

        return response()->json([
            'message' => 'Jabatan komisi berhasil dihapus'
        ]);
    }
}
