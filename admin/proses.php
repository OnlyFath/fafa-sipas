<?php
$boleh = ['admin'];
include '../config/koneksi.php';
include '../includes/cek.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$q = mysqli_query($koneksi, "SELECT p.*, k.nama_kategori, u.nama_lengkap
    FROM pengaduan p
    JOIN kategori_pengaduan k ON p.id_kategori=k.id_kategori
    JOIN pengguna u ON p.id_pengguna=u.id_pengguna
    WHERE p.id_pengaduan=$id");
$p = mysqli_fetch_assoc($q);

if (!$p || $p['status'] != 'diajukan') {
    die("Pengaduan tidak bisa diproses. <a href='pengaduan.php'>Kembali</a>");
}

$catatan = "";
$error = "";
if (isset($_POST['teruskan']) || isset($_POST['tolak'])) {
    $catatan = trim($_POST['catatan']);

    if ($catatan == "") {
        $error = "Catatan wajib diisi";
    } elseif (strlen($catatan) < 5) {
        $error = "Catatan minimal 5 karakter";
    } else {
        $c = q($catatan);
        $id_admin = (int)$_SESSION['id'];

        if (isset($_POST['teruskan'])) {
            $status = "diteruskan";
            mysqli_query($koneksi, "UPDATE pengaduan SET status='diteruskan' WHERE id_pengaduan=$id");
        } else {
            $status = "ditolak";
            mysqli_query($koneksi, "UPDATE pengaduan SET status='ditolak', tanggal_selesai=CURDATE() WHERE id_pengaduan=$id");
        }
        mysqli_query($koneksi, "INSERT INTO tanggapan (id_pengaduan, id_pengguna, isi_tanggapan, status_baru)
            VALUES ($id, $id_admin, '$c', '$status')");

        header("Location: pengaduan.php");
        exit;
    }
}

include '../includes/header.php';
?>
<h3>Teruskan atau Tolak Pengaduan</h3>
<p>Pengadu: <?= e($p['nama_lengkap']) ?></p>
<p>Kategori: <?= e($p['nama_kategori']) ?></p>
<p>Judul: <?= e($p['judul']) ?></p>
<p>Isi:<br><?= nl2br(e($p['isi_pengaduan'])) ?></p>
<form method="post">
    <input type="hidden" name="id" value="<?= $id ?>">
    <?= csrf_input() ?>
    Catatan<br>
    <textarea name="catatan" rows="4" cols="50"><?= e($catatan) ?></textarea>
    <span class="error"><?= $error ?></span><br>
    <button type="submit" name="teruskan">Teruskan ke Kaprodi</button>
    <button type="submit" name="tolak">Tolak</button>
    <a href="pengaduan.php">Batal</a>
</form>
<?php include '../includes/footer.php'; ?>
