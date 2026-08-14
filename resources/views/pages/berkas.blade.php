@extends('layouts.main')

@section('title', 'Cek Status Berkas')

@section('content')

<style>
    /* HALAMAN CEK STATUS BERKAS */
    .berkas-page {
        font-size: 13px;
        color: #222;
    }

    .berkas-page h3 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .berkas-subtitle {
        font-size: 11px;
        color: #666;
        margin-bottom: 14px;
    }

    /* Info pengguna */
    .user-info-box {
        border: 1px solid #d5d5d5;
        background: #fff;
        border-radius: 4px;
        padding: 8px 10px;
        margin-bottom: 12px;
    }

    .user-info-name {
        font-weight: 600;
        font-size: 12px;
    }

    /* Filter */
    .filter-box {
        border: 1px solid #d5d5d5;
        background: #fff;
        border-radius: 4px;
        padding: 10px;
        margin-bottom: 12px;
    }

    .filter-label {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 4px;
        display: block;
    }

    .filter-box .form-control,
    .filter-box .form-select {
        font-size: 11px;
        height: 30px;
        border-radius: 3px;
    }

    .btn-cari {
        height: 30px;
        font-size: 11px;
        border-radius: 3px;
        padding: 4px 14px;
        background: #111;
        border-color: #111;
        color: #fff;
    }

    .btn-cari:hover {
        background: #333;
        border-color: #333;
        color: #fff;
    }

    /* Tabel */
    .status-card {
        border: 1px solid #d5d5d5;
        border-radius: 4px;
        background: #fff;
        overflow: hidden;
    }

    .status-card-header {
        padding: 7px 10px;
        border-bottom: 1px solid #d5d5d5;
        background: #f8f8f8;
        font-size: 15px;
        font-weight: 700;
    }

    .table-berkas {
        margin-bottom: 0;
        font-size: 13px;
    }

    .table-berkas thead th {
        background: #222;
        color: #fff;
        border-color: #444;
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
        padding: 6px 5px;
    }

    .table-berkas tbody td {
        vertical-align: middle;
        padding: 6px 5px;
        border-color: #ddd;
    }

    .table-berkas tbody tr:hover {
        background-color: #f7f7f7;
    }

    .status-badge {
        display: inline-block;
        padding: 3px 7px;
        border-radius: 4px;
        font-size: 9px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-menunggu {
        background: #eeeeee;
        color: #333;
        border: 1px solid #ccc;
    }

    .status-diverifikasi {
        background: #e7f0ff;
        color: #174ea6;
        border: 1px solid #b7cdf5;
    }

    .status-kurang {
        background: #fff3cd;
        color: #856404;
        border: 1px solid #ffe69c;
    }

    .status-selesai {
        background: #dff3e5;
        color: #176b35;
        border: 1px solid #b8dfc4;
    }

    .empty-data {
        padding: 25px !important;
        color: #777;
        text-align: center;
    }

    /* Responsive */
    @media (max-width: 768px) {

        .berkas-page h3 {
            font-size: 18px;
        }

        .filter-box .row > div {
            margin-bottom: 8px;
        }

        .table-berkas {
            min-width: 800px;
        }
    }
</style>


<div class="container mt-3 berkas-page">

    {{-- JUDUL --}}

    <div class="mb-2">

        <h3>
            <i class="bi bi-file-earmark-text"></i>
            Cek Status Berkas
        </h3>

        <div class="berkas-subtitle">
            Berikut adalah daftar berkas yang telah Anda ajukan beserta status prosesnya.
        </div>

    </div>


    {{-- INFORMASI USER --}}

    <div class="user-info-box">

        <div class="d-flex justify-content-between align-items-center">

            <div class="user-info-name">
                <i class="bi bi-person-fill"></i>
                <span id="userName">
                    Memuat data pengguna...
                </span>
            </div>

            <button
                type="button"
                class="btn btn-sm btn-outline-secondary"
                id="logoutBtn"
                style="font-size: 10px; padding: 3px 8px;"
            >
                Logout
            </button>

        </div>

    </div>


    {{-- FILTER --}}

    <div class="filter-box">

        <div class="row align-items-end">

            {{-- Pilih layanan --}}
            <div class="col-md-5">

                <label
                    for="filterLayanan"
                    class="filter-label"
                >
                    Pilih Layanan
                </label>

                <select
                    id="filterLayanan"
                    class="form-select"
                >
                    <option value="">
                        -- Semua Layanan --
                    </option>
                </select>

            </div>


            {{-- Tanggal mulai --}}
            <div class="col-md-2">

                <label
                    for="tanggalMulai"
                    class="filter-label"
                >
                    Periode Tanggal
                </label>

                <input
                    type="date"
                    id="tanggalMulai"
                    class="form-control"
                >

            </div>


            {{-- Separator tanggal --}}
            <div
                class="col-md-1 text-center d-none d-md-block"
                style="padding-bottom: 6px;"
            >
                -
            </div>


            {{-- Tanggal akhir --}}
            <div class="col-md-2">

                <label
                    for="tanggalAkhir"
                    class="filter-label d-none d-md-block"
                >
                    &nbsp;
                </label>

                <input
                    type="date"
                    id="tanggalAkhir"
                    class="form-control"
                >

            </div>


            {{-- Tombol cari --}}
            <div class="col-md-2">

                <button
                    type="button"
                    class="btn btn-cari w-100"
                    id="btnCari"
                >
                    <i class="bi bi-search"></i>
                    Cari
                </button>

            </div>

        </div>

    </div>


    {{-- TABEL BERKAS --}}

    <div class="status-card">

        <div class="status-card-header">

            <i class="bi bi-folder2-open"></i>
            Status Berkas Saya

        </div>


        <div class="table-responsive">

            <table
                class="table table-bordered table-hover table-berkas"
            >

                <thead>

                    <tr>

                        <th width="35">
                            #
                        </th>

                        <th width="80">
                            No Antrian
                        </th>

                        <th width="130">
                            Layanan
                        </th>

                        <th width="180">
                            Nama Berkas
                        </th>

                        <th width="90">
                            Status
                        </th>

                        <th width="110">
                            Tanggal Penyerahan
                        </th>

                        <th>
                            Catatan Admin
                        </th>

                    </tr>

                </thead>


                <tbody id="tableBerkas">

                    <tr>

                        <td
                            colspan="7"
                            class="empty-data"
                        >
                            Memuat data berkas...

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>

{{-- TOAST --}} 
<div
    class="position-fixed bottom-0 end-0 p-3"
    style="z-index: 1055"
>

    <div
        id="toastNotif"
        class="toast align-items-center text-bg-success border-0"
        role="alert"
    >

        <div class="d-flex">

            <div
                class="toast-body"
                id="toastMessage"
            >
                Berhasil!
            </div>

            <button
                type="button"
                class="btn-close btn-close-white me-2 m-auto"
                data-bs-dismiss="toast"
            ></button>

        </div>

    </div>

</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

const TOKEN = "{{ csrf_token() }}";

let user = JSON.parse(
    localStorage.getItem("user") || "{}"
);

let semuaBerkas = [];

// CEK LOGIN
if (!user || !user.user_id) {

    alert("Silakan login terlebih dahulu.");

    window.location.href = "/login";

}

// USER
$('#userName').text(
    `${user.nama_lengkap ?? '-'} (${user.username ?? '-'})`
);


$('#logoutBtn').click(function () {

    if (!confirm("Yakin ingin logout?")) {
        return;
    }

    localStorage.removeItem("user");

    window.location.href = "/login";

});

// TOAST
function showToast(message, success = true) {

    const toastEl =
        document.getElementById('toastNotif');

    const toastBody =
        document.getElementById('toastMessage');


    toastEl.classList.remove(
        'text-bg-success',
        'text-bg-danger'
    );


    toastEl.classList.add(
        success
            ? 'text-bg-success'
            : 'text-bg-danger'
    );


    toastBody.textContent = message;


    new bootstrap.Toast(toastEl).show();

}

// LOAD BERKAS
function loadBerkas() {

    $('#tableBerkas').html(`
        <tr>
            <td
                colspan="7"
                class="empty-data"
            >
                Memuat data berkas...
            </td>
        </tr>
    `);


    $.ajax({

        url: '/api/berkas',

        type: 'GET',

        success: function (res) {

            semuaBerkas = res.data || [];

            loadLayanan();

            tampilkanBerkas();

        },

        error: function (xhr) {

            console.error(
                'Gagal mengambil data berkas:',
                xhr.status,
                xhr.responseText
            );


            $('#tableBerkas').html(`
                <tr>
                    <td
                        colspan="7"
                        class="empty-data text-danger"
                    >
                        Gagal memuat data berkas.
                    </td>
                </tr>
            `);


            showToast(
                'Gagal memuat data berkas.',
                false
            );

        }

    });

}

// LOAD DAFTAR LAYANAN DARI DATA BERKAS
function loadLayanan() {

    const layanan = {};

    semuaBerkas.forEach(function (b) {

        const layananId =
            b.antrian?.layanan?.layanan_id;

        const namaLayanan =
            b.antrian?.layanan?.nama_layanan;


        if (
            layananId &&
            namaLayanan
        ) {

            layanan[layananId] =
                namaLayanan;

        }

    });


    let options = `
        <option value="">
            -- Semua Layanan --
        </option>
    `;


    Object.keys(layanan).forEach(function (id) {

        options += `
            <option value="${id}">
                ${layanan[id]}
            </option>
        `;

    });


    $('#filterLayanan').html(options);

}

// TAMPILKAN DATA
function tampilkanBerkas() {

    const layananId =
        $('#filterLayanan').val();


    const tanggalMulai =
        $('#tanggalMulai').val();


    const tanggalAkhir =
        $('#tanggalAkhir').val();


    let data =
        semuaBerkas.filter(function (b) {

            const currentLayananId =
                String(
                    b.antrian?.layanan?.layanan_id ?? ''
                );


            const tanggal =
                b.tanggal ?? '';


            // Filter layanan
            if (
                layananId &&
                currentLayananId !== String(layananId)
            ) {

                return false;

            }


            // Filter tanggal mulai
            if (
                tanggalMulai &&
                tanggal < tanggalMulai
            ) {

                return false;

            }


            // Filter tanggal akhir
            if (
                tanggalAkhir &&
                tanggal > tanggalAkhir
            ) {

                return false;

            }


            return true;

        });


    let rows = '';


    if (data.length === 0) {

        rows = `
            <tr>

                <td
                    colspan="7"
                    class="empty-data"
                >

                    <i class="bi bi-folder-x"></i>

                    <br>

                    Tidak ada data berkas yang sesuai.

                </td>

            </tr>
        `;

    }

    else {

        data.forEach(function (b, i) {

            const noAntrian =
                b.antrian?.no_antrian ?? '-';


            const namaLayanan =
                b.antrian?.layanan?.nama_layanan ?? '-';


            const namaBerkas =
                b.nama_berkas ?? '-';


            const catatan =
                b.catatan_admin ?? '-';


            const tanggal =
                b.tanggal ?? '-';


            // Status
            let statusClass =
                'status-menunggu';


            if (
                b.status === 'diverifikasi'
            ) {

                statusClass =
                    'status-diverifikasi';

            }

            else if (
                b.status === 'kurang'
            ) {

                statusClass =
                    'status-kurang';

            }

            else if (
                b.status === 'selesai'
            ) {

                statusClass =
                    'status-selesai';

            }


            rows += `

                <tr>

                    <td class="text-center">
                        ${i + 1}
                    </td>


                    <td class="text-center">
                        <strong>
                            ${noAntrian}
                        </strong>
                    </td>


                    <td>
                        ${namaLayanan}
                    </td>


                    <td>
                        ${namaBerkas}
                    </td>


                    <td class="text-center">

                        <span
                            class="status-badge ${statusClass}"
                        >
                            ${b.status}
                        </span>

                    </td>


                    <td class="text-center">
                        ${tanggal}
                    </td>


                    <td>
                        ${catatan}
                    </td>

                </tr>

            `;

        });

    }


    $('#tableBerkas').html(rows);

}

// CARI
$('#btnCari').click(function () {

    tampilkanBerkas();

});

// RESET / CARI DENGAN ENTER
$('#filterLayanan').change(function () {

    tampilkanBerkas();

});


$('#tanggalMulai').change(function () {

    tampilkanBerkas();

});


$('#tanggalAkhir').change(function () {

    tampilkanBerkas();

});

// INIT
$(document).ready(function () {

    loadBerkas();

});

</script>

@endsection