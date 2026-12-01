
<?php
require_once '../config/koneksi.php';
require_once '../config/auth.php';

cekRole('Pelapor');

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = (int) $_GET['id'];

// Ambil detail laporan milik Pelapor yang sedang login
$query = mysqli_prepare($conn, "
    SELECT
        complaints.*,
        categories.nama_kategori
    FROM complaints
    JOIN categories
        ON complaints.category_id = categories.id
    WHERE complaints.id = ?
    AND complaints.user_id = ?
    LIMIT 1
");

mysqli_stmt_bind_param($query, "ii", $id, $user_id);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$laporan = mysqli_fetch_assoc($result);

// Jika laporan tidak ditemukan atau bukan miliknya
if (!$laporan) {
    header("Location: dashboard.php");
    exit;
}

$warna = [
    'Baru' => 'secondary',
    'Diproses' => 'warning',
    'Selesai' => 'success'
];

$status = $laporan['status'];
$badge = $warna[$status] ?? 'secondary';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Detail Laporan - Pengaduan Sekolah</title>

    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">

    <style>
        body {
            background: #f5f8f6;
        }

        .navbar {
            background: #198754;
        }

        .card {
            border: none;
            border-radius: 15px;
        }

        .label-data {
            color: #6c757d;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .isi-data {
            font-weight: 500;
            color: #212529;
            overflow-wrap: anywhere;
        }

        .status-box {
            background: #f0f7f3;
            border-radius: 12px;
            padding: 18px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark shadow-sm">
    <div class="container">
        <a href="dashboard.php" class="navbar-brand fw-bold">
            Pengaduan Sekolah
        </a>

        <div class="d-flex align-items-center gap-3">
            <span class="text-white">
                <?= htmlspecialchars($_SESSION['nama']); ?>
            </span>

            <a href="../logout.php" class="btn btn-light btn-sm">
                Logout
            </a>
        </div>
    </div>
</nav>

<div class="container py-4">

    <div class="mb-4">
        <a href="dashboard.php"
           class="btn btn-outline-success btn-sm mb-3">
            Kembali ke Riwayat
        </a>

        <h3 class="fw-bold">Detail Laporan</h3>

        <p class="text-muted mb-0">
            Informasi lengkap pengaduan yang telah kamu kirim.
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex flex-column flex-md-row
                        justify-content-between gap-3 mb-4">

                <div>
                    <p class="label-data">Nomor Pengaduan</p>

                    <h5 class="fw-bold text-success">
                        <?= htmlspecialchars($laporan['nomor_pengaduan']); ?>
                    </h5>
                </div>

                <div class="status-box">
                    <p class="label-data">Status Laporan</p>

                    <span class="badge bg-<?= $badge; ?> fs-6">
                        <?= htmlspecialchars($status); ?>
                    </span>
                </div>

            </div>

            <hr>

            <div class="row g-4">

                <div class="col-md-6">
                    <p class="label-data">Judul Pengaduan</p>

                    <div class="isi-data">
                        <?= htmlspecialchars($laporan['judul']); ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <p class="label-data">Kategori</p>

                    <div class="isi-data">
                        <?= htmlspecialchars($laporan['nama_kategori']); ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <p class="label-data">Tanggal Pengaduan</p>

                    <div class="isi-data">
                        <?= date('d-m-Y H:i', strtotime($laporan['tanggal'])); ?>
                    </div>
                </div>

                <div class="col-12">
                    <p class="label-data">Isi Pengaduan</p>

                    <div class="isi-data bg-light rounded-3 p-3"
                         style="white-space: pre-line;">
                        <?= htmlspecialchars($laporan['isi']); ?>
                    </div>
                </div>

            </div>

            <hr class="my-4">

            <div>
                <h6 class="fw-bold mb-2">Informasi Penanganan</h6>

                <?php if ($status === 'Baru'): ?>

                    <div class="alert alert-secondary mb-0">
                        Laporan sudah diterima dan menunggu penanganan petugas.
                    </div>

                <?php elseif ($status === 'Diproses'): ?>

                    <div class="alert alert-warning mb-0">
                        Laporan sedang dalam proses penanganan petugas.
                    </div>

                <?php elseif ($status === 'Selesai'): ?>

                    <div class="alert alert-success mb-0">
                        Laporan telah selesai ditangani oleh petugas.
                    </div>

                <?php endif; ?>

            </div>

        </div>
    </div>

</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>
