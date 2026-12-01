
<?php
session_start();

if (isset($_SESSION['user_id'])) {
    switch ($_SESSION['role']) {
        case 'Admin':
            header("Location: admin/dashboard.php");
            exit;

        case 'Petugas':
            header("Location: petugas/dashboard.php");
            exit;

        case 'Pelapor':
            header("Location: pelapor/dashboard.php");
            exit;
    }
}

header("Location: login.php");
exit;
?>
