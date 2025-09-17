<?php

namespace App\Http\Controllers;

use App\Models\KeanggotaanAlatKelengkapan;
use Illuminate\Http\Request;

class KeanggotaanAlatKelengkapanController extends Controller
{
    /**
     * Tampilkan semua data keanggotaan alat kelengkapan.
     */
    public function index()
    {
        $data = KeanggotaanAlatKelengkapan::with(['anggota', 'alatKelengkapan', 'jabatan'])->get();
        return response()->json($data);
    }

    /**
     * Simpan data keanggotaan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id'          => 'nullable|exists:anggota_dewan,id',
            'nama_non_anggota'    => 'nullable|string|max:150',
            'alat_kelengkapan_id' => 'required|exists:alat_kelengkapan,id',
            'jabatan_id'          => 'required|exists:jabatan_alat_kelengkapan,id',
            'periode'             => 'required|string|max:20',
        ]);

        $keanggotaan = KeanggotaanAlatKelengkapan::create($validated);

        return response()->json([
            'message' => 'Data keanggotaan berhasil ditambahkan',
            'data'    => $keanggotaan->load(['anggota', 'alatKelengkapan', 'jabatan']),
        ], 201);
    }

    /**
     * Tampilkan detail keanggotaan berdasarkan ID.
     */
    public function show($id)
    {
        $keanggotaan = KeanggotaanAlatKelengkapan::with(['anggota', 'alatKelengkapan', 'jabatan'])->findOrFail($id);
        return response()->json($keanggotaan);
    }

    /**
     * Update data keanggotaan.
     */
    public function update(Request $request, $id)
    {
        $keanggotaan = KeanggotaanAlatKelengkapan::findOrFail($id);

        $validated = $request->validate([
            'anggota_id'          => 'nullable|exists:anggota_dewan,id',
            'nama_non_anggota'    => 'nullable|string|max:150',
            'alat_kelengkapan_id' => 'required|exists:alat_kelengkapan,id',
            'jabatan_id'          => 'required|exists:jabatan_alat_kelengkapan,id',
            'periode'             => 'required|string|max:20',
        ]);

        $keanggotaan->update($validated);

        return response()->json([
            'message' => 'Data keanggotaan berhasil diperbarui',
            'data'    => $keanggotaan->load(['anggota', 'alatKelengkapan', 'jabatan']),
        ]);
    }

    /**
     * Hapus data keanggotaan.
     */
    public function destroy($id)
    {
        $keanggotaan = KeanggotaanAlatKelengkapan::findOrFail($id);
        $keanggotaan->delete();

        return response()->json([
            'message' => 'Data keanggotaan berhasil dihapus'
        ]);
    }
}
