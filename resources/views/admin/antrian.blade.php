@extends('admin.index')
@section('title', 'Manajemen Antrian')

@section('content')
<div class="container mt-4">
    <h3 class="fw-bold mb-4">📋 Manajemen Antrian</h3>

    {{-- 🔹 Ringkasan Layanan Aktif --}}
    <div class="row" id="summaryLayanan">
        <div class="col-12 text-center text-muted">Memuat data...</div>
    </div>

    <hr class="my-4">

    {{-- 🔹 Filter & Tombol --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <label class="fw-bold me-2">Filter Status:</label>
            <select id="filterStatus" class="form-select d-inline-block w-auto me-3">
                <option value="">Semua</option>
                <option value="menunggu">Menunggu</option>
                <option value="diproses">Diproses</option>
                <option value="selesai">Selesai</option>
            </select>

            <label class="fw-bold me-2">Pilih Layanan:</label>
            <select id="selectLayanan" class="form-select d-inline-block w-auto"></select>
        </div>
        <button id="btnNextQueue" class="btn btn-primary">
            <i class="bi bi-megaphone"></i> Panggil Antrian Berikutnya
        </button>
    </div>

    {{-- 🔹 Info antrian aktif --}}
    <div id="currentQueue" class="alert alert-info d-none fw-bold"></div>

    {{-- 🔹 Tabel data antrian --}}
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nama Pengguna</th>
                <th>Layanan</th>
                <th>No Antrian</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody id="tableAntrian">
            <tr>
                <td colspan="7" class="text-center text-muted">Memuat data...</td>
            </tr>
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
const TOKEN = "{{ csrf_token() }}";
const TODAY = new Date().toISOString().split('T')[0];
let layananMap = {}; // mapping id layanan -> nama layanan

// 🔹 Load layanan
function loadLayanan() {
    $.get('/admin/api/layanan', function(res) {
        let options = '<option value="">-- Pilih Layanan --</option>';
        res.data.forEach(l => {
            options += `<option value="${l.layanan_id}">${l.nama_layanan}</option>`;
            layananMap[l.layanan_id] = l.nama_layanan;
        });
        $('#selectLayanan').html(options);
    });
}

// 🔹 Load tabel antrian
function loadAntrian() {
    $.get('/admin/api/antrian', function(res) {
        const statusFilter = $('#filterStatus').val();
        let data = res.data.filter(a => a.tanggal === TODAY);
        if (statusFilter) data = data.filter(a => a.status === statusFilter);

        let rows = '';
        if (data.length === 0) {
            rows = '<tr><td colspan="7" class="text-center text-muted">Tidak ada data antrian.</td></tr>';
        } else {
            data.forEach((a, i) => {
                const badgeClass = a.status === 'menunggu'
                    ? 'secondary' : a.status === 'diproses'
                    ? 'warning' : 'success';

                rows += `
                <tr>
                    <td>${i + 1}</td>
                    <td>${a.user?.nama_lengkap ?? '-'}</td>
                    <td>${a.layanan?.nama_layanan ?? '-'}</td>
                    <td><span class="fw-bold">${a.no_antrian}</span></td>
                    <td><span class="badge bg-${badgeClass}">${a.status}</span></td>
                    <td>${a.tanggal}</td>
                    <td>
                        <button class="btn btn-sm btn-success" onclick="ubahStatus(${a.antrian_id}, 'selesai')">Selesai</button>
                        <button class="btn btn-sm btn-danger" onclick="hapusAntrian(${a.antrian_id})">Hapus</button>
                    </td>
                </tr>`;
            });
        }
        $('#tableAntrian').html(rows);
        loadSummary();
    });
}

// 🔹 Load ringkasan layanan aktif
function loadSummary() {
    $.get('/admin/api/antrian', function(res) {
        const data = res.data.filter(a => a.tanggal === TODAY);
        if (data.length === 0) {
            $('#summaryLayanan').html('<div class="col-12 text-center text-muted">Tidak ada antrian hari ini.</div>');
            return;
        }

        const aktif = data.filter(a => a.status === 'diproses');
        if (aktif.length === 0) {
            $('#summaryLayanan').html('<div class="col-12 text-center text-muted">Belum ada layanan yang sedang diproses.</div>');
            return;
        }

        let html = '';
        aktif.forEach(a => {
            const menungguCount = data.filter(b => b.layanan_id === a.layanan_id && b.status === 'menunggu').length;

            html += `
            <div class="col-md-3 mb-3">
                <div class="card shadow-sm text-center border-primary">
                    <div class="card-body">
                        <h5 class="card-title">${a.layanan?.nama_layanan ?? '-'}</h5>
                        <p class="display-6 text-primary fw-bold mb-0">${a.no_antrian}</p>
                        <small class="text-muted d-block mb-2">Sedang Diproses</small>
                        <span class="badge bg-secondary">Menunggu: ${menungguCount}</span>
                    </div>
                </div>
            </div>`;
        });
        $('#summaryLayanan').html(html);
    });
}

// 🔹 Ubah status antrian
function ubahStatus(id, status) {
    $.ajax({
        url: `/admin/api/antrian/${id}`,
        type: 'PUT',
        data: { _token: TOKEN, status },
        success: res => { alert(res.message); loadAntrian(); },
        error: () => alert('Gagal memperbarui status antrian.')
    });
}

// 🔹 Hapus antrian
function hapusAntrian(id) {
    if (!confirm('Yakin ingin menghapus antrian ini?')) return;
    $.ajax({
        url: `/admin/api/antrian/${id}`,
        type: 'DELETE',
        data: { _token: TOKEN },
        success: res => { alert(res.message); loadAntrian(); },
        error: () => alert('Gagal menghapus antrian.')
    });
}

// 🔹 Filter status
$('#filterStatus').change(loadAntrian);

// 🔹 Panggil antrian berikutnya
$('#btnNextQueue').click(function() {
    const layananId = $('#selectLayanan').val();
    if (!layananId) {
        alert('Pilih layanan terlebih dahulu!');
        return;
    }

    $.post('/admin/api/antrian/next', {
        _token: TOKEN,
        layanan_id: layananId
    }, function(res) {
        if (res.data) {
            const namaLayanan = layananMap[res.data.layanan_id] || '-';
            $('#currentQueue')
                .removeClass('d-none')
                .html(`🚀 Sedang memproses: <strong>${namaLayanan}</strong> — No <strong>${res.data.no_antrian}</strong>`);
            loadAntrian();
        } else {
            alert(res.message);
        }
    }).fail(() => alert('Gagal memanggil antrian berikutnya.'));
});

// 🔹 Inisialisasi halaman
$(document).ready(() => {
    loadLayanan();
    loadAntrian();
});
</script>
@endsection
