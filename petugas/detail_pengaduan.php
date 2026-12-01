
<?php
require_once '../config/koneksi.php';
require_once '../config/auth.php';

cekRole('Petugas');

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

if ($id <= 0) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $status = $_POST['status'] ?? '';

    $status_valid = ['Baru', 'Diproses', 'Selesai'];

    if (!in_array($status, $status_valid, true)) {

        $error = "Status tidak valid!";

    } else {

        $update = mysqli_prepare($conn, "
            UPDATE complaints
            SET status = ?
            WHERE id = ?
        ");

        if (!$update) {

            $error = "Gagal menyiapkan perubahan: " . mysqli_error($conn);

        } else {

            mysqli_stmt_bind_param($update, "si", $status, $id);

            if (mysqli_stmt_execute($update)) {

                mysqli_stmt_close($update);

                $pesan = "Status pengaduan berhasil diperbarui menjadi " . $status . "!";

                echo "<script>
                    alert(" . json_encode($pesan) . ");
                    window.location.href = 'dashboard.php';
                </script>";

                exit;

            } else {

                $error = "Status gagal diperbarui: " .
                    mysqli_stmt_error($update);

                mysqli_stmt_close($update);
            }
        }
    }
}

// Mengambil data pengaduan
$query = mysqli_prepare($conn, "
    SELECT complaints.*, users.nama, users.username,
           categories.nama_kategori
    FROM complaints
    JOIN users ON complaints.user_id = users.id
    JOIN categories ON complaints.category_id = categories.id
    WHERE complaints.id = ?
");

if (!$query) {
    die("Query gagal: " . htmlspecialchars(mysqli_error($conn)));
}

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($hasil);

mysqli_stmt_close($query);

if (!$data) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Detail Pengaduan</title>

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

    <a href="dashboard.php" class="text-decoration-none">
        &larr; Kembali ke Dashboard
    </a>

    <div class="card border-0 shadow-sm mt-3">
        <div class="card-body p-4">

            <h4 class="fw-bold mb-4">
                Detail Pengaduan
            </h4>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <div class="table-responsive">

                <table class="table">

                    <tr>
                        <th width="180">Nomor Pengaduan</th>
                        <td><?= htmlspecialchars($data['nomor_pengaduan']); ?></td>
                    </tr>

                    <tr>
                        <th>Nama Pelapor</th>
                        <td><?= htmlspecialchars($data['nama']); ?></td>
                    </tr>

                    <tr>
                        <th>Kategori</th>
                        <td><?= htmlspecialchars($data['nama_kategori']); ?></td>
                    </tr>

                    <tr>
                        <th>Judul</th>
                        <td><?= htmlspecialchars($data['judul']); ?></td>
                    </tr>

                    <tr>
                        <th>Tanggal</th>
                        <td>
                            <?= date('d-m-Y H:i', strtotime($data['tanggal'])); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Isi Pengaduan</th>
                        <td><?= nl2br(htmlspecialchars($data['isi'])); ?></td>
                    </tr>

                    <tr>
                        <th>Status Saat Ini</th>
                        <td>
                            <span class="badge bg-secondary">
                                <?= htmlspecialchars($data['status']); ?>
                            </span>
                        </td>
                    </tr>

                </table>

            </div>

            <hr>

            <form method="POST" action="detail_pengaduan.php?id=<?= $id; ?>">

                <input type="hidden" name="id" value="<?= $id; ?>">

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Perbarui Status Pengaduan
                    </label>

                    <select name="status" class="form-select" required>

                        <option value="Baru"
                            <?= $data['status'] === 'Baru' ? 'selected' : ''; ?>>
                            Baru
                        </option>

                        <option value="Diproses"
                            <?= $data['status'] === 'Diproses' ? 'selected' : ''; ?>>
                            Diproses
                        </option>

                        <option value="Selesai"
                            <?= $data['status'] === 'Selesai' ? 'selected' : ''; ?>>
                            Selesai
                        </option>

                    </select>

                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Perubahan
                </button>

                <a href="dashboard.php" class="btn btn-secondary">
                    Kembali ke Dashboard
                </a>

            </form>

        </div>
    </div>

</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>
