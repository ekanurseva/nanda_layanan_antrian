<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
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
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white text-center">
                    <h5>Login</h5>
                </div>
                <div class="card-body">
                    <form id="formLogin" method="POST" action="/login">
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" class="form-control" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                    <div class="text-center mt-3">
                        <a href="/register">Belum punya akun? Daftar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$("#formLogin").submit(function(e) {
    e.preventDefault();

    $.ajax({
        url: "/login",
        type: "POST",
        data: $(this).serialize(),
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
        },
        success: function(res) {
            const user = res.data;
            localStorage.setItem("user", JSON.stringify(user));

            alert("Login berhasil!");

            if (user.role === "admin") {
                window.location.href = "/admin";
            } else {
                window.location.href = "/antrian";
            }
        },
        error: function(xhr) {
            alert("Username atau password salah.");
            console.error(xhr.responseText);
        }
    });
});
</script>
</body>
</html>
