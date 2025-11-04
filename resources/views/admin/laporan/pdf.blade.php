<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Antrian - {{ $laporan->periode }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        h2, h4 {
            text-align: center;
            margin: 0;
        }
        .header {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #f3f3f3;
        }
        .total {
            text-align: right;
            font-weight: bold;
        }
        .footer {
            margin-top: 40px;
            text-align: right;
        }
    </style>
</head>
<body>
    @php
        [$bulanAngka, $tahun] = explode('/', $laporan->periode);
        $namaBulan = [
            '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei',
            '06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September',
            '10'=>'Oktober','11'=>'November','12'=>'Desember'
        ][$bulanAngka] ?? $bulanAngka;
    @endphp

    <div class="header">
        <h2>Laporan Antrian</h2>
        <h4>Periode: {{ $namaBulan }} {{ $tahun }}</h4>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Layanan</th>
                <th>Jumlah Antrian Selesai</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rekapPerLayanan as $index => $data)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $data['layanan'] }}</td>
                    <td>{{ $data['jumlah'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">Tidak ada antrian selesai pada periode ini.</td>
                </tr>
            @endforelse

            <tr>
                <td colspan="2" class="total">Total Antrian Selesai</td>
                @php
                    $total = collect($rekapPerLayanan)->sum('jumlah');
                @endphp
                <td><strong>{{ $total }}</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y H:i') }}</p>
    </div>
</body>
</html>
