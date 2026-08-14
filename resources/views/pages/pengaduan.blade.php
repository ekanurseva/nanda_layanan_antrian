@extends('layouts.main')

@section('title', 'Pengaduan Layanan')

@section('content')

<div class="container mt-4">

    {{-- Judul --}}
    <h3 class="fw-bold mb-4">📢 Pengaduan Layanan</h3>

    {{-- Info pengguna --}}
    <div
        id="userInfo"
        class="alert alert-primary d-flex justify-content-between align-items-center"
    >
        <span id="userName">Memuat data pengguna...</span>

        <button
            class="btn btn-sm btn-outline-danger"
            id="logoutBtn"
        >
            Logout
        </button>
    </div>


    {{-- Form pengaduan --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header bg-success text-white fw-bold">
            Buat Pengaduan
        </div>

        <div class="card-body">

            <form id="formPengaduan">

                {{-- Judul --}}
                <div class="mb-3">

                    <label
                        for="judul"
                        class="form-label fw-bold"
                    >
                        Judul Pengaduan
                    </label>

                    <input
                        type="text"
                        id="judul"
                        class="form-control"
                        maxlength="150"
                        placeholder="Contoh: Pelayanan terlalu lama"
                        required
                    >

                </div>


                {{-- Isi --}}
                <div class="mb-3">

                    <label
                        for="isi"
                        class="form-label fw-bold"
                    >
                        Isi Pengaduan
                    </label>

                    <textarea
                        id="isi"
                        class="form-control"
                        rows="5"
                        placeholder="Tuliskan pengaduan atau keluhan Anda..."
                        required
                    ></textarea>

                </div>


                <button
                    type="submit"
                    class="btn btn-success"
                    id="btnKirim"
                >
                    <i class="bi bi-send"></i>
                    Kirim Pengaduan
                </button>

            </form>

        </div>

    </div>


    {{-- Riwayat pengaduan --}}
    <div class="card shadow-sm">

        <div
            class="card-header bg-primary text-white fw-bold d-flex justify-content-between align-items-center"
        >
            <span>Pengaduan Saya</span>

            <button
                type="button"
                class="btn btn-sm btn-light"
                id="btnRefresh"
            >
                <i class="bi bi-arrow-clockwise"></i>
                Refresh
            </button>
        </div>


        <div class="card-body p-0">

            <div class="table-responsive">

                <table
                    class="table table-bordered table-striped mb-0 align-middle"
                >

                    <thead class="table-dark text-center">

                        <tr>
                            <th>#</th>
                            <th>Judul</th>
                            <th>Isi Pengaduan</th>
                            <th>Waktu</th>
                            <th width="150">Aksi</th>
                        </tr>

                    </thead>


                    <tbody id="tablePengaduan">

                        <tr>
                            <td
                                colspan="5"
                                class="text-center text-muted"
                            >
                                Memuat data...
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


{{-- Toast --}}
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

{{-- Modal Edit Pengaduan --}}
<div
    class="modal fade"
    id="modalEditPengaduan"
    tabindex="-1"
    aria-hidden="true"
>
    <div class="modal-dialog">

        <div class="modal-content">

            <form id="formEditPengaduan">

                <div class="modal-header bg-primary text-white">

                    <h5 class="modal-title">
                        Edit Pengaduan
                    </h5>

                    <button
                        type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                    ></button>

                </div>

                <div class="modal-body">

                    <input
                        type="hidden"
                        id="edit_pengaduan_id"
                    >

                    <div class="mb-3">

                        <label
                            for="edit_judul"
                            class="form-label fw-bold"
                        >
                            Judul Pengaduan
                        </label>

                        <input
                            type="text"
                            id="edit_judul"
                            class="form-control"
                            maxlength="150"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label
                            for="edit_isi"
                            class="form-label fw-bold"
                        >
                            Isi Pengaduan
                        </label>

                        <textarea
                            id="edit_isi"
                            class="form-control"
                            rows="5"
                            required
                        ></textarea>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

const TOKEN = "{{ csrf_token() }}";

let user = JSON.parse(
    localStorage.getItem("user") || "{}"
);

// CEK LOGIN
if (!user || !user.user_id) {

    alert("Silakan login terlebih dahulu.");

    window.location.href = "/login";

}

// INFORMASI USER
$('#userName').text(
    `👤 ${user.nama_lengkap} (${user.username})`
);


$('#logoutBtn').click(function() {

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

// LOAD PENGADUAN
function loadPengaduan() {

    $('#tablePengaduan').html(`
        <tr>
            <td
                colspan="5"
                class="text-center text-muted"
            >
                Memuat data...
            </td>
        </tr>
    `);


    $.ajax({

        url: '/api/pengaduan',

        type: 'GET',

        success: function(res) {

            const data = res.data || [];

            let rows = '';


            if (data.length === 0) {

                rows = `
                    <tr>
                        <td
                            colspan="5"
                            class="text-center text-muted py-4"
                        >
                            <i class="bi bi-chat-square-text fs-3 d-block mb-2"></i>

                            Belum ada pengaduan.
                        </td>
                    </tr>
                `;

            } else {

                data.forEach(function(p, i) {

                    rows += `

                        <tr>

                            <td class="text-center">
                                ${i + 1}
                            </td>

                            <td>
                                <strong>
                                    ${p.judul}
                                </strong>
                            </td>

                            <td>
                                ${p.isi}
                            </td>

                            <td class="text-center">
                                ${formatTanggal(p.created_at)}
                            </td>

                            <td class="text-center">

                                <button
                                    type="button"
                                    class="btn btn-sm btn-warning"
                                    onclick="editPengaduan(${p.pengaduan_id})"
                                >
                                    <i class="bi bi-pencil"></i>
                                    Edit
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-sm btn-danger"
                                    onclick="hapusPengaduan(${p.pengaduan_id})"
                                >
                                    <i class="bi bi-trash"></i>
                                    Hapus
                                </button>

                            </td>

                        </tr>

                    `;

                });

            }


            $('#tablePengaduan').html(rows);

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
                        colspan="5"
                        class="text-center text-danger"
                    >
                        Gagal memuat pengaduan.
                    </td>
                </tr>
            `);


            showToast(
                'Gagal memuat data pengaduan.',
                false
            );

        }

    });

}

// FORMAT TANGGAL
function formatTanggal(tanggal) {

    if (!tanggal) {
        return '-';
    }


    const date = new Date(tanggal);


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

// EDIT PENGADUAN
function editPengaduan(id) {

    $.ajax({

        url: `/api/pengaduan/${id}`,

        type: 'GET',

        success: function(res) {

            const p = res.data;

            $('#edit_pengaduan_id')
                .val(p.pengaduan_id);

            $('#edit_judul')
                .val(p.judul);

            $('#edit_isi')
                .val(p.isi);

            const modalElement =
                document.getElementById(
                    'modalEditPengaduan'
                );

            const modal =
                bootstrap.Modal.getOrCreateInstance(
                    modalElement
                );

            modal.show();

        },

        error: function(xhr) {

            console.error(
                'Gagal mengambil data pengaduan:',
                xhr.status,
                xhr.responseText
            );

            showToast(
                'Gagal mengambil data pengaduan.',
                false
            );

        }

    });

}

// HAPUS PENGADUAN
function hapusPengaduan(id) {

    if (
        !confirm(
            'Yakin ingin menghapus pengaduan ini?'
        )
    ) {
        return;
    }


    $.ajax({

        url: `/api/pengaduan/${id}`,

        type: 'DELETE',

        headers: {
            'X-CSRF-TOKEN': TOKEN
        },

        data: {
            user_id: user.user_id
        },

        success: function(res) {

            showToast(
                res.message ||
                'Pengaduan berhasil dihapus.'
            );


            loadPengaduan();

        },

        error: function(xhr) {

            console.error(
                'Gagal menghapus pengaduan:',
                xhr.status,
                xhr.responseText
            );


            if (xhr.status === 403) {

                showToast(
                    'Anda tidak memiliki akses untuk menghapus pengaduan ini.',
                    false
                );

            } else {

                showToast(
                    'Gagal menghapus pengaduan.',
                    false
                );

            }

        }

    });

}

// SIMPAN PERUBAHAN PENGADUAN
$('#formEditPengaduan').submit(function(e) {

    e.preventDefault();

    const id =
        $('#edit_pengaduan_id').val();

    const judul =
        $('#edit_judul').val().trim();

    const isi =
        $('#edit_isi').val().trim();


    if (!judul || !isi) {

        showToast(
            'Judul dan isi pengaduan wajib diisi.',
            false
        );

        return;

    }


    $.ajax({

        url: `/api/pengaduan/${id}`,

        type: 'PUT',

        headers: {
            'X-CSRF-TOKEN': TOKEN
        },

        data: {

            user_id: user.user_id,

            judul: judul,

            isi: isi

        },

        success: function(res) {

            showToast(
                res.message ||
                'Pengaduan berhasil diperbarui.'
            );


            const modalElement =
                document.getElementById(
                    'modalEditPengaduan'
                );

            const modal =
                bootstrap.Modal.getInstance(
                    modalElement
                );

            if (modal) {
                modal.hide();
            }


            loadPengaduan();

        },

        error: function(xhr) {

            console.error(
                'Gagal memperbarui pengaduan:',
                xhr.status,
                xhr.responseText
            );


            if (xhr.status === 403) {

                showToast(
                    'Anda tidak memiliki akses untuk mengubah pengaduan ini.',
                    false
                );

            } else if (
                xhr.status === 422 &&
                xhr.responseJSON?.errors
            ) {

                const messages =
                    Object.values(
                        xhr.responseJSON.errors
                    )
                    .flat()
                    .join('\n');

                showToast(
                    messages,
                    false
                );

            } else {

                showToast(
                    'Gagal memperbarui pengaduan.',
                    false
                );

            }

        }

    });

});

// KIRIM PENGADUAN
$('#formPengaduan').submit(function(e) {

    e.preventDefault();


    const judul =
        $('#judul').val().trim();

    const isi =
        $('#isi').val().trim();


    if (!judul || !isi) {

        showToast(
            'Judul dan isi pengaduan wajib diisi.',
            false
        );

        return;

    }


    const btn =
        $('#btnKirim');


    btn.prop(
        'disabled',
        true
    );


    btn.html(`
        <span
            class="spinner-border spinner-border-sm me-1"
        ></span>

        Mengirim...
    `);


    $.ajax({

        url: '/api/pengaduan',

        type: 'POST',

        headers: {
            'X-CSRF-TOKEN': TOKEN
        },

        data: {

            judul: judul,

            isi: isi

        },


        success: function(res) {

            showToast(
                res.message ||
                'Pengaduan berhasil dikirim.'
            );


            $('#formPengaduan')[0].reset();


            loadPengaduan();

        },


        error: function(xhr) {

            console.error(
                'AJAX error:',
                xhr.status,
                xhr.responseText,
                xhr.responseJSON
            );


            if (
                xhr.status === 422 &&
                xhr.responseJSON &&
                xhr.responseJSON.errors
            ) {

                const messages =
                    Object.values(
                        xhr.responseJSON.errors
                    )
                    .flat()
                    .join('\n');


                showToast(
                    messages,
                    false
                );

            } else {

                showToast(
                    'Gagal mengirim pengaduan.',
                    false
                );

            }

        },


        complete: function() {

            btn.prop(
                'disabled',
                false
            );


            btn.html(`
                <i class="bi bi-send"></i>
                Kirim Pengaduan
            `);

        }

    });

});

// REFRESH
$('#btnRefresh').click(function() {

    loadPengaduan();

    showToast(
        'Data pengaduan diperbarui.'
    );

});

// INIT
$(document).ready(function() {

    loadPengaduan();

});

</script>

@endsection