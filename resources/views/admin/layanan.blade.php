@extends('admin.index')

@section('content')
<div class="container mt-4">
    <h3 class="fw-bold mb-3">⚙️ Manajemen Layanan</h3>

    {{-- Tombol tambah layanan --}}
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalLayanan" onclick="resetForm()">
        <i class="bi bi-plus-circle"></i> Tambah Layanan
    </button>

    {{-- Tabel layanan --}}
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nama Layanan</th>
                <th>Deskripsi</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody id="tableLayanan">
            <tr>
                <td colspan="4" class="text-center text-muted">Memuat data...</td>
            </tr>
        </tbody>
    </table>
</div>

{{-- Modal Tambah/Edit Layanan --}}
<div class="modal fade" id="modalLayanan" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formLayanan">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalTitle">Tambah Layanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="layanan_id">

                    <div class="mb-3">
                        <label for="nama_layanan" class="form-label">Nama Layanan</label>
                        <input type="text" class="form-control" id="nama_layanan" name="nama_layanan" required>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi"></textarea>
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
    $(document).ready(function() {
        loadLayanan();
    });

    function loadLayanan() {
        $.ajax({
            url: "{{ url('/admin/api/layanan') }}",
            type: "GET",
            success: function(res) {
                let rows = "";
                if (!res.data || res.data.length === 0) {
                    rows = '<tr><td colspan="4" class="text-center text-muted">Belum ada layanan.</td></tr>';
                } else {
                    res.data.forEach((l, i) => {
                        rows += `
                            <tr>
                                <td>${i + 1}</td>
                                <td>${l.nama_layanan}</td>
                                <td>${l.deskripsi ?? '-'}</td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="editLayanan(${l.layanan_id})">Edit</button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteLayanan(${l.layanan_id})">Hapus</button>
                                </td>
                            </tr>`;
                    });
                }
                $("#tableLayanan").html(rows);
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                $("#tableLayanan").html('<tr><td colspan="4" class="text-center text-danger">Gagal memuat data.</td></tr>');
            }
        });
    }

    function resetForm() {
        $("#formLayanan")[0].reset();
        $("#layanan_id").val('');
        $("#modalTitle").text("Tambah Layanan");
    }

    function editLayanan(id) {
        $.ajax({
            url: "{{ url('/admin/api/layanan') }}/" + id,
            type: "GET",
            success: function(res) {
                const l = res.data;
                $("#layanan_id").val(l.layanan_id); // 🔥 fix di sini!
                $("#nama_layanan").val(l.nama_layanan);
                $("#deskripsi").val(l.deskripsi);
                $("#modalTitle").text("Edit Layanan");
                $("#modalLayanan").modal('show');
            },
            error: function() {
                alert("Gagal memuat data layanan.");
            }
        });
    }

    function deleteLayanan(id) {
        if (!confirm("Yakin ingin menghapus layanan ini?")) return;

        $.ajax({
            url: "{{ url('/admin/api/layanan') }}/" + id,
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                _method: "DELETE"
            },
            success: function(res) {
                alert(res.message);
                loadLayanan();
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert("Gagal menghapus layanan. Periksa konsol untuk detail.");
            }
        });
    }

    $("#formLayanan").submit(function(e) {
        e.preventDefault();

        const id = $("#layanan_id").val();
        const data = {
            nama_layanan: $("#nama_layanan").val(),
            deskripsi: $("#deskripsi").val(),
            _token: "{{ csrf_token() }}"
        };

        if (id) {
            // UPDATE pakai _method=PUT
            data._method = "PUT";
            $.ajax({
                url: "{{ url('/admin/api/layanan') }}/" + id,
                type: "POST",
                data: data,
                success: function(res) {
                    alert(res.message);
                    $("#modalLayanan").modal('hide');
                    loadLayanan();
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                    alert("Gagal memperbarui layanan.");
                }
            });
        } else {
            // CREATE baru
            $.ajax({
                url: "{{ url('/admin/api/layanan') }}",
                type: "POST",
                data: data,
                success: function(res) {
                    alert(res.message);
                    $("#modalLayanan").modal('hide');
                    loadLayanan();
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                    alert("Gagal menambahkan layanan.");
                }
            });
        }
    }
    );
</script>
@endsection