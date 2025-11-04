<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <button type="button" class="btn btn-outline-light">LOGO</button>
    <span class="ms-2 text-white fw-bold">Desa Gintung Lor</span>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul id="navMenu" class="navbar-nav ms-auto"></ul>
    </div>
  </div>
</nav>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const user = JSON.parse(localStorage.getItem("user") || "{}");
  const navMenu = document.getElementById("navMenu");
  const currentPath = window.location.pathname;
  let menuHTML = "";

  // 🔹 Jika role admin
  if (user.role === "admin") {
    menuHTML = `
      <li class="nav-item">
        <a class="nav-link ${currentPath === '/admin' ? 'active fw-bold text-light' : ''}" href="/admin">Beranda</a>
      </li>
      <li class="nav-item">
        <a class="nav-link ${currentPath.includes('/admin/users') ? 'active fw-bold text-light' : ''}" href="/admin/users">Pengguna</a>
      </li>
      <li class="nav-item">
        <a class="nav-link ${currentPath.includes('/admin/layanan') ? 'active fw-bold text-light' : ''}" href="/admin/layanan">Layanan</a>
      </li>
      <li class="nav-item">
        <a class="nav-link ${currentPath.includes('/admin/antrian') ? 'active fw-bold text-light' : ''}" href="/admin/antrian">Antrian</a>
      </li>
      <li class="nav-item">
        <a class="nav-link ${currentPath.includes('/admin/laporan') ? 'active fw-bold text-light' : ''}" href="/admin/laporan">Laporan</a>
      </li>
      <li class="nav-item">
        <button id="logoutBtn" class="btn btn-sm btn-outline-light mt-1 ms-2">Logout</button>
      </li>
    `;
  }

  // 🔹 Jika role masyarakat
  else if (user.role === "masyarakat") {
    menuHTML = `
      <li class="nav-item">
        <a class="nav-link ${currentPath.includes('/antrian') ? 'active fw-bold text-light' : ''}" href="/antrian">Antrian Saya</a>
      </li>
      <li class="nav-item">
        <button id="logoutBtn" class="btn btn-sm btn-outline-light mt-1 ms-2">Logout</button>
      </li>
    `;
  }

  navMenu.innerHTML = menuHTML;

  // 🔸 Logout handler
  const logoutBtn = document.getElementById("logoutBtn");
  if (logoutBtn) {
    logoutBtn.addEventListener("click", function () {
      if (confirm("Yakin ingin logout?")) {
        localStorage.removeItem("user");
        window.location.href = "/login";
      }
    });
  }
});
</script>

<style>
.navbar .nav-link.active {
  background-color: rgba(255, 255, 255, 0.2);
  border-radius: 6px;
  transition: background-color 0.3s ease;
}
</style>
