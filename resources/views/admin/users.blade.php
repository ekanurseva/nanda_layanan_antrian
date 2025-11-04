@extends('admin.index')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4 fw-bold">👥 Manajemen Pengguna</h3>

    {{-- Tombol tambah pengguna --}}
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalUser" onclick="resetForm()">
        <i class="bi bi-plus-circle"></i> Tambah Pengguna
    </button>

    {{-- Tabel data pengguna --}}
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nama Lengkap</th>
                <th>NIK</th>
                <th>Alamat</th>
                <th>No. HP</th>
                <th>Email</th>
                <th>Username</th>
                <th>Role</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody id="tableUsers">
            <tr>
                <td colspan="9" class="text-center text-muted">Memuat data...</td>
            </tr>
        </tbody>
    </table>
</div>

{{-- Modal Tambah/Edit Pengguna --}}
<div class="modal fade" id="modalUser" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formUser">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalTitle">Tambah Pengguna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="user_id" id="user_id">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Nama Lengkap</label>
                            <input type="text" class="form-control" name="nama_lengkap" id="nama_lengkap" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>NIK</label>
                            <input type="text" class="form-control" name="nik" id="nik" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Alamat</label>
                        <textarea class="form-control" name="alamat" id="alamat" rows="2" required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>No. HP</label>
                            <input type="text" class="form-control" name="no_hp" id="no_hp" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Email</label>
                            <input type="email" class="form-control" name="email" id="email" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Username</label>
                            <input type="text" class="form-control" name="username" id="username" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Password <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
                            <input type="password" class="form-control" name="password" id="password">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Role</label>
                        <select class="form-select" name="role" id="role" required>
                            <option value="masyarakat">Masyarakat</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSimpan">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function loadUsers() {
    $.get('/admin/api/users', function(res) {
        let rows = '';
        if (res.data.length === 0) {
            rows = '<tr><td colspan="9" class="text-center text-muted">Belum ada pengguna.</td></tr>';
        } else {
            res.data.forEach((u, i) => {
                rows += `
                    <tr>
                        <td>${i + 1}</td>
                        <td>${u.nama_lengkap}</td>
                        <td>${u.nik}</td>
                        <td>${u.alamat}</td>
                        <td>${u.no_hp}</td>
                        <td>${u.email}</td>
                        <td>${u.username}</td>
                        <td><span class="badge bg-${u.role === 'admin' ? 'danger' : 'secondary'}">${u.role}</span></td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editUser(${u.user_id})">Edit</button>
                            <button class="btn btn-sm btn-danger" onclick="deleteUser(${u.user_id})">Hapus</button>
                        </td>
                    </tr>`;
            });
        }
        $("#tableUsers").html(rows);
    });
}

function resetForm() {
    $("#formUser")[0].reset();
    $("#user_id").val('');
    $("#modalTitle").text("Tambah Pengguna");
}

function editUser(id) {
    $.get(`/admin/api/users/${id}`, function(res) {
        const u = res.data;
        $("#user_id").val(u.user_id);
        $("#nama_lengkap").val(u.nama_lengkap);
        $("#nik").val(u.nik);
        $("#alamat").val(u.alamat);
        $("#no_hp").val(u.no_hp);
        $("#email").val(u.email);
        $("#username").val(u.username);
        $("#role").val(u.role);
        $("#modalTitle").text("Edit Pengguna");
        $("#modalUser").modal('show');
    }).fail(() => {
        alert("Gagal memuat data pengguna.");
    });
}

function deleteUser(id) {
    if (!confirm("Yakin ingin menghapus pengguna ini?")) return;

    $.ajax({
        url: `/admin/api/users/${id}`,
        type: 'DELETE',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
        success: function(res) {
            alert(res.message);
            loadUsers();
        },
        error: function(xhr) {
            alert("Gagal menghapus pengguna:\n" + xhr.responseText);
        }
    });

}

$("#formUser").submit(function(e) {
    e.preventDefault();
    const id = $("#user_id").val();
    const formData = $(this).serialize() + '&_token={{ csrf_token() }}';

    if (id) {
        // Update user
        $.ajax({
            url: `/admin/api/users/${id}`,
            type: 'PUT',
            data: formData,
            success: function(res) {
                alert(res.message);
                $("#modalUser").modal('hide');
                loadUsers();
            },
            error: function(xhr) {
                alert('Gagal memperbarui pengguna: ' + xhr.responseText);
            }
        });
    } else {
        // Tambah user baru
        $.post('/admin/api/users', formData)
            .done(function(res) {
                alert(res.message);
                $("#modalUser").modal('hide');
                loadUsers();
            })
            .fail(function(xhr) {
                alert('Gagal menambahkan pengguna: ' + xhr.responseText);
            });
    }
});

$(document).ready(function() {
    loadUsers();
});
</script>
@endsection
