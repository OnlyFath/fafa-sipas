<?php
$boleh = ['kaprodi'];
include '../config/koneksi.php';
include '../includes/cek.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$q = mysqli_query($koneksi, "SELECT p.*, k.nama_kategori, u.nama_lengkap
    FROM pengaduan p
    JOIN kategori_pengaduan k ON p.id_kategori=k.id_kategori
    JOIN pengguna u ON p.id_pengguna=u.id_pengguna
    WHERE p.id_pengaduan=$id");
$p = mysqli_fetch_assoc($q);

if (!$p || ($p['status'] != 'diteruskan' && $p['status'] != 'diproses')) {
    die("Pengaduan tidak bisa ditanggapi. <a href='masuk.php'>Kembali</a>");
}

$status = "";
$feedback = "";
$error = [];
if (isset($_POST['simpan'])) {
    $status = $_POST['status'];
    $feedback = trim($_POST['feedback']);

    if (!in_array($status, ['diproses', 'selesai', 'ditolak'])) {
        $error['status'] = "Pilih status";
    }
    if ($feedback == "") {
        $error['feedback'] = "Feedback wajib diisi";
    } elseif (strlen($feedback) < 5) {
        $error['feedback'] = "Feedback minimal 5 karakter";
    }

    if (count($error) == 0) {
        $f = q($feedback);
        $id_kaprodi = (int)$_SESSION['id'];

        if ($status == 'diproses') {
            mysqli_query($koneksi, "UPDATE pengaduan SET status='diproses' WHERE id_pengaduan=$id");
        } else {
            mysqli_query($koneksi, "UPDATE pengaduan SET status='$status', tanggal_selesai=CURDATE() WHERE id_pengaduan=$id");
        }
        mysqli_query($koneksi, "INSERT INTO tanggapan (id_pengaduan, id_pengguna, isi_tanggapan, status_baru)
            VALUES ($id, $id_kaprodi, '$f', '$status')");

        header("Location: masuk.php");
        exit;
    }
}

include '../includes/header.php';
?>
<h3>Beri Feedback</h3>
<p>Pengadu: <?= e($p['nama_lengkap']) ?></p>
<p>Kategori: <?= e($p['nama_kategori']) ?></p>
<p>Judul: <?= e($p['judul']) ?></p>
<p>Status saat ini: <?= $p['status'] ?></p>
<p>Isi:<br><?= nl2br(e($p['isi_pengaduan'])) ?></p>
<form method="post">
    <input type="hidden" name="id" value="<?= $id ?>">
    <?= csrf_input() ?>
    Status baru<br>
    <select name="status">
        <option value="">-- Pilih status --</option>
        <?php foreach (['diproses', 'selesai', 'ditolak'] as $s) { ?>
            <option value="<?= $s ?>" <?= $status == $s ? 'selected' : '' ?>><?= $s ?></option>
        <?php } ?>
    </select>
    <span class="error"><?= $error['status'] ?? '' ?></span><br>
    Feedback<br>
    <textarea name="feedback" rows="4" cols="50"><?= e($feedback) ?></textarea>
    <span class="error"><?= $error['feedback'] ?? '' ?></span><br>
    <button type="submit" name="simpan">Simpan</button>
    <a href="masuk.php">Batal</a>
</form>
<?php include '../includes/footer.php'; ?>
