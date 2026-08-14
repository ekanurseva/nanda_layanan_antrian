<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    /**
     * Menampilkan daftar pengaduan.
     *
     * Admin:
     * - dapat melihat seluruh pengaduan.
     *
     * Masyarakat:
     * - hanya dapat melihat pengaduan miliknya sendiri.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Pengaduan::with('user');

        // Jika masyarakat, hanya tampilkan pengaduan miliknya
        if ($user && $user->role !== 'admin') {
            $query->where('user_id', $user->user_id);
        }

        $pengaduan = $query
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $pengaduan
        ]);
    }


    /**
     * Menampilkan detail pengaduan.
     */
    public function show(Request $request, $id)
    {
        $pengaduan = Pengaduan::with('user')
            ->find($id);

        if (!$pengaduan) {
            return response()->json([
                'success' => false,
                'message' => 'Pengaduan tidak ditemukan.'
            ], 404);
        }

        $user = $request->user();

        // Masyarakat hanya boleh melihat pengaduannya sendiri
        if (
            $user &&
            $user->role !== 'admin' &&
            $pengaduan->user_id != $user->user_id
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses terhadap pengaduan ini.'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $pengaduan
        ]);
    }


    /**
     * Membuat pengaduan baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string',
            'isi' => 'required|string',
        ]);

        $user = $request->user();

        // Ambil user_id dari user yang sedang login
        // Jika sistem masih menggunakan localStorage,
        // user_id dari request tetap dapat digunakan.
        $userId = $user
            ? $user->user_id
            : $request->user_id;

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'Pengguna belum login.'
            ], 401);
        }

        $pengaduan = Pengaduan::create([
            'user_id' => $userId,
            'judul' => $request->judul,
            'isi' => $request->isi,
            'created_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengaduan berhasil dikirim.',
            'data' => $pengaduan
        ], 201);
    }


    /**
     * Mengubah pengaduan milik masyarakat.
     */
    public function update(Request $request, $id)
    {
        $pengaduan = Pengaduan::find($id);

        if (!$pengaduan) {
            return response()->json([
                'success' => false,
                'message' => 'Pengaduan tidak ditemukan.'
            ], 404);
        }

        $user = $request->user();

        $userId = $user
            ? $user->user_id
            : $request->user_id;

        // Pastikan pengaduan hanya dapat diedit oleh pemiliknya
        if ($pengaduan->user_id != $userId) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk mengubah pengaduan ini.'
            ], 403);
        }

        $request->validate([
            'judul' => 'required|string',
            'isi' => 'required|string',
        ]);

        $pengaduan->update([
            'judul' => $request->judul,
            'isi' => $request->isi,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengaduan berhasil diperbarui.',
            'data' => $pengaduan
        ]);
    }


    /**
     * Menghapus pengaduan milik masyarakat.
     */
    public function destroy(Request $request, $id)
    {
        $pengaduan = Pengaduan::find($id);

        if (!$pengaduan) {
            return response()->json([
                'success' => false,
                'message' => 'Pengaduan tidak ditemukan.'
            ], 404);
        }

        $user = $request->user();

        $userId = $user
            ? $user->user_id
            : $request->user_id;

        // Pastikan hanya pemilik pengaduan yang dapat menghapus
        if ($pengaduan->user_id != $userId) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk menghapus pengaduan ini.'
            ], 403);
        }

        $pengaduan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pengaduan berhasil dihapus.'
        ]);
    }
}