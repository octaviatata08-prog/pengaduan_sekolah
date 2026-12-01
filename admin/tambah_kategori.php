
<?php
require_once '../config/koneksi.php';
require_once '../config/auth.php';

cekRole('Pelapor');

$error = '';

$kategori = mysqli_query($conn, "
    SELECT * FROM categories
    ORDER BY nama_kategori ASC
");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user_id = $_SESSION['user_id'];
    $category_id = (int) ($_POST['category_id'] ?? 0);
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');

    if ($category_id <= 0 || $judul === '' || $isi === '') {

        $error = "Semua kolom wajib diisi!";

    } else {

        $cek = mysqli_prepare($conn, "
            SELECT id FROM categories WHERE id = ?
        ");

        mysqli_stmt_bind_param($cek, "i", $category_id);
        mysqli_stmt_execute($cek);

        $hasil = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasil) === 0) {

            $error = "Kategori tidak valid!";

        } else {

            $nomor = 'ADU-' . date('Ymd') . '-' .
                strtoupper(bin2hex(random_bytes(3)));

            $query = mysqli_prepare($conn, "
                INSERT INTO complaints
                (nomor_pengaduan, user_id, category_id, judul, isi)
                VALUES (?, ?, ?, ?, ?)
            ");

            mysqli_stmt_bind_param(
                $query,
                "siiss",
                $nomor,
                $user_id,
                $category_id,
                $judul,
                $isi
            );

            if (mysqli_stmt_execute($query)) {

                header("Location: dashboard.php");
                exit;

            } else {

                $error = "Pengaduan gagal disimpan!";
            }

            mysqli_stmt_close($query);
        }

        mysqli_stmt_close($cek);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Buat Pengaduan</title>

    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-success">
    <div class="container">

        <a class="navbar-brand fw-bold" href="dashboard.php">
            Pengaduan Sekolah
        </a>

        <a href="../logout.php" class="btn btn-light btn-sm">
            Logout
        </a>

    </div>
</nav>

<div class="container py-4">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="mb-3">
                <a href="dashboard.php" class="text-decoration-none">
                    &larr; Kembali ke Dashboard
                </a>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-1">
                        Buat Pengaduan
                    </h4>

                    <p class="text-muted mb-4">
                        Sampaikan pengaduan atau keluhan layanan sekolah.
                    </p>

                    <?php if ($error !== ''): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Kategori Pengaduan
                            </label>

                            <select name="category_id"
                                class="form-select" required>

                                <option value="">
                                    -- Pilih Kategori --
                                </option>

                                <?php while ($row = mysqli_fetch_assoc($kategori)): ?>

                                    <option
                                        value="<?= $row['id']; ?>"
                                        <?= (
                                            isset($_POST['category_id']) &&
                                            $_POST['category_id'] == $row['id']
                                        ) ? 'selected' : ''; ?>>

                                        <?= htmlspecialchars($row['nama_kategori']); ?>

                                    </option>

                                <?php endwhile; ?>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Judul Pengaduan
                            </label>

                            <input
                                type="text"
                                name="judul"
                                class="form-control"
                                placeholder="Masukkan judul pengaduan"
                                value="<?= htmlspecialchars($_POST['judul'] ?? ''); ?>"
                                maxlength="150"
                                required>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Isi Pengaduan
                            </label>

                            <textarea
                                name="isi"
                                class="form-control"
                                rows="5"
                                placeholder="Jelaskan pengaduan secara lengkap..."
                                required><?= htmlspecialchars($_POST['isi'] ?? ''); ?></textarea>

                        </div>

                        <button type="submit" class="btn btn-success">
                            Kirim Pengaduan
                        </button>

                        <a href="dashboard.php" class="btn btn-secondary">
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
