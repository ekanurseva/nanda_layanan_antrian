@extends('admin.index')

@section('title', 'Pengaduan Layanan')

@section('content')

<div class="container mt-4">

    {{-- Judul --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                Pengaduan Layanan
            </h3>

            <p class="text-muted mb-0">
                Melihat pengaduan layanan yang disampaikan oleh masyarakat.
            </p>
        </div>

        <button
            type="button"
            class="btn btn-secondary"
            onclick="loadPengaduan()"
        >
            <i class="bi bi-arrow-clockwise"></i>
            Refresh
        </button>

    </div>

    {{-- Filter dan pencarian --}}
    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <div class="row align-items-end">

                <div class="col-md-6 mb-2 mb-md-0">

                    <label
                        for="searchPengaduan"
                        class="form-label fw-bold"
                    >
                        Pencarian
                    </label>

                    <input
                        type="text"
                        id="searchPengaduan"
                        class="form-control"
                        placeholder="Cari nama pengguna atau judul pengaduan..."
                    >

                </div>


                <div class="col-md-3 mb-2 mb-md-0">

                    <label
                        for="filterTanggal"
                        class="form-label fw-bold"
                    >
                        Tanggal
                    </label>

                    <input
                        type="date"
                        id="filterTanggal"
                        class="form-control"
                    >

                </div>


                <div class="col-md-3">

                    <button
                        type="button"
                        class="btn btn-outline-secondary w-100"
                        onclick="resetFilter()"
                    >
                        <i class="bi bi-x-circle"></i>
                        Reset Filter
                    </button>

                </div>

            </div>

        </div>

    </div>


    {{-- Tabel pengaduan --}}
    <div class="card shadow-sm">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table
                    class="table table-bordered table-striped align-middle mb-0"
                >

                    <thead class="table-dark text-center">

                        <tr>

                            <th width="60">
                                #
                            </th>

                            <th>
                                Nama Pengguna
                            </th>

                            <th>
                                Judul Pengaduan
                            </th>

                            <th>
                                Isi Pengaduan
                            </th>

                            <th>
                                Waktu
                            </th>

                            <th width="100">
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody id="tablePengaduan">

                        <tr>

                            <td
                                colspan="6"
                                class="text-center text-muted py-4"
                            >
                                Memuat data pengaduan...
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

{{-- MODAL DETAIL PENGADUAN --}}
<div
    class="modal fade"
    id="modalDetailPengaduan"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title">
                    Detail Pengaduan
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>

            </div>


            <div class="modal-body">

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Nama Pengguna
                    </label>

                    <div
                        id="detailNama"
                        class="form-control bg-light"
                    >
                        -
                    </div>

                </div>


                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Judul Pengaduan
                    </label>

                    <div
                        id="detailJudul"
                        class="form-control bg-light"
                    >
                        -
                    </div>

                </div>


                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Isi Pengaduan
                    </label>

                    <div
                        id="detailIsi"
                        class="form-control bg-light"
                        style="min-height: 120px; white-space: pre-wrap;"
                    >
                        -
                    </div>

                </div>


                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Waktu Pengaduan
                    </label>

                    <div
                        id="detailTanggal"
                        class="form-control bg-light"
                    >
                        -
                    </div>

                </div>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >
                    Tutup
                </button>

            </div>

        </div>

    </div>

</div>

{{-- SCRIPT --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

const TOKEN = "{{ csrf_token() }}";

let semuaPengaduan = [];

// LOAD DATA
function loadPengaduan() {

    $('#tablePengaduan').html(`
        <tr>
            <td
                colspan="6"
                class="text-center text-muted py-4"
            >
                Memuat data pengaduan...
            </td>
        </tr>
    `);


    $.ajax({

        url: "{{ url('/admin/api/pengaduan') }}",

        type: "GET",

        success: function(res) {

            semuaPengaduan = res.data || [];

            updateSummary();

            tampilkanPengaduan();

        },

        error: function(xhr) {

            console.error(
                'Gagal mengambil pengaduan:',
                xhr.status,
                xhr.responseText
            );


            $('#tablePengaduan').html(`
                <tr>
                    <td
                        colspan="6"
                        class="text-center text-danger py-4"
                    >
                        Gagal memuat data pengaduan.
                    </td>
                </tr>
            `);

        }

    });

}

// TAMPILKAN DATA
function tampilkanPengaduan() {

    const search =
        $('#searchPengaduan')
            .val()
            .toLowerCase()
            .trim();


    const tanggal =
        $('#filterTanggal').val();


    let data =
        semuaPengaduan.filter(function(p) {

            const nama =
                p.user?.nama_lengkap ?? '';


            const judul =
                p.judul ?? '';


            const createdAt =
                p.created_at
                    ? p.created_at.substring(0, 10)
                    : '';


            const cocokSearch =
                !search ||
                nama.toLowerCase().includes(search) ||
                judul.toLowerCase().includes(search);


            const cocokTanggal =
                !tanggal ||
                createdAt === tanggal;


            return cocokSearch && cocokTanggal;

        });


    let rows = '';


    if (data.length === 0) {

        rows = `
            <tr>

                <td
                    colspan="6"
                    class="text-center text-muted py-4"
                >

                    <i
                        class="bi bi-chat-square-text fs-3 d-block mb-2"
                    ></i>

                    Tidak ada pengaduan.

                </td>

            </tr>
        `;

    }

    else {

        data.forEach(function(p, i) {

            const nama =
                p.user?.nama_lengkap ?? '-';


            const waktu =
                formatTanggal(p.created_at);


            rows += `

                <tr>

                    <td class="text-center">
                        ${i + 1}
                    </td>


                    <td>
                        <strong>
                            ${nama}
                        </strong>
                    </td>


                    <td>
                        ${p.judul ?? '-'}
                    </td>


                    <td>
                        ${potongIsi(p.isi)}
                    </td>


                    <td class="text-center">
                        ${waktu}
                    </td>


                    <td class="text-center">

                        <button
                            class="btn btn-sm btn-primary"
                            onclick="lihatPengaduan(${p.pengaduan_id})"
                        >
                            <i class="bi bi-eye"></i>
                            Lihat
                        </button>

                    </td>

                </tr>

            `;

        });

    }


    $('#tablePengaduan').html(rows);

}

// POTONG ISI UNTUK TABEL
function potongIsi(isi) {

    if (!isi) {
        return '-';
    }


    if (isi.length <= 80) {
        return isi;
    }


    return isi.substring(0, 80) + '...';

}

// FORMAT TANGGAL
function formatTanggal(tanggal) {

    if (!tanggal) {
        return '-';
    }


    const date =
        new Date(tanggal);


    return date.toLocaleString(
        'id-ID',
        {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        }
    );

}

// DETAIL PENGADUAN
function lihatPengaduan(id) {

    $.ajax({

        url:
            "{{ url('/admin/api/pengaduan') }}/" + id,

        type: "GET",

        success: function(res) {

            const p =
                res.data;


            $('#detailNama').text(
                p.user?.nama_lengkap ?? '-'
            );


            $('#detailJudul').text(
                p.judul ?? '-'
            );


            $('#detailIsi').text(
                p.isi ?? '-'
            );


            $('#detailTanggal').text(
                formatTanggal(p.created_at)
            );


            $('#modalDetailPengaduan').modal(
                'show'
            );

        },

        error: function(xhr) {

            console.error(
                xhr.responseText
            );


            alert(
                'Gagal memuat detail pengaduan.'
            );

        }

    });

}

// RINGKASAN
function updateSummary() {

    $('#countPengaduan').text(
        semuaPengaduan.length
    );


    const hariIni =
        new Date()
            .toISOString()
            .split('T')[0];


    const jumlahHariIni =
        semuaPengaduan.filter(function(p) {

            if (!p.created_at) {
                return false;
            }


            return (
                p.created_at.substring(0, 10)
                === hariIni
            );

        }).length;


    $('#countHariIni').text(
        jumlahHariIni
    );


    if (semuaPengaduan.length > 0) {

        const terakhir =
            semuaPengaduan[0];


        $('#tanggalTerakhir').text(
            formatTanggal(
                terakhir.created_at
            )
        );

    }

    else {

        $('#tanggalTerakhir').text('-');

    }

}

// FILTER
$('#searchPengaduan').on(
    'keyup',
    tampilkanPengaduan
);


$('#filterTanggal').on(
    'change',
    tampilkanPengaduan
);

// RESET FILTER
function resetFilter() {

    $('#searchPengaduan').val('');

    $('#filterTanggal').val('');

    tampilkanPengaduan();

}

// INIT
$(document).ready(function() {

    loadPengaduan();

});

</script>

@endsection