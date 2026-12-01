
<?php
require_once '../config/koneksi.php';
require_once '../config/auth.php';

cekRole('Admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: data_pengguna.php");
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0 || $id === (int) $_SESSION['user_id']) {
    header("Location: data_pengguna.php");
    exit;
}

$cek = mysqli_prepare($conn, "
    SELECT id FROM users WHERE id = ?
");

mysqli_stmt_bind_param($cek, "i", $id);
mysqli_stmt_execute($cek);

if (mysqli_stmt_get_result($cek)->num_rows === 0) {
    header("Location: data_pengguna.php");
    exit;
}

$hapus = mysqli_prepare($conn, "
    DELETE FROM users WHERE id = ?
");

mysqli_stmt_bind_param($hapus, "i", $id);

if (mysqli_stmt_execute($hapus)) {
    header("Location: data_pengguna.php");
    exit;
}

echo "Pengguna tidak dapat dihapus karena masih memiliki data pengaduan.";
echo '<br><a href="data_pengguna.php">Kembali</a>';
