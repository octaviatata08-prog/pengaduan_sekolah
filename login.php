
<?php
session_start();
require_once 'config/koneksi.php';

$error = '';

// Jika sudah login, arahkan sesuai role
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'Admin') {
        header("Location: admin/dashboard.php");
    } elseif ($_SESSION['role'] === 'Petugas') {
        header("Location: petugas/dashboard.php");
    } elseif ($_SESSION['role'] === 'Pelapor') {
        header("Location: pelapor/dashboard.php");
    } else {
        session_destroy();
        header("Location: login.php");
    }

    exit;
}

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $query = mysqli_prepare(
        $conn,
        "SELECT * FROM users WHERE username = ?"
    );

    mysqli_stmt_bind_param($query, "s", $username);
    mysqli_stmt_execute($query);

    $result = mysqli_stmt_get_result($query);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Arahkan sesuai role
        if ($user['role'] === 'Admin') {
            header("Location: admin/dashboard.php");
        } elseif ($user['role'] === 'Petugas') {
            header("Location: petugas/dashboard.php");
        } elseif ($user['role'] === 'Pelapor') {
            header("Location: pelapor/dashboard.php");
        } else {
            session_destroy();
            header("Location: login.php");
        }

        exit;

    } else {
        $error = "Username atau password salah!";
    }

    mysqli_stmt_close($query);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pengaduan Sekolah</title>

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container min-vh-100 d-flex justify-content-center align-items-center">

    <div class="card shadow border-0 rounded-4"
         style="width: 100%; max-width: 420px;">

        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <h3 class="fw-bold text-success">
                    Pengaduan Sekolah
                </h3>

                <p class="text-muted">
                    Silakan masuk ke akun Anda
                </p>
            </div>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Username</label>

                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-success w-100">
                    Login
                </button>

            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                Sistem Pengaduan Layanan Sekolah
            </p>

        </div>
    </div>

</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>
