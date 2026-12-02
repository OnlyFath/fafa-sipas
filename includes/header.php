<!DOCTYPE html>
<html>
<head>
    <title>Sistem Pengaduan</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="kotak">
<div class="menu">
<?php if ($_SESSION['role'] == 'pengguna') { ?>
    <a href="../pengguna/saya.php?form">Buat Pengaduan</a>
    <a href="../pengguna/saya.php">Pengaduan Saya</a>
<?php } elseif ($_SESSION['role'] == 'admin') { ?>
    <a href="../admin/pengaduan.php">Pengaduan</a>
    <a href="../admin/kategori.php">Kategori</a>
    <a href="../admin/pengguna.php">Pengguna</a>
    <a href="../admin/laporan.php">Laporan</a>
<?php } else { ?>
    <a href="../kaprodi/masuk.php">Pengaduan Masuk</a>
    <a href="../kaprodi/riwayat.php">Riwayat Tanggapan</a>
<?php } ?>
    <a href="../auth/logout.php">Logout (<?= e($_SESSION['nama']) ?>)</a>
</div>
<div class="isi">
