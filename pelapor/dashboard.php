
<?php
require_once '../config/koneksi.php';
require_once '../config/auth.php';

cekRole('Pelapor');

$user_id = $_SESSION['user_id'];

// Statistik laporan
$query = mysqli_prepare($conn, "
    SELECT
        COUNT(*) AS total,
        SUM(status = 'Baru') AS baru,
        SUM(status = 'Diproses') AS diproses,
        SUM(status = 'Selesai') AS selesai
    FROM complaints
    WHERE user_id = ?
");

mysqli_stmt_bind_param($query, "i", $user_id);
mysqli_stmt_execute($query);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($query));

// Ambil riwayat laporan
$list = mysqli_prepare($conn, "
    SELECT
        complaints.*,
        categories.nama_kategori
    FROM complaints
    JOIN categories
        ON complaints.category_id = categories.id
    WHERE complaints.user_id = ?
    ORDER BY complaints.tanggal DESC
");

mysqli_stmt_bind_param($list, "i", $user_id);
mysqli_stmt_execute($list);
$pengaduan = mysqli_stmt_get_result($list);

function badgeStatus($status)
{
    $warna = [
        'Baru' => 'secondary',
        'Diproses' => 'warning',
        'Selesai' => 'success'
    ];

    return $warna[$status] ?? 'secondary';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Pelapor</title>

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
            border-radius: 14px;
        }

        .stat-card {
            transition: 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .table thead th {
            background: #f0f7f3;
            color: #198754;
            white-space: nowrap;
        }

        .table td {
            white-space: nowrap;
        }

        .judul-section {
            font-weight: 700;
        }

        .btn-success {
            background: #198754;
        }

        .search-box {
            max-width: 320px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold" href="dashboard.php">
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

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold">Dashboard Pelapor</h3>

        <p class="text-muted mb-0">
            Selamat datang! Pantau perkembangan laporan pengaduanmu di sini.
        </p>
    </div>

    <!-- STATISTIK -->
    <div class="row g-3 mb-4">

        <div class="col-md-3 col-6">
            <div class="card shadow-sm stat-card">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Laporan</p>
                    <h3 class="fw-bold mb-0">
                        <?= $data['total'] ?? 0; ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card shadow-sm stat-card">
                <div class="card-body">
                    <p class="text-muted mb-1">Baru</p>
                    <h3 class="fw-bold text-secondary mb-0">
                        <?= $data['baru'] ?? 0; ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card shadow-sm stat-card">
                <div class="card-body">
                    <p class="text-muted mb-1">Diproses</p>
                    <h3 class="fw-bold text-warning mb-0">
                        <?= $data['diproses'] ?? 0; ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card shadow-sm stat-card">
                <div class="card-body">
                    <p class="text-muted mb-1">Selesai</p>
                    <h3 class="fw-bold text-success mb-0">
                        <?= $data['selesai'] ?? 0; ?>
                    </h3>
                </div>
            </div>
        </div>

    </div>

    <!-- RIWAYAT LAPORAN -->
    <div class="card shadow-sm">

        <div class="card-body p-3 p-md-4">

            <div class="d-flex flex-column flex-md-row
                        justify-content-between align-items-md-center gap-3 mb-4">

                <div>
                    <h5 class="judul-section mb-1">
                        Riwayat Laporan Saya
                    </h5>

                    <p class="text-muted small mb-0">
                        Daftar seluruh pengaduan yang pernah kamu kirim.
                    </p>
                </div>

                <a href="tambah_pengaduan.php" class="btn btn-success">
                    + Buat Laporan Baru
                </a>

            </div>

            <!-- PENCARIAN DAN FILTER -->
            <div class="row g-2 mb-3">

                <div class="col-md-7">
                    <input
                        type="text"
                        id="cariLaporan"
                        class="form-control"
                        placeholder="Cari nomor atau judul laporan..."
                    >
                </div>

                <div class="col-md-5">
                    <select id="filterStatus" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Baru">Baru</option>
                        <option value="Diproses">Diproses</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>

            </div>

            <!-- TABEL -->
            <div class="table-responsive">

                <table class="table table-hover align-middle" id="tabelLaporan">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nomor Laporan</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (mysqli_num_rows($pengaduan) > 0): ?>

                        <?php $no = 1; ?>

                        <?php while ($row = mysqli_fetch_assoc($pengaduan)): ?>

                            <tr class="baris-laporan">

                                <td><?= $no++; ?></td>

                                <td class="nomor">
                                    <?= htmlspecialchars($row['nomor_pengaduan']); ?>
                                </td>

                                <td class="judul">
                                    <?= htmlspecialchars($row['judul']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['nama_kategori']); ?>
                                </td>

                                <td>
                                    <?= date('d-m-Y', strtotime($row['tanggal'])); ?>
                                </td>

                                <td>
                                    <span class="badge bg-<?= badgeStatus($row['status']); ?>">
                                        <?= htmlspecialchars($row['status']); ?>
                                    </span>
                                </td>

                                <td>
                                    <a
                                        href="detail_pengaduan.php?id=<?= (int)$row['id']; ?>"
                                        class="btn btn-sm btn-outline-success"
                                    >
                                        Lihat Detail
                                    </a>
                                </td>

                                <td class="status-data d-none">
                                    <?= htmlspecialchars($row['status']); ?>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                        <tr id="tidakDitemukan" class="d-none">
                            <td colspan="8" class="text-center text-muted py-4">
                                Laporan tidak ditemukan.
                            </td>
                        </tr>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center py-5">

                                <h6 class="fw-bold">
                                    Belum Ada Riwayat Laporan
                                </h6>

                                <p class="text-muted mb-3">
                                    Kamu belum pernah mengirim pengaduan.
                                </p>

                                <a href="tambah_pengaduan.php"
                                   class="btn btn-success btn-sm">
                                    Buat Laporan Pertama
                                </a>

                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <div class="text-muted small mt-2">
                Status laporan akan diperbarui sesuai proses penanganan petugas.
            </div>

        </div>

    </div>

</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>

<script>
const cari = document.getElementById('cariLaporan');
const filter = document.getElementById('filterStatus');
const baris = document.querySelectorAll('.baris-laporan');
const tidakDitemukan = document.getElementById('tidakDitemukan');

function filterLaporan() {
    const kata = cari.value.toLowerCase();
    const status = filter.value;

    let jumlahTampil = 0;

    baris.forEach(function(row) {
        const nomor = row.querySelector('.nomor').textContent.toLowerCase();
        const judul = row.querySelector('.judul').textContent.toLowerCase();
        const statusRow = row.querySelector('.status-data').textContent.trim();

        const cocokKata = nomor.includes(kata) || judul.includes(kata);
        const cocokStatus = status === '' || statusRow === status;

        if (cocokKata && cocokStatus) {
            row.style.display = '';
            jumlahTampil++;
        } else {
            row.style.display = 'none';
        }
    });

    if (tidakDitemukan) {
        tidakDitemukan.classList.toggle('d-none', jumlahTampil !== 0);
    }
}

cari.addEventListener('input', filterLaporan);
filter.addEventListener('change', filterLaporan);
</script>

</body>
</html>
