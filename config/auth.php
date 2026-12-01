
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function cekLogin()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: /pengaduan_sekolah/login.php");
        exit;
    }
}

function cekRole($role)
{
    cekLogin();

    if ($_SESSION['role'] !== $role) {
        header("Location: /pengaduan_sekolah/index.php");
        exit;
    }
}
?>
