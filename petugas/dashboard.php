
<?php
require_once '../config/koneksi.php';
require_once '../config/auth.php';

cekRole('Petugas');

$statistik = mysqli_query($conn, "
    SELECT
        COUNT(*) AS total,
        SUM(status = 'Baru') AS baru,
        SUM(status = 'Diproses') AS diproses,
        SUM(status = 'Selesai') AS selesai
    FROM complaints
");

$data = mysqli_fetch_assoc($statistik);

$query = mysqli_query($conn, "
    SELECT
        complaints.*,
        users.nama,
        categories.nama_kategori
    FROM complaints
    JOIN users ON complaints.user_id = users.id
    JOIN categories ON complaints.category_id = categories.id
    ORDER BY complaints.tanggal DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Petugas</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            Pengaduan Sekolah
        </a>

        <div class="d-flex align-items-center gap-3">
            <span class="text-white">
                <?= htmlspecialchars($_SESSION['nama']); ?>
            </span>
            <a href="../logout.php" class="btn btn-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-4">

    <div class="mb-4">
        <h3 class="fw-bold">Dashboard Petugas</h3>
        <p class="text-muted">Kelola dan pantau pengaduan dari pelapor.</p>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Pengaduan</p>
                    <h3><?= $data['total'] ?? 0; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Baru</p>
                    <h3><?= $data['baru'] ?? 0; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Diproses</p>
                    <h3><?= $data['diproses'] ?? 0; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Selesai</p>
                    <h3><?= $data['selesai'] ?? 0; ?></h3>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Daftar Pengaduan Masuk</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nomor Pengaduan</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Judul</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (mysqli_num_rows($query) > 0): ?>
                        <?php $no = 1; ?>

                        <?php while ($row = mysqli_fetch_assoc($query)): ?>
                            <?php
                            $warna = [
                                'Baru' => 'secondary',
                                'Diproses' => 'warning',
                                'Selesai' => 'success'
                            ];
                            ?>

                            <tr>
                                <td><?= $no++; ?></td>

                                <td>
                                    <?= htmlspecialchars($row['nomor_pengaduan']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['nama']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['nama_kategori']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['judul']); ?>
                                </td>

                                <td>
                                    <?= date('d-m-Y', strtotime($row['tanggal'])); ?>
                                </td>

                                <td>
                                    <span class="badge bg-<?= $warna[$row['status']]; ?>">
                                        <?= htmlspecialchars($row['status']); ?>
                                    </span>
                                </td>

                                <td>
                                    <a href="detail_pengaduan.php?id=<?= $row['id']; ?>"
                                       class="btn btn-success btn-sm">
                                        Detail
                                    </a>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada pengaduan masuk.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
