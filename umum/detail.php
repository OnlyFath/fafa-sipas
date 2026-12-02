<?php
include '../config/koneksi.php';
include '../includes/cek.php';

$id = (int)($_GET['id'] ?? 0);
$q = mysqli_query($koneksi, "SELECT p.*, k.nama_kategori, u.nama_lengkap
    FROM pengaduan p
    JOIN kategori_pengaduan k ON p.id_kategori=k.id_kategori
    JOIN pengguna u ON p.id_pengguna=u.id_pengguna
    WHERE p.id_pengaduan=$id");
$p = mysqli_fetch_assoc($q);
$role = $_SESSION['role'];
$diteruskan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM tanggapan WHERE id_pengaduan=$id AND status_baru='diteruskan'"));

if (!$p
    || ($role == 'pengguna' && $p['id_pengguna'] != $_SESSION['id'])
    || ($role == 'kaprodi' && $diteruskan['jumlah'] == 0)) {
    die("Data tidak ditemukan");
}

$tanggapan = mysqli_query($koneksi, "SELECT t.*, u.nama_lengkap, u.role
    FROM tanggapan t JOIN pengguna u ON t.id_pengguna=u.id_pengguna
    WHERE t.id_pengaduan=$id ORDER BY t.id_tanggapan");

include '../includes/header.php';
?>
<h3>Detail Pengaduan</h3>
<p>Judul: <?= e($p['judul']) ?></p>
<p>Pengadu: <?= e($p['nama_lengkap']) ?></p>
<p>Kategori: <?= e($p['nama_kategori']) ?></p>
<p>Tanggal: <?= $p['tanggal_pengaduan'] ?></p>
<p>Status: <?= $p['status'] ?></p>
<p>Tanggal selesai: <?= $p['tanggal_selesai'] ?? '-' ?></p>
<p>Isi:<br><?= nl2br(e($p['isi_pengaduan'])) ?></p>

<h3>Riwayat Tanggapan</h3>
<?php if (mysqli_num_rows($tanggapan) == 0) { ?>
    <p>Belum ada tanggapan.</p>
<?php } ?>
<?php while ($t = mysqli_fetch_assoc($tanggapan)) { ?>
    <p>
        <b><?= e($t['nama_lengkap']) ?> (<?= e($t['role']) ?>)</b> - <?= $t['waktu'] ?> - status: <?= $t['status_baru'] ?><br>
        <?= nl2br(e($t['isi_tanggapan'])) ?>
    </p>
<?php } ?>
<a href="javascript:history.back()">Kembali</a>
<?php include '../includes/footer.php'; ?>
