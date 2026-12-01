
<?php
require_once '../config/koneksi.php';
require_once '../config/auth.php';

cekRole('Admin');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    $role_valid = ['Admin', 'Petugas', 'Pelapor'];

    if ($nama === '' || $username === '' || $password === '') {
        $error = "Semua kolom wajib diisi!";
    } elseif (!in_array($role, $role_valid, true)) {
        $error = "Role tidak valid!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        $cek = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($cek, "s", $username);
        mysqli_stmt_execute($cek);

        if (mysqli_stmt_get_result($cek)->num_rows > 0) {
            $error = "Username sudah digunakan!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $insert = mysqli_prepare($conn, "
                INSERT INTO users (nama, username, password, role)
                VALUES (?, ?, ?, ?)
            ");

            mysqli_stmt_bind_param(
                $insert,
                "ssss",
                $nama,
                $username,
                $hash,
                $role
            );

            if (mysqli_stmt_execute($insert)) {
                header("Location: data_pengguna.php");
                exit;
            } else {
                $error = "Pengguna gagal ditambahkan!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Pengguna</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            Pengaduan Sekolah | Admin
        </a>
        <a href="../logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-7">

            <a href="data_pengguna.php" class="text-decoration-none">
                &larr; Kembali ke Data Pengguna
            </a>

            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-4">Tambah Pengguna</h4>

                    <?php if ($error !== ''): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control"
                                value="<?= htmlspecialchars($_POST['nama'] ?? ''); ?>"
                                maxlength="100" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control"
                                value="<?= htmlspecialchars($_POST['username'] ?? ''); ?>"
                                maxlength="50" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password"
                                class="form-control" minlength="6" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Role Pengguna</label>
                            <select name="role" class="form-select" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="Admin">Admin</option>
                                <option value="Petugas">Petugas</option>
                                <option value="Pelapor">Pelapor</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-success">
                            Simpan Pengguna
                        </button>

                        <a href="data_pengguna.php" class="btn btn-secondary">
                            Batal
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
