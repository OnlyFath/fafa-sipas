<?php
session_start();
if (!isset($_SESSION['role'])) {
    header("Location: auth/login.php");
} elseif ($_SESSION['role'] == 'admin') {
    header("Location: admin/pengaduan.php");
} elseif ($_SESSION['role'] == 'kaprodi') {
    header("Location: kaprodi/masuk.php");
} else {
    header("Location: pengguna/saya.php");
}
exit;
