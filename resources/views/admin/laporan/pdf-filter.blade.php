<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Antrian {{ $laporan->periode }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background-color: #f2f2f2; }
        h3 { text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h3>Laporan Antrian Bulan {{ $laporan->periode }}</h3>
    <p><strong>Total Antrian Selesai:</strong> {{ $laporan->total }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Layanan</th>
                <th>Jumlah Antrian Selesai</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekapPerLayanan as $index => $layanan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $layanan['layanan'] }}</td>
                    <td>{{ $layanan['jumlah'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-muted">Tidak ada data untuk periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p style="margin-top: 20px;">Tanggal generate: {{ $laporan->generated_at }}</p>
</body>
</html>
