<?php
session_start();

if (!isset($_SESSION['role'])) {
    header("Location: ../auth/login.php");
    exit;
}
if (isset($boleh) && !in_array($_SESSION['role'], $boleh)) {
    die("Akses ditolak");
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function csrf_input()
{
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
        die("Permintaan tidak valid. Silakan kembali dan coba lagi.");
    }
}
?>
