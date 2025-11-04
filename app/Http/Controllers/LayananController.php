<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function getAll()
    {
        return response()->json([
            'success' => true,
            'data' => Layanan::orderBy('created_at', 'desc')->get()
        ]);
    }

    public function show($id)
    {
        $layanan = Layanan::find($id);
        if (!$layanan) {
            return response()->json(['success' => false, 'message' => 'Layanan tidak ditemukan'], 404);
        }
        return response()->json(['success' => true, 'data' => $layanan]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        $layanan = Layanan::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Layanan berhasil ditambahkan!',
            'data' => $layanan
        ]);
    }

    public function update(Request $request, $id)
    {
        $layanan = Layanan::find($id);
        if (!$layanan) {
            return response()->json(['success' => false, 'message' => 'Layanan tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'nama_layanan' => 'required|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        $layanan->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Layanan berhasil diperbarui!',
            'data' => $layanan
        ]);
    }

    public function destroy($id)
    {
        $layanan = Layanan::find($id);
        if (!$layanan) {
            return response()->json(['success' => false, 'message' => 'Layanan tidak ditemukan'], 404);
        }

        $layanan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Layanan berhasil dihapus!'
        ]);
    }
}
