@extends('layouts.main')
@section('title', 'Dashboard Admin')

@section('content')
<div class="row text-center">
  <div class="col-md-3">
  <div class="card shadow-sm">
    <div class="card-body text-center">
      <h4>Pengguna</h4>
      <h2 id="countUser">0</h2>
      <a href="{{ url('/admin/users') }}" class="btn btn-outline-primary">Kelola</a>
    </div>
  </div>
</div>

<div class="col-md-3">
  <div class="card shadow-sm">
    <div class="card-body text-center">
      <h4>Layanan</h4>
      <h2 id="countLayanan">0</h2>
      <a href="{{ url('/admin/layanan') }}" class="btn btn-outline-primary">Kelola</a>
    </div>
  </div>
</div>

<div class="col-md-3">
  <div class="card shadow-sm">
    <div class="card-body text-center">
      <h4>Antrian Hari Ini</h4>
      <h2 id="countAntrian">0</h2>
      <a href="{{ url('/admin/antrian') }}" class="btn btn-outline-primary">Lihat</a>
    </div>
  </div>
</div>

<div class="col-md-3">
  <div class="card shadow-sm">
    <div class="card-body text-center">
      <h4>Laporan</h4>
      <h2 id="countLaporan">0</h2>
      <a href="{{ url('/admin/laporan') }}" class="btn btn-outline-primary">Cetak</a>
    </div>
  </div>
</div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Panggil API dashboard
    fetch("/admin/api/dashboard")
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                const data = result.data;
                // Update elemen di dashboard
                document.getElementById("countUser").textContent = data.pengguna;
                document.getElementById("countLayanan").textContent = data.layanan;
                document.getElementById("countAntrian").textContent = data.antrian_hari_ini;
                document.getElementById("countLaporan").textContent = data.laporan;
            } else {
                console.error("Gagal mengambil data dashboard:", result);
            }
        })
        .catch(err => console.error("Error:", err));
});

const user = JSON.parse(localStorage.getItem("user") || "{}");
if (!user.role || user.role !== "admin") {
    alert("Akses ditolak! Hanya admin yang bisa mengakses halaman ini.");
    window.location.href = "/login";
}
</script>

@endsection
