<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Layanan;
use App\Models\Antrian;
use App\Models\Laporan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Antrian::with(['layanan', 'user'])->orderBy('tanggal', 'desc');

        if ($request->layanan_id) {
            $query->where('layanan_id', $request->layanan_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->tanggal) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $data = $query->orderBy('no_antrian', 'asc')->get();

        return response()->json(['data' => $data]);
    }

    public function getDashboardData()
    {
        $today = Carbon::today();

        $jumlah_pengguna = User::count();
        $jumlah_layanan = Layanan::count();
        $jumlah_antrian_hari_ini = Antrian::whereDate('tanggal', $today)->count();
        $jumlah_laporan = Laporan::count();

        Log::info('Dashboard Data:', [
            'users' => $jumlah_pengguna,
            'layanan' => $jumlah_layanan,
            'antrian_today' => $jumlah_antrian_hari_ini,
            'laporan' => $jumlah_laporan,
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'pengguna' => $jumlah_pengguna,
                'layanan' => $jumlah_layanan,
                'antrian_hari_ini' => $jumlah_antrian_hari_ini,
                'laporan' => $jumlah_laporan,
            ]
        ]);
    }

}