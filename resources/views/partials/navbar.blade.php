<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">

    {{-- Logo dan nama desa --}}
    <div class="d-flex align-items-center">

      <button
        type="button"
        class="btn btn-outline-light btn-sm"
      >
        LOGO
      </button>

      <span class="ms-2 text-white fw-bold">
        Desa Gintung Lor
      </span>

    </div>


    {{-- Toggle Mobile --}}
    <button
      type="button"
      class="navbar-toggler"
      data-bs-toggle="collapse"
      data-bs-target="#navbarNav"
      aria-controls="navbarNav"
      aria-expanded="false"
      aria-label="Toggle navigation"
    >
      <span class="navbar-toggler-icon"></span>
    </button>


    {{-- Menu --}}
    <div
      class="collapse navbar-collapse"
      id="navbarNav"
    >

      <ul
        id="navMenu"
        class="navbar-nav ms-auto align-items-lg-center gap-1"
      ></ul>

    </div>

  </div>
</nav>


<script>

document.addEventListener("DOMContentLoaded", function () {

    const user = JSON.parse(
        localStorage.getItem("user") || "{}"
    );

    const navMenu =
        document.getElementById("navMenu");

    const currentPath =
        window.location.pathname;

    let menuHTML = "";


    // ========================================================
    // ADMIN
    // ========================================================

    if (user.role === "admin") {

        menuHTML = `

            <li class="nav-item">
                <a
                    class="nav-link nav-button ${
                        currentPath === '/admin'
                            ? 'active'
                            : ''
                    }"
                    href="/admin"
                >
                    Beranda
                </a>
            </li>


            <li class="nav-item">
                <a
                    class="nav-link nav-button ${
                        currentPath.includes('/admin/users')
                            ? 'active'
                            : ''
                    }"
                    href="/admin/users"
                >
                    Pengguna
                </a>
            </li>


            <li class="nav-item">
                <a
                    class="nav-link nav-button ${
                        currentPath.includes('/admin/layanan')
                            ? 'active'
                            : ''
                    }"
                    href="/admin/layanan"
                >
                    Layanan
                </a>
            </li>


            <li class="nav-item">
                <a
                    class="nav-link nav-button ${
                        currentPath.includes('/admin/antrian')
                            ? 'active'
                            : ''
                    }"
                    href="/admin/antrian"
                >
                    Antrian
                </a>
            </li>


            <li class="nav-item">
                <a
                    class="nav-link nav-button ${
                        currentPath.includes('/admin/berkas')
                            ? 'active'
                            : ''
                    }"
                    href="/admin/berkas"
                >
                    Berkas
                </a>
            </li>


            <li class="nav-item">
                <a
                    class="nav-link nav-button ${
                        currentPath.includes('/admin/pengaduan')
                            ? 'active'
                            : ''
                    }"
                    href="/admin/pengaduan"
                >
                    Pengaduan
                </a>
            </li>


            <li class="nav-item">
                <a
                    class="nav-link nav-button ${
                        currentPath.includes('/admin/laporan')
                            ? 'active'
                            : ''
                    }"
                    href="/admin/laporan"
                >
                    Laporan
                </a>
            </li>


            <li class="nav-item ms-lg-1">
                <button
                    id="logoutBtn"
                    class="btn btn-sm btn-outline-light"
                >
                    Logout
                </button>
            </li>

        `;

    }


    // ========================================================
    // MASYARAKAT
    // ========================================================

    else if (user.role === "masyarakat") {

        menuHTML = `

            {{-- Antrian Saya --}}
            <li class="nav-item">

                <a
                    class="nav-link nav-button ${
                        currentPath === '/antrian'
                            ? 'active'
                            : ''
                    }"
                    href="/antrian"
                >
                    <i class="bi bi-person-fill"></i>
                    Antrian Saya
                </a>

            </li>


            {{-- Cek Status Berkas --}}
            <li class="nav-item">

                <a
                    class="nav-link nav-button ${
                        currentPath === '/berkas'
                            ? 'active'
                            : ''
                    }"
                    href="/berkas"
                >
                    <i class="bi bi-file-earmark-text-fill"></i>
                    Cek Status Berkas
                </a>

            </li>


            {{-- Pengaduan Layanan --}}
            <li class="nav-item">

                <a
                    class="nav-link nav-button ${
                        currentPath === '/pengaduan'
                            ? 'active'
                            : ''
                    }"
                    href="/pengaduan"
                >
                    <i class="bi bi-chat-fill"></i>
                    Pengaduan Layanan
                </a>

            </li>


            {{-- Logout --}}
            <li class="nav-item ms-lg-1">

                <button
                    id="logoutBtn"
                    class="btn btn-sm btn-outline-light"
                >
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </button>

            </li>

        `;

    }


    navMenu.innerHTML = menuHTML;


    // ========================================================
    // LOGOUT
    // ========================================================

    const logoutBtn =
        document.getElementById("logoutBtn");


    if (logoutBtn) {

        logoutBtn.addEventListener(
            "click",
            function () {

                if (
                    confirm("Yakin ingin logout?")
                ) {

                    localStorage.removeItem("user");

                    window.location.href =
                        "/login";

                }

            }
        );

    }

});

</script>


<style>

/*
|--------------------------------------------------------------------------
| Navbar
|--------------------------------------------------------------------------
| Font-size TIDAK diubah.
| Bootstrap tetap menggunakan ukuran font bawaan.
|--------------------------------------------------------------------------
*/

.navbar .nav-button {

    border: 1px solid rgba(255, 255, 255, 0.55);

    border-radius: 4px;

    padding-left: 9px;
    padding-right: 9px;

    margin-left: 2px;
    margin-right: 2px;

    color: #fff;

    transition:
        background-color 0.2s ease,
        border-color 0.2s ease;

}


.navbar .nav-button:hover {

    background-color:
        rgba(255, 255, 255, 0.15);

    border-color: #fff;

    color: #fff;

}


.navbar .nav-button.active {

    background-color:
        rgba(255, 255, 255, 0.25);

    border-color: #fff;

    color: #fff;

    font-weight: 600;

}


.navbar .nav-button i {

    margin-right: 3px;

}


@media (max-width: 991.98px) {

    .navbar .nav-button {

        margin-top: 3px;
        margin-bottom: 3px;

        margin-left: 0;
        margin-right: 0;

    }

}

</style>