<?php
$boleh = ['kaprodi'];
include '../config/koneksi.php';
include '../includes/cek.php';

$cari = $_GET['cari'] ?? '';
$id_kaprodi = (int)$_SESSION['id'];
$data = mysqli_query($koneksi, "SELECT t.*, p.judul
    FROM tanggapan t JOIN pengaduan p ON t.id_pengaduan=p.id_pengaduan
    WHERE t.id_pengguna=$id_kaprodi AND p.judul LIKE '%" . q($cari) . "%'
    ORDER BY t.id_tanggapan DESC");

include '../includes/header.php';
?>
<h3>Riwayat Tanggapan</h3>
<form method="get">
    <input type="text" name="cari" placeholder="Cari judul" value="<?= e($cari) ?>">
    <button type="submit">Cari</button>
</form>
<br>
<table>
    <tr>
        <th>No</th>
        <th>Waktu</th>
        <th>Pengaduan</th>
        <th>Status</th>
        <th>Tanggapan</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($r = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $r['waktu'] ?></td>
        <td><?= e($r['judul']) ?></td>
        <td><?= $r['status_baru'] ?></td>
        <td><?= nl2br(e($r['isi_tanggapan'])) ?></td>
        <td><a href="../umum/detail.php?id=<?= $r['id_pengaduan'] ?>">Detail</a></td>
    </tr>
    <?php } ?>
</table>
<?php include '../includes/footer.php'; ?>
