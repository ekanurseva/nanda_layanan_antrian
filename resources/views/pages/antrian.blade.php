@extends('layouts.main')
@section('title', 'Antrian Saya')

@section('content')
<div class="container mt-4">
    <h3 class="fw-bold mb-4">🧾 Daftar Antrian Saya</h3>

    {{-- 🔹 Info pengguna --}}
    <div id="userInfo" class="alert alert-primary d-flex justify-content-between align-items-center">
        <span id="userName"></span>
        <button class="btn btn-sm btn-outline-danger" id="logoutBtn">Logout</button>
    </div>

    {{-- 🔹 Form ambil antrian --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-success text-white fw-bold">
            Ambil Nomor Antrian
        </div>
        <div class="card-body">
            <form id="formAntrian" class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-bold">Pilih Layanan</label>
                    <select id="layananSelect" name="layanan_id" class="form-select" required></select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-ticket-detailed"></i> Ambil Nomor
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- 🔹 Tabel daftar antrian --}}
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">
            Antrian Saya
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered table-striped mb-0 align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>#</th>
                        <th>Layanan</th>
                        <th>No Antrian</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody id="tableAntrian">
                    <tr>
                        <td colspan="5" class="text-center text-muted">Memuat data...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- 🔹 Bootstrap Toast --}}
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1055">
    <div id="toastNotif" class="toast align-items-center text-bg-success border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage">Berhasil!</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const TOKEN = "{{ csrf_token() }}";
let user = JSON.parse(localStorage.getItem("user") || "{}");

// Cek login
if (!user || !user.user_id) {
    alert("Silakan login terlebih dahulu.");
    window.location.href = "/login";
}

$('#userName').text(`👤 ${user.nama_lengkap} (${user.username})`);
$('#logoutBtn').click(() => {
    localStorage.removeItem("user");
    window.location.href = "/login";
});

// ✅ Fungsi tampilkan toast
function showToast(message, success = true) {
    const toastEl = document.getElementById('toastNotif');
    const toastBody = document.getElementById('toastMessage');
    toastEl.classList.remove('text-bg-success', 'text-bg-danger');
    toastEl.classList.add(success ? 'text-bg-success' : 'text-bg-danger');
    toastBody.textContent = message;
    new bootstrap.Toast(toastEl).show();
}

// ✅ Load daftar layanan
function loadLayanan() {
    $.get("/api/layanan", function(res) {
        let options = '<option value="">-- Pilih Layanan --</option>';

        if (res.data && res.data.length > 0) {
            res.data.forEach(l => {
                options += `
                    <option value="${l.layanan_id}">
                        ${l.nama_layanan}
                    </option>
                `;
            });
        }

        $('#layananSelect').html(options);

    }).fail(function(xhr) {

        console.error(
            'Gagal memuat layanan:',
            xhr.status,
            xhr.responseText
        );

        $('#layananSelect').html(`
            <option value="">
                Gagal memuat layanan
            </option>
        `);

        showToast(
            "Gagal memuat data layanan",
            false
        );
    });
}

// ✅ Load antrian milik user
function loadAntrian() {
    $.get(`/api/antrian?user_id=${user.user_id}`, function(res) {
        let rows = '';
        const data = res.data;
        if (!data || data.length === 0) {
            rows = '<tr><td colspan="5" class="text-center text-muted">Belum ada antrian.</td></tr>';
        } else {
            data.forEach((a, i) => {
                const badgeClass =
                    a.status === "menunggu" ? "secondary" :
                    a.status === "diproses" ? "warning" : "success";

                rows += `
                    <tr class="text-center">
                        <td>${i + 1}</td>
                        <td>${a.layanan?.nama_layanan ?? "-"}</td>
                        <td><strong>${a.no_antrian}</strong></td>
                        <td><span class="badge bg-${badgeClass}">${a.status}</span></td>
                        <td>${a.tanggal}</td>
                    </tr>`;
            });
        }
        $('#tableAntrian').html(rows);
    }).fail(() => showToast("Gagal memuat daftar antrian", false));
}

// ✅ Ambil nomor antrian baru
$('#formAntrian').submit(function(e) {
    e.preventDefault();
    const layanan_id = $('#layananSelect').val();
    if (!layanan_id) return showToast("Silakan pilih layanan terlebih dahulu", false);

    $.ajax({
        url: '/api/antrian',
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': TOKEN },
        data: {
            user_id: user.user_id,
            layanan_id: layanan_id
        },
        success: function(res) {
            showToast(`Nomor antrian Anda: ${res.data.no_antrian}`);
            loadAntrian();
        },
        error: function(xhr) {
            // tampilkan detail di console
            console.error('AJAX error:', xhr.status, xhr.responseText, xhr.responseJSON);
            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                // validasi gagal, tampilkan pesan validasi
                const messages = Object.values(xhr.responseJSON.errors).flat().join('\n');
                showToast(messages, false);
            } else {
                showToast("Gagal mengambil antrian", false);
            }
        }
    });

});

$(document).ready(() => {
    loadLayanan();
    loadAntrian();
});
</script>
@endsection
