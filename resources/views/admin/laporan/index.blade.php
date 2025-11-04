@extends('admin.index')
@section('title', 'Laporan Antrian')

@section('content')
<div class="container mt-4">
    <h3 class="fw-bold mb-4">📊 Laporan Antrian</h3>

    {{-- 🔹 Filter Periode --}}
    <form method="GET" action="{{ route('laporan.index') }}" class="row g-3 mb-4">
        <div class="col-md-3">
            <label for="bulan" class="form-label">Bulan</label>
            <select name="bulan" id="bulan" class="form-select">
                @foreach (range(1, 12) as $b)
                    @php
                        $namaBulan = DateTime::createFromFormat('!m', $b)->format('F');
                        $namaBulanIndo = [
                            'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
                            'April' => 'April', 'May' => 'Mei', 'June' => 'Juni',
                            'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September',
                            'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'
                        ][$namaBulan];
                    @endphp
                    <option value="{{ str_pad($b, 2, '0', STR_PAD_LEFT) }}"
                        {{ $bulan == str_pad($b, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                        {{ $namaBulanIndo }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label for="tahun" class="form-label">Tahun</label>
            <select name="tahun" id="tahun" class="form-select">
                @foreach (range(now()->year - 5, now()->year) as $t)
                    <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>
                        {{ $t }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3 align-self-end">
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-search"></i> Tampilkan
            </button>
        </div>

        <div class="col-md-3 align-self-end">
            <a href="{{ route('laporan.export.filter', ['bulan' => $bulan, 'tahun' => $tahun]) }}" target="_blank" class="btn btn-danger w-100">
                <i class="bi bi-filetype-pdf"></i> Export PDF
            </a>
        </div>
    </form>

    {{-- 🔹 Tombol Generate --}}
    <form action="{{ route('laporan.generate') }}" method="POST" class="text-end mb-3">
        @csrf
        <button type="submit" class="btn btn-success">
            <i class="bi bi-file-earmark-plus"></i> Generate Laporan Bulan Ini
        </button>
    </form>

    {{-- 🔹 Tabel Data --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th>No</th>
                        <th>Periode</th>
                        <th>Total</th>
                        <th>Tanggal Generate</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporan as $index => $row)
                        @php
                            [$b, $t] = explode('/', $row->periode);
                            $bulanNama = [
                                '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei',
                                '06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September',
                                '10'=>'Oktober','11'=>'November','12'=>'Desember'
                            ][$b] ?? $b;
                        @endphp
                        <tr class="text-center">
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $bulanNama }} {{ $t }}</td>
                            <td>{{ $row->total }}</td>
                            <td>{{ \Carbon\Carbon::parse($row->generated_at)->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('laporan.preview', $row->laporan_id) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-info">
                                   <i class="bi bi-eye"></i> Preview
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Tidak ada laporan untuk periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
