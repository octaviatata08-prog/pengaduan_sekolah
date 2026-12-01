
<?php
require_once '../config/koneksi.php';
require_once '../config/auth.php';

cekRole('Admin');

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$query = mysqli_prepare($conn, "
    SELECT * FROM categories WHERE id = ?
");
mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$kategori = mysqli_fetch_assoc(mysqli_stmt_get_result($query));

if (!$kategori) {
    header("Location: data_kategori.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_kategori']);

    if ($nama === '') {
        $error = "Nama kategori wajib diisi!";
    } else {
        $cek = mysqli_prepare($conn, "
            SELECT id FROM categories
            WHERE nama_kategori = ? AND id != ?
        ");
        mysqli_stmt_bind_param($cek, "si", $nama, $id);
        mysqli_stmt_execute($cek);

        if (mysqli_stmt_get_result($cek)->num_rows > 0) {
            $error = "Nama kategori sudah digunakan!";
        } else {
            $update = mysqli_prepare($conn, "
                UPDATE categories
                SET nama_kategori = ?
                WHERE id = ?
            ");
            mysqli_stmt_bind_param($update, "si", $nama, $id);

            if (mysqli_stmt_execute($update)) {
                header("Location: data_kategori.php");
                exit;
            } else {
                $error = "Kategori gagal diperbarui!";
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
    <title>Edit Kategori</title>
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

            <a href="data_kategori.php" class="text-decoration-none">
                &larr; Kembali ke Data Kategori
            </a>

            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-4">Edit Kategori</h4>

                    <?php if ($error !== ''): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-4">
                            <label class="form-label">Nama Kategori</label>
                            <input type="text"
                                   name="nama_kategori"
                                   class="form-control"
                                   maxlength="100"
                                   value="<?= htmlspecialchars($_POST['nama_kategori'] ?? $kategori['nama_kategori']); ?>"
                                   required>
                        </div>

                        <button type="submit" class="btn btn-success">
                            Simpan Perubahan
                        </button>

                        <a href="data_kategori.php" class="btn btn-secondary">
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
