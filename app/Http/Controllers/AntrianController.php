<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AntrianController extends Controller
{
    // 🔹 Menampilkan semua antrian (untuk admin)
    public function index()
    {
        $data = Antrian::with(['layanan', 'user'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('no_antrian', 'asc')
            ->get();

        return response()->json(['data' => $data]);
    }

    // 🔹 Ambil detail antrian berdasarkan ID
    public function show($id)
    {
        $antrian = Antrian::with(['layanan', 'user'])->find($id);

        if (!$antrian) {
            return response()->json(['message' => 'Data antrian tidak ditemukan'], 404);
        }

        return response()->json(['data' => $antrian]);
    }

    // 🔹 Menambahkan antrian baru (role masyarakat)
    public function store(Request $request)
    {
        $request->validate([
            'layanan_id' => 'required|exists:layanan,layanan_id',
            'user_id' => 'required|exists:users,user_id',
        ]);

        $tanggal = Carbon::today();

        // Ambil antrian terakhir berdasarkan layanan dan tanggal
        $lastQueue = Antrian::where('layanan_id', $request->layanan_id)
            ->whereDate('tanggal', $tanggal)
            ->orderByDesc('no_antrian')
            ->first();

        $nextNumber = $lastQueue ? $lastQueue->no_antrian + 1 : 1;

        // Ambil nama layanan dan buat prefix otomatis dari 2 huruf pertama
        $layanan = Layanan::find($request->layanan_id);
        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $layanan->nama_layanan), 0, 2));

        // Format nomor antrian (contoh: LK-01)
        $formattedNumber = sprintf("%s-%02d", $prefix, $nextNumber);

        // Cek apakah user sudah punya antrian aktif hari ini di layanan ini
        $exists = Antrian::where('user_id', $request->user_id)
            ->where('layanan_id', $request->layanan_id)
            ->whereDate('tanggal', $tanggal)
            ->whereIn('status', ['menunggu', 'diproses'])
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Gagal mengambil antrian: Anda sudah memiliki antrian aktif hari ini.'], 400);
        }

        // Simpan ke database
        $antrian = Antrian::create([
            'user_id' => $request->user_id,
            'layanan_id' => $request->layanan_id,
            'no_antrian' => $nextNumber,
            'status' => 'menunggu',
            'tanggal' => $tanggal,
        ]);

        return response()->json([
            'message' => 'Berhasil mengambil antrian!',
            'data' => [
                'antrian_id' => $antrian->antrian_id,
                'layanan' => $layanan->nama_layanan,
                'no_antrian' => $formattedNumber,
                'status' => $antrian->status,
            ]
        ], 201);
    }

    // 🔹 Update status antrian (untuk admin)
    public function update(Request $request, $id)
    {
        $antrian = Antrian::find($id);

        if (!$antrian) {
            return response()->json(['message' => 'Data antrian tidak ditemukan'], 404);
        }

        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai',
        ]);

        $antrian->update([
            'status' => $request->status,
        ]);

        return response()->json(['message' => 'Status antrian diperbarui', 'data' => $antrian]);
    }

    // 🔹 Hapus antrian
    public function destroy($id)
    {
        $antrian = Antrian::find($id);

        if (!$antrian) {
            return response()->json(['message' => 'Data antrian tidak ditemukan'], 404);
        }

        $antrian->delete();
        return response()->json(['message' => 'Antrian berhasil dihapus']);
    }

    // 🔹 Proses antrian berikutnya (FIFO)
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
            return response()->json(['message' => 'Tidak ada antrian menunggu.'], 404);
        }

        $next->update(['status' => 'diproses']);

        return response()->json(['message' => 'Antrian berikutnya sedang diproses', 'data' => $next]);
    }
}
