<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AntrianController extends Controller
{
    /**
     * Menampilkan data antrian.
     *
     * Admin:
     * - Melihat seluruh data antrian.
     *
     * Masyarakat:
     * - Hanya melihat antrian miliknya sendiri.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Antrian::with([
            'user',
            'layanan'
        ]);

        // Jika masyarakat, hanya tampilkan antrian miliknya
        if ($user->role !== 'admin') {
            $query->where('user_id', $user->user_id);
        }

        $antrian = $query
            ->orderBy('tanggal', 'desc')
            ->orderBy('no_antrian', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $antrian
        ]);
    }


    /**
     * Menampilkan detail satu antrian.
     *
     * Admin:
     * - Dapat melihat semua antrian.
     *
     * Masyarakat:
     * - Hanya dapat melihat antrian miliknya.
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();

        $antrian = Antrian::with([
            'layanan',
            'user',
            'berkas'
        ])->find($id);

        if (!$antrian) {
            return response()->json([
                'success' => false,
                'message' => 'Data antrian tidak ditemukan'
            ], 404);
        }

        // Masyarakat hanya boleh melihat antrian miliknya
        if (
            $user->role !== 'admin' &&
            $antrian->user_id !== $user->user_id
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke antrian ini.'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $antrian
        ]);
    }


    /**
     * Menambahkan antrian baru.
     *
     * User ID diambil dari session login Laravel,
     * bukan dari request frontend.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        // Pastikan user sudah login
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Anda harus login terlebih dahulu.'
            ], 401);
        }

        // Validasi hanya layanan_id
        $request->validate([
            'layanan_id' => 'required|exists:layanan,layanan_id',
        ]);

        $tanggal = Carbon::today();

        // Ambil antrian terakhir berdasarkan layanan dan tanggal
        $lastQueue = Antrian::where('layanan_id', $request->layanan_id)
            ->whereDate('tanggal', $tanggal)
            ->orderByDesc('no_antrian')
            ->first();

        $nextNumber = $lastQueue
            ? $lastQueue->no_antrian + 1
            : 1;

        // Ambil data layanan
        $layanan = Layanan::find($request->layanan_id);

        // Membuat prefix dari 2 huruf pertama nama layanan
        $prefix = strtoupper(
            substr(
                preg_replace(
                    '/[^A-Za-z]/',
                    '',
                    $layanan->nama_layanan
                ),
                0,
                2
            )
        );

        // Format nomor antrian
        // Contoh: LK-01
        $formattedNumber = sprintf(
            "%s-%02d",
            $prefix,
            $nextNumber
        );

        // Cek apakah user sudah memiliki
        // antrian aktif hari ini pada layanan yang sama
        $exists = Antrian::where('user_id', $user->user_id)
            ->where('layanan_id', $request->layanan_id)
            ->whereDate('tanggal', $tanggal)
            ->whereIn('status', [
                'menunggu',
                'diproses'
            ])
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil antrian: Anda sudah memiliki antrian aktif hari ini.'
            ], 400);
        }

        // Simpan data antrian
        // user_id berasal dari session login
        $antrian = Antrian::create([
            'user_id' => $user->user_id,
            'layanan_id' => $request->layanan_id,
            'no_antrian' => $nextNumber,
            'status' => 'menunggu',
            'tanggal' => $tanggal,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil antrian!',
            'data' => [
                'antrian_id' => $antrian->antrian_id,
                'layanan' => $layanan->nama_layanan,
                'no_antrian' => $formattedNumber,
                'status' => $antrian->status,
                'tanggal' => $antrian->tanggal,
            ]
        ], 201);
    }


    /**
     * Update status antrian.
     *
     * Digunakan oleh admin.
     */
    public function update(Request $request, $id)
    {
        $antrian = Antrian::find($id);

        if (!$antrian) {
            return response()->json([
                'success' => false,
                'message' => 'Data antrian tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai',
        ]);

        $antrian->update([
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status antrian diperbarui',
            'data' => $antrian->load([
                'user',
                'layanan'
            ])
        ]);
    }


    /**
     * Menghapus antrian.
     *
     * Digunakan oleh admin.
     */
    public function destroy($id)
    {
        $antrian = Antrian::find($id);

        if (!$antrian) {
            return response()->json([
                'success' => false,
                'message' => 'Data antrian tidak ditemukan'
            ], 404);
        }

        $antrian->delete();

        return response()->json([
            'success' => true,
            'message' => 'Antrian berhasil dihapus'
        ]);
    }


    /**
     * Memproses antrian berikutnya berdasarkan FIFO.
     *
     * Digunakan oleh admin.
     */
    public function nextQueue(Request $request)
    {
        $request->validate([
            'layanan_id' => 'required|exists:layanan,layanan_id',
        ]);

        $next = Antrian::where('layanan_id', $request->layanan_id)
            ->where('status', 'menunggu')
            ->orderBy('tanggal', 'asc')
            ->orderBy('no_antrian', 'asc')
            ->first();

        if (!$next) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada antrian menunggu.'
            ], 404);
        }

        // Ubah status menjadi diproses
        $next->update([
            'status' => 'diproses'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Antrian berikutnya sedang diproses',
            'data' => $next->load([
                'user',
                'layanan'
            ])
        ]);
    }
}