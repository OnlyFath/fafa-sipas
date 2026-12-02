<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "db_pengaduan";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Koneksi database gagal");
}
mysqli_set_charset($koneksi, "utf8mb4");

function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, "UTF-8");
}

function q($teks)
{
    global $koneksi;
    return mysqli_real_escape_string($koneksi, (string) $teks);
}
?>
