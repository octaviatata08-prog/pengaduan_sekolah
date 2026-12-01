
<?php
require_once '../config/koneksi.php';
require_once '../config/auth.php';

cekRole('Admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: data_kategori.php");
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0) {
    header("Location: data_kategori.php");
    exit;
}

$cek = mysqli_prepare($conn, "
    SELECT id FROM categories WHERE id = ?
");
mysqli_stmt_bind_param($cek, "i", $id);
mysqli_stmt_execute($cek);

if (mysqli_stmt_get_result($cek)->num_rows === 0) {
    header("Location: data_kategori.php");
    exit;
}

$hapus = mysqli_prepare($conn, "
    DELETE FROM categories WHERE id = ?
");
mysqli_stmt_bind_param($hapus, "i", $id);

if (mysqli_stmt_execute($hapus)) {
    header("Location: data_kategori.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Gagal Menghapus Kategori</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="alert alert-danger">
        <h5 class="fw-bold">Kategori tidak dapat dihapus!</h5>
        Kategori ini mungkin masih digunakan oleh data pengaduan.
    </div>

    <a href="data_kategori.php" class="btn btn-success">
        Kembali
    </a>
</div>

</body>
</html>
