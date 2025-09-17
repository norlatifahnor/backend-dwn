<?php

namespace App\Http\Controllers;

use App\Models\AnggotaDewan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AnggotaDewanController extends Controller
{
    /**
     * Tampilkan semua anggota.
     */
    public function index()
    {
        $anggota = AnggotaDewan::with(['fraksi', 'dapil'])->get();
        return response()->json($anggota, 200);
    }

    /**
     * Tambah anggota baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'username' => 'required|string|max:100|unique:anggota',
            'password' => 'required|string|min:6',
            'nik' => 'nullable|string|max:20|unique:anggota',
            'email' => 'nullable|email|max:150|unique:anggota',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'kab_kota' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kelurahan' => 'nullable|string|max:100',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'agama' => 'nullable|string|max:50',
            'pendidikan_terakhir' => 'nullable|string|max:100',
            'riwayat_pekerjaan' => 'nullable|string',
            'menjabat_sejak' => 'nullable|date',
            'foto' => 'nullable|string',
            'fraksi_id' => 'nullable|exists:fraksi,id',
            'dapil_id' => 'nullable|exists:dapil,id',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $anggota = AnggotaDewan::create($validated);

        return response()->json($anggota, 201);
    }

    /**
     * Detail anggota by ID.
     */
    public function show($id)
    {
        $anggota = AnggotaDewan::with(['fraksi', 'dapil'])->findOrFail($id);
        return response()->json($anggota, 200);
    }

    /**
     * Update data anggota.
     */
    public function update(Request $request, $id)
    {
        $anggota = AnggotaDewan::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'sometimes|string|max:150',
            'username' => 'sometimes|string|max:100|unique:anggota,username,' . $anggota->id,
            'password' => 'nullable|string|min:6',
            'nik' => 'nullable|string|max:20|unique:anggota,nik,' . $anggota->id,
            'email' => 'nullable|email|max:150|unique:anggota,email,' . $anggota->id,
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'kab_kota' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kelurahan' => 'nullable|string|max:100',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'agama' => 'nullable|string|max:50',
            'pendidikan_terakhir' => 'nullable|string|max:100',
            'riwayat_pekerjaan' => 'nullable|string',
            'menjabat_sejak' => 'nullable|date',
            'foto' => 'nullable|string',
            'fraksi_id' => 'nullable|exists:fraksi,id',
            'dapil_id' => 'nullable|exists:dapil,id',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $anggota->update($validated);

        return response()->json($anggota, 200);
    }

    /**
     * Hapus anggota.
     */
    public function destroy($id)
    {
        $anggota = AnggotaDewan::findOrFail($id);
        $anggota->delete();

        return response()->json(['message' => 'Anggota berhasil dihapus'], 200);
    }
}
