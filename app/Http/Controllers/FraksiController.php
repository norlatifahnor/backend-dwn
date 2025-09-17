<?php

namespace App\Http\Controllers;

use App\Models\Fraksi;
use Illuminate\Http\Request;

class FraksiController extends Controller
{
    /**
     * Tampilkan semua fraksi.
     */
    public function index()
    {
        $fraksi = Fraksi::all();
        return response()->json($fraksi, 200);
    }

    /**
     * Simpan fraksi baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_fraksi' => 'required|string|max:255|unique:fraksi',
        ]);

        $fraksi = Fraksi::create($validated);

        return response()->json($fraksi, 201);
    }

    /**
     * Tampilkan detail fraksi berdasarkan ID.
     */
    public function show($id)
    {
        $fraksi = Fraksi::findOrFail($id);
        return response()->json($fraksi, 200);
    }

    /**
     * Update data fraksi.
     */
    public function update(Request $request, $id)
    {
        $fraksi = Fraksi::findOrFail($id);

        $validated = $request->validate([
            'nama_fraksi' => 'required|string|max:255|unique:fraksi,nama_fraksi,' . $fraksi->id,
        ]);

        $fraksi->update($validated);

        return response()->json($fraksi, 200);
    }

    /**
     * Hapus fraksi.
     */
    public function destroy($id)
    {
        $fraksi = Fraksi::findOrFail($id);
        $fraksi->delete();

        return response()->json(['message' => 'Fraksi berhasil dihapus'], 200);
    }
}
