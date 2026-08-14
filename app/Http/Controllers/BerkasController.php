<?php

namespace App\Http\Controllers;

use App\Models\Berkas;
use Illuminate\Http\Request;

class BerkasController extends Controller
{
    /**
     * Menampilkan seluruh data berkas untuk admin.
     */
    public function index()
    {
        $berkas = Berkas::with([
            'antrian.user',
            'antrian.layanan'
        ])
        ->orderBy('tanggal', 'desc')
        ->orderBy('berkas_id', 'desc')
        ->get();

        return response()->json([
            'success' => true,
            'data' => $berkas
        ]);
    }


    /**
     * Menampilkan detail berkas.
     */
    public function show($id)
    {
        $berkas = Berkas::with([
            'antrian.user',
            'antrian.layanan'
        ])->find($id);

        if (!$berkas) {
            return response()->json([
                'success' => false,
                'message' => 'Data berkas tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $berkas
        ]);
    }


    /**
     * Menambahkan data berkas.
     */
    public function store(Request $request)
    {
        $request->validate([
            'antrian_id' => [
                'required',
                'exists:antrian,antrian_id'
            ],

            'nama_berkas' => [
                'required',
                'string',
                'max:100'
            ],

            'catatan_admin' => [
                'nullable',
                'string'
            ],

            'status' => [
                'required',
                'in:menunggu,diverifikasi,kurang,selesai'
            ],

            'tanggal' => [
                'required',
                'date'
            ],
        ]);

        $berkas = Berkas::create([
            'antrian_id' => $request->antrian_id,
            'nama_berkas' => $request->nama_berkas,
            'catatan_admin' => $request->catatan_admin,
            'status' => $request->status,
            'tanggal' => $request->tanggal,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Berkas berhasil ditambahkan.',
            'data' => $berkas
        ], 201);
    }


    /**
     * Mengubah data berkas.
     *
     * Admin dapat mengubah:
     * - nama berkas
     * - catatan admin
     * - status
     * - tanggal
     */
    public function update(Request $request, $id)
    {
        $berkas = Berkas::find($id);

        if (!$berkas) {
            return response()->json([
                'success' => false,
                'message' => 'Data berkas tidak ditemukan.'
            ], 404);
        }

        $request->validate([
            'nama_berkas' => [
                'required',
                'string',
                'max:100'
            ],

            'catatan_admin' => [
                'nullable',
                'string'
            ],

            'status' => [
                'required',
                'in:menunggu,diverifikasi,kurang,selesai'
            ],

            'tanggal' => [
                'required',
                'date'
            ],
        ]);

        $berkas->update([
            'nama_berkas' => $request->nama_berkas,
            'catatan_admin' => $request->catatan_admin,
            'status' => $request->status,
            'tanggal' => $request->tanggal,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data berkas berhasil diperbarui.',
            'data' => $berkas
        ]);
    }


    /**
     * Menghapus data berkas.
     */
    public function destroy($id)
    {
        $berkas = Berkas::find($id);

        if (!$berkas) {
            return response()->json([
                'success' => false,
                'message' => 'Data berkas tidak ditemukan.'
            ], 404);
        }

        $berkas->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data berkas berhasil dihapus.'
        ]);
    }
}