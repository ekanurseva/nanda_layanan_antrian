<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Antrian;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // 🟢 Tampilkan daftar laporan + filter bulan/tahun
    public function index(Request $request)
    {
        $bulan = $request->get('bulan', now()->format('m'));
        $tahun = $request->get('tahun', now()->format('Y'));

        $laporan = Laporan::where('periode', $bulan . '/' . $tahun)
            ->orderByDesc('generated_at')
            ->get();

        return view('admin.laporan.index', compact('laporan', 'bulan', 'tahun'));
    }

    // 🟢 Generate laporan bulanan baru
    public function generate(Request $request)
    {
        $month = now()->format('m');
        $year = now()->format('Y');

        // Hitung jumlah antrian selesai pada bulan & tahun ini
        $total = Antrian::where('status', 'selesai')
            ->whereMonth('updated_at', $month)
            ->whereYear('updated_at', $year)
            ->count();

        // Simpan laporan baru
        $antrian = Antrian::latest('antrian_id')->first();

        if (!$antrian) {
            return redirect()->back()->with('error', 'Tidak ada data antrian untuk dijadikan laporan.');
        }

        Laporan::create([
            'antrian_id' => $antrian->antrian_id,
            'total' => $total,
            'periode' => $month . '/' . $year,
            'generated_at' => now(),
        ]);

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dibuat!');
    }

    // 🟢 Preview laporan (tampil di browser)
    public function preview($id)
    {
        $laporan = Laporan::findOrFail($id);

        [$bulan, $tahun] = explode('/', $laporan->periode);

        // Hitung per layanan
        $rekapPerLayanan = Antrian::where('status', 'selesai')
            ->whereMonth('updated_at', $bulan)
            ->whereYear('updated_at', $tahun)
            ->with('layanan')
            ->get()
            ->groupBy('layanan.layanan_id')
            ->map(function ($group) {
                return [
                    'layanan' => $group->first()->layanan->nama_layanan ?? 'Tidak diketahui',
                    'jumlah' => $group->count(),
                ];
            })
            ->values()
            ->toArray();

        return view('admin.laporan.pdf', compact('laporan', 'rekapPerLayanan'));
    }

    // 🟢 Export laporan PDF berdasarkan filter bulan/tahun
    public function exportFilter(Request $request)
    {
        $bulan = $request->get('bulan', now()->format('m'));
        $tahun = $request->get('tahun', now()->format('Y'));

        // ambil semua antrian selesai pada periode (gunakan updated_at atau created_at sesuai definisi)
        $antrianSelesai = \App\Models\Antrian::where('status', 'selesai')
            ->whereMonth('updated_at', $bulan)
            ->whereYear('updated_at', $tahun)
            ->with('layanan')
            ->get();

        // jika tidak ada data, kembalikan pesan
        if ($antrianSelesai->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada antrian selesai untuk periode ini.');
        }

        // rekap per layanan
        $rekapPerLayanan = $antrianSelesai->groupBy('layanan_id')
            ->map(function ($group) {
                return [
                    'layanan' => $group->first()->layanan->nama_layanan ?? 'Tidak diketahui',
                    'jumlah'  => $group->count(),
                ];
            })->values()->toArray();

        // total antrian selesai (jumlah seluruh layanan)
        $total = array_sum(array_column($rekapPerLayanan, 'jumlah'));

        // buat objek laporan sederhana (agar view yang mengharapkan $laporan->periode tetap jalan)
        $laporan = (object)[
            'periode' => str_pad($bulan, 2, '0', STR_PAD_LEFT) . '/' . $tahun,
            'total'   => $total,
        ];

        // generate PDF
        $pdf = Pdf::loadView('admin.laporan.pdf', compact('laporan', 'rekapPerLayanan'))
            ->setPaper('a4', 'portrait');

        // nama file aman (ganti / dengan -)
        $safePeriode = str_replace(['/','\\'], '-', $laporan->periode);
        return $pdf->stream("laporan-{$safePeriode}.pdf");
    }

}
