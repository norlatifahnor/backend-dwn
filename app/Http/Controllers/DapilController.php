<?php

namespace App\Http\Controllers;

use App\Models\Dapil;
use Illuminate\Http\Request;

class DapilController extends Controller
{
    /**
     * Tampilkan semua dapil.
     */
    public function index()
    {
        $dapil = Dapil::all();
        return response()->json($dapil, 200);
    }

    /**
     * Simpan dapil baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_dapil' => 'required|string|max:255|unique:dapil',
        ]);

        $dapil = Dapil::create($validated);

        return response()->json($dapil, 201);
    }

    /**
     * Tampilkan detail dapil berdasarkan ID.
     */
    public function show($id)
    {
        $dapil = Dapil::findOrFail($id);
        return response()->json($dapil, 200);
    }

    /**
     * Update data dapil.
     */
    public function update(Request $request, $id)
    {
        $dapil = Dapil::findOrFail($id);

        $validated = $request->validate([
            'nama_dapil' => 'required|string|max:255|unique:dapil,nama_dapil,' . $dapil->id,
        ]);

        $dapil->update($validated);

        return response()->json($dapil, 200);
    }

    /**
     * Hapus dapil.
     */
    public function destroy($id)
    {
        $dapil = Dapil::findOrFail($id);
        $dapil->delete();

        return response()->json(['message' => 'Dapil berhasil dihapus'], 200);
    }
}
