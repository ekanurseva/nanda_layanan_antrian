@extends('admin.index')

@section('title', 'Kelola Status Berkas')

@section('content')

<style>
    .berkas-admin {
        font-size: 13px;
        color: #222;
    }

    .page-header {
        border-bottom: 1px solid #ddd;
        padding-bottom: 12px;
        margin-bottom: 14px;
    }

    .page-title {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 3px;
    }

    .page-description {
        font-size: 11px;
        color: #666;
        margin: 0;
    }

    .btn-black:hover {
        background: #333;
        color: white;
    }

    .filter-box {
        margin-bottom: 12px;
    }

    .filter-box label {
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 3px;
    }

    .filter-box .form-select {
        height: 30px;
        font-size: 15px;
        border-radius: 3px;
    }

    .btn-refresh {
        height: 30px;
        font-size: 10px;
        border: 1px solid #aaa;
        background: #fff;
    }

    .table-container {
        border: 1px solid #ddd;
        background: #fff;
    }

    .table-berkas {
        font-size: 15px;
        margin-bottom: 0;
    }

    .table-berkas thead th {
        background: #222;
        color: #fff;
        text-align: center;
        vertical-align: middle;
        padding: 6px 4px;
        border-color: #444;
        white-space: nowrap;
    }

    .table-berkas tbody td {
        padding: 5px 4px;
        vertical-align: middle;
        border-color: #ddd;
    }

    .table-berkas tbody tr:hover {
        background: #f7f7f7;
    }

    .status-badge {
        display: inline-block;
        font-size: 15px;
        padding: 3px 6px;
        border-radius: 4px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-menunggu {
        background: #eee;
        color: #333;
        border: 1px solid #ccc;
    }

    .status-diverifikasi {
        background: #e8f0ff;
        color: #2455a4;
        border: 1px solid #b8c9eb;
    }

    .status-kurang {
        background: #fff3cd;
        color: #856404;
        border: 1px solid #ffe08a;
    }

    .status-selesai {
        background: #dff3e5;
        color: #176b35;
        border: 1px solid #b8dfc4;
    }

    .btn-action {
        font-size: 9px;
        padding: 2px 5px;
    }

    .table-footer {
        font-size: 11px;
        color: #666;
        padding: 7px 8px;
        border-top: 1px solid #ddd;
    }

    .modal-title {
        font-size: 15px;
        font-weight: 700;
    }

    .modal label {
        font-size: 11px;
        font-weight: 600;
    }

    .modal .form-control,
    .modal .form-select {
        font-size: 11px;
    }
</style>


<div class="container-fluid mt-3 berkas-admin">

    {{-- HEADER --}}

    <div class="page-header">

        <div class="d-flex justify-content-between align-items-start">

            <div>

                <h3 class="page-title">
                    <i class="bi bi-folder2-open"></i>
                    Kelola Status Berkas
                </h3>

                <p class="page-description">
                    Kelola dan perbarui status berkas yang diajukan oleh masyarakat.
                </p>

            </div>


            {{-- Tombol Tambah Berkas di kanan --}}
            <button
                type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalTambahBerkas"
                onclick="resetFormBerkas()"
            >
                <i class="bi bi-plus-lg"></i>
                Tambah Berkas
            </button>

        </div>

    </div>


    {{-- FILTER --}}

    <div class="filter-box">

        <div class="row align-items-end">

            <div class="col-md-2">

                <label for="filterStatus">
                    Filter Status
                </label>

                <select
                    id="filterStatus"
                    class="form-select"
                >

                    <option value="">
                        Semua
                    </option>

                    <option value="menunggu">
                        Menunggu
                    </option>

                    <option value="diverifikasi">
                        Diverifikasi
                    </option>

                    <option value="kurang">
                        Kurang
                    </option>

                    <option value="selesai">
                        Selesai
                    </option>

                </select>

            </div>


            <div class="col-md-3">

                <label for="filterLayanan">
                    Pilih Layanan
                </label>

                <select
                    id="filterLayanan"
                    class="form-select"
                >

                    <option value="">
                        -- Pilih Layanan --
                    </option>

                </select>

            </div>


            <div class="col-md-auto ms-auto">

                <button
                    type="button"
                    class="btn btn-refresh"
                    onclick="loadBerkas()"
                >
                    <i class="bi bi-arrow-clockwise"></i>
                    Perbarui Data
                </button>

            </div>

        </div>

    </div>


    {{-- TABEL --}}

    <div class="table-container">

        <div class="table-responsive">

            <table class="table table-bordered table-berkas">

                <thead>

                    <tr>

                        <th width="35">#</th>

                        <th width="75">
                            No Antrian
                        </th>

                        <th width="125">
                            Nama Pengguna
                        </th>

                        <th width="130">
                            Layanan
                        </th>

                        <th width="160">
                            Nama Berkas
                        </th>

                        <th width="85">
                            Status
                        </th>

                        <th width="100">
                            Tanggal Penyerahan
                        </th>

                        <th width="140">
                            Catatan Admin
                        </th>

                        <th width="100">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody id="tableBerkas">

                    <tr>

                        <td
                            colspan="9"
                            class="text-center text-muted py-4"
                        >
                            Memuat data...

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>


        {{-- Footer --}}
        <div class="table-footer">

            <span id="dataInfo">
                Menampilkan 0 data
            </span>

        </div>

    </div>

</div>


{{-- MODAL TAMBAH BERKAS --}}

<div
    class="modal fade"
    id="modalTambahBerkas"
    tabindex="-1"
>

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Tambah Berkas
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>

            </div>


            <form id="formBerkas">

                <div class="modal-body">

                    {{-- Pilih Antrian --}}
                    <div class="mb-3">

                        <label for="antrian_id">
                            No Antrian
                        </label>

                        <select
                            id="antrian_id"
                            name="antrian_id"
                            class="form-select"
                            required
                        >

                            <option value="">
                                -- Pilih Antrian --
                            </option>

                        </select>

                    </div>


                    {{-- Nama berkas --}}
                    <div class="mb-3">

                        <label for="nama_berkas">
                            Nama Berkas
                        </label>

                        <input
                            type="text"
                            id="nama_berkas"
                            name="nama_berkas"
                            class="form-control"
                            placeholder="Contoh: Kartu Keluarga"
                            required
                        >

                    </div>


                    {{-- Status --}}
                    <div class="mb-3">

                        <label for="status">
                            Status
                        </label>

                        <select
                            id="status"
                            name="status"
                            class="form-select"
                            required
                        >

                            <option value="menunggu">
                                Menunggu
                            </option>

                            <option value="diverifikasi">
                                Diverifikasi
                            </option>

                            <option value="kurang">
                                Kurang
                            </option>

                            <option value="selesai">
                                Selesai
                            </option>

                        </select>

                    </div>


                    {{-- Tanggal --}}
                    <div class="mb-3">

                        <label for="tanggal">
                            Tanggal Penyerahan
                        </label>

                        <input
                            type="date"
                            id="tanggal"
                            name="tanggal"
                            class="form-control"
                            required
                        >

                    </div>


                    {{-- Catatan --}}
                    <div class="mb-3">

                        <label for="catatan_admin">
                            Catatan Admin
                        </label>

                        <textarea
                            id="catatan_admin"
                            name="catatan_admin"
                            class="form-control"
                            rows="3"
                            placeholder="Contoh: Berkas lengkap"
                        ></textarea>

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="btn btn-dark btn-sm"
                    >
                        Simpan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

{{-- MODAL EDIT BERKAS --}}

<div
    class="modal fade"
    id="modalEditBerkas"
    tabindex="-1"
>
    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Edit Data Berkas
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>

            </div>

            <form id="formEditBerkas">

                <div class="modal-body">

                    {{-- ID Berkas --}}
                    <input
                        type="hidden"
                        id="edit_berkas_id"
                    >

                    {{-- Nama Berkas --}}
                    <div class="mb-3">

                        <label for="edit_nama_berkas">
                            Nama Berkas
                        </label>

                        <input
                            type="text"
                            id="edit_nama_berkas"
                            class="form-control"
                            readonly
                        >

                    </div>


                    {{-- Status --}}
                    <div class="mb-3">

                        <label for="edit_status">
                            Status
                        </label>

                        <select
                            id="edit_status"
                            class="form-select"
                            required
                        >

                            <option value="menunggu">
                                Menunggu
                            </option>

                            <option value="diverifikasi">
                                Diverifikasi
                            </option>

                            <option value="kurang">
                                Kurang
                            </option>

                            <option value="selesai">
                                Selesai
                            </option>

                        </select>

                    </div>


                    {{-- Catatan Admin --}}
                    <div class="mb-3">

                        <label for="edit_catatan_admin">
                            Catatan Admin
                        </label>

                        <textarea
                            id="edit_catatan_admin"
                            class="form-control"
                            rows="3"
                            placeholder="Contoh: Berkas sudah lengkap"
                        ></textarea>

                    </div>


                    {{-- Tanggal --}}
                    <div class="mb-3">

                        <label for="edit_tanggal">
                            Tanggal Penyerahan
                        </label>

                        <input
                            type="date"
                            id="edit_tanggal"
                            class="form-control"
                            readonly
                        >

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="btn btn-dark btn-sm"
                    >
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

{{-- SCRIPT --}}

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

const TOKEN = "{{ csrf_token() }}";

let semuaBerkas = [];

// LOAD BERKAS
function loadBerkas() {

    $('#tableBerkas').html(`
        <tr>
            <td colspan="9"
                class="text-center text-muted py-4">
                Memuat data...
            </td>
        </tr>
    `);


    $.ajax({

        url: '/admin/api/berkas',

        type: 'GET',

        success: function(res) {

            semuaBerkas = res.data || [];

            loadLayananFilter();

            tampilkanBerkas();

        },

        error: function(xhr) {

            console.error(
                xhr.status,
                xhr.responseText
            );

            $('#tableBerkas').html(`
                <tr>
                    <td colspan="9"
                        class="text-center text-danger py-4">
                        Gagal memuat data berkas.
                    </td>
                </tr>
            `);

        }

    });

}

// FILTER LAYANAN
function loadLayananFilter() {

    const layanan = {};


    semuaBerkas.forEach(function(b) {

        const id =
            b.antrian?.layanan?.layanan_id;

        const nama =
            b.antrian?.layanan?.nama_layanan;


        if (id && nama) {

            layanan[id] = nama;

        }

    });


    let html = `
        <option value="">
            -- Pilih Layanan --
        </option>
    `;


    Object.keys(layanan).forEach(function(id) {

        html += `
            <option value="${id}">
                ${layanan[id]}
            </option>
        `;

    });


    $('#filterLayanan').html(html);

}

// TAMPILKAN DATA
function tampilkanBerkas() {

    const status =
        $('#filterStatus').val();

    const layanan =
        $('#filterLayanan').val();


    let data =
        semuaBerkas.filter(function(b) {

            const statusSesuai =
                !status ||
                b.status === status;


            const layananId =
                String(
                    b.antrian?.layanan?.layanan_id ?? ''
                );


            const layananSesuai =
                !layanan ||
                layananId === String(layanan);


            return (
                statusSesuai &&
                layananSesuai
            );

        });


    let rows = '';


    if (data.length === 0) {

        rows = `
            <tr>

                <td
                    colspan="9"
                    class="text-center text-muted py-4"
                >
                    Tidak ada data berkas.
                </td>

            </tr>
        `;

    }

    else {

        data.forEach(function(b, i) {

            const namaUser =
                b.antrian?.user?.nama_lengkap ?? '-';


            const noAntrian =
                b.antrian?.no_antrian ?? '-';


            const layanan =
                b.antrian?.layanan?.nama_layanan ?? '-';


            const namaBerkas =
                b.nama_berkas ?? '-';


            const catatan =
                b.catatan_admin ?? '-';


            const tanggal =
                b.tanggal ?? '-';


            const statusClass =
                getStatusClass(b.status);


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
                        ${namaUser}
                    </td>


                    <td>
                        ${layanan}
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


                    <td class="text-center">

                        <button
                            type="button"
                            class="btn btn-outline-dark btn-action"
                            onclick="editBerkas(${b.berkas_id})"
                        >
                            <i class="bi bi-pencil-square"></i>
                            Edit
                        </button>

                        <button
                            type="button"
                            class="btn btn-outline-dark btn-action"
                            onclick="hapusBerkas(${b.berkas_id})"
                        >
                            <i class="bi bi-trash"></i>
                            Hapus
                        </button>

                    </td>

                </tr>

            `;

        });

    }


    $('#tableBerkas').html(rows);


    $('#dataInfo').text(
        `Menampilkan ${data.length} data`
    );

}

// STATUS CLASS
function getStatusClass(status) {

    if (status === 'diverifikasi') {
        return 'status-diverifikasi';
    }

    if (status === 'kurang') {
        return 'status-kurang';
    }

    if (status === 'selesai') {
        return 'status-selesai';
    }

    return 'status-menunggu';

}

// EDIT BERKAS
function editBerkas(id) {

    $.ajax({

        url: `/admin/api/berkas/${id}`,

        type: 'GET',

        success: function(res) {

            const b = res.data;

            $('#edit_berkas_id').val(b.berkas_id);

            $('#edit_nama_berkas').val(
                b.nama_berkas ?? ''
            );

            $('#edit_status').val(
                b.status ?? 'menunggu'
            );

            $('#edit_catatan_admin').val(
                b.catatan_admin ?? ''
            );

            $('#edit_tanggal').val(
                b.tanggal ?? ''
            );

            $('#modalEditBerkas').modal('show');

        },

        error: function(xhr) {

            console.error(
                xhr.status,
                xhr.responseText
            );

            alert(
                'Gagal memuat data berkas.'
            );

        }

    });

}

// SIMPAN PERUBAHAN BERKAS
$('#formEditBerkas').submit(function(e) {

    e.preventDefault();

    const id =
        $('#edit_berkas_id').val();


    const data = {

        _token: TOKEN,

        nama_berkas:
            $('#edit_nama_berkas').val(),

        catatan_admin:
            $('#edit_catatan_admin').val(),

        status:
            $('#edit_status').val(),

        tanggal:
            $('#edit_tanggal').val()

    };


    $.ajax({

        url:
            `/admin/api/berkas/${id}`,

        type: 'PUT',

        data: data,

        success: function(res) {

            alert(
                res.message ||
                'Data berkas berhasil diperbarui.'
            );

            $('#modalEditBerkas')
                .modal('hide');

            loadBerkas();

        },

        error: function(xhr) {

            console.error(
                xhr.status,
                xhr.responseText
            );

            let message =
                'Gagal memperbarui data berkas.';


            if (
                xhr.responseJSON &&
                xhr.responseJSON.message
            ) {

                message =
                    xhr.responseJSON.message;

            }


            alert(message);

        }

    });

});

// HAPUS BERKAS
function hapusBerkas(id) {

    if (
        !confirm(
            'Yakin ingin menghapus data berkas ini?'
        )
    ) {
        return;
    }


    $.ajax({

        url:
            `/admin/api/berkas/${id}`,

        type: 'DELETE',

        data: {
            _token: TOKEN
        },

        success: function(res) {

            alert(
                res.message ||
                'Data berkas berhasil dihapus.'
            );

            loadBerkas();

        },

        error: function(xhr) {

            console.error(
                xhr.status,
                xhr.responseText
            );

            let message =
                'Gagal menghapus data berkas.';


            if (
                xhr.responseJSON &&
                xhr.responseJSON.message
            ) {

                message =
                    xhr.responseJSON.message;

            }


            alert(message);

        }

    });

}

// RESET FORM
function resetFormBerkas() {

    $('#formBerkas')[0].reset();


    const today =
        new Date()
            .toISOString()
            .split('T')[0];


    $('#tanggal').val(today);


    loadAntrian();

}

// LOAD ANTRIAN UNTUK FORM
function loadAntrian() {

    $.ajax({

        url: '/admin/api/antrian',

        type: 'GET',

        success: function(res) {

            let options = `
                <option value="">
                    -- Pilih Antrian --
                </option>
            `;


            const data =
                res.data || [];


            data.forEach(function(a) {

                options += `

                    <option
                        value="${a.antrian_id}"
                    >

                        ${a.no_antrian}
                        -
                        ${a.user?.nama_lengkap ?? '-'}
                        -
                        ${a.layanan?.nama_layanan ?? '-'}

                    </option>

                `;

            });


            $('#antrian_id').html(
                options
            );

        },

        error: function(xhr) {

            console.error(
                'Gagal memuat antrian:',
                xhr.responseText
            );


            $('#antrian_id').html(`
                <option value="">
                    Gagal memuat data antrian
                </option>
            `);

        }

    });

}

// TAMBAH BERKAS
$('#formBerkas').submit(function(e) {

    e.preventDefault();


    const data = {

        _token: TOKEN,

        antrian_id:
            $('#antrian_id').val(),

        nama_berkas:
            $('#nama_berkas').val(),

        catatan_admin:
            $('#catatan_admin').val(),

        status:
            $('#status').val(),

        tanggal:
            $('#tanggal').val()

    };


    $.ajax({

        url: '/admin/api/berkas',

        type: 'POST',

        data: data,

        success: function(res) {

            alert(
                res.message ||
                'Berkas berhasil ditambahkan.'
            );


            $('#modalTambahBerkas')
                .modal('hide');


            loadBerkas();

        },

        error: function(xhr) {

            console.error(
                xhr.status,
                xhr.responseText
            );


            let message =
                'Gagal menambahkan berkas.';


            if (
                xhr.responseJSON &&
                xhr.responseJSON.message
            ) {

                message =
                    xhr.responseJSON.message;

            }


            alert(message);

        }

    });

});

// FILTER
$('#filterStatus').change(
    tampilkanBerkas
);


$('#filterLayanan').change(
    tampilkanBerkas
);

// INIT
$(document).ready(function() {

    loadBerkas();

});

</script>

@endsection