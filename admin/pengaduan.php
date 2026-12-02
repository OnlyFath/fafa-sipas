<?php
$boleh = ['admin'];
include '../config/koneksi.php';
include '../includes/cek.php';

$where = "";

include '../includes/header.php';
echo "<h3>Kelola Pengaduan</h3>";
include '../includes/filter.php';

$data = mysqli_query($koneksi, "SELECT p.*, k.nama_kategori, u.nama_lengkap
    FROM pengaduan p
    JOIN kategori_pengaduan k ON p.id_kategori=k.id_kategori
    JOIN pengguna u ON p.id_pengguna=u.id_pengguna
    WHERE 1=1 $where ORDER BY p.id_pengaduan DESC");
?>
<br>
<table>
    <tr>
        <th>No</th>
        <th>Pengadu</th>
        <th>Judul</th>
        <th>Kategori</th>
        <th>Tanggal</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($r = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= e($r['nama_lengkap']) ?></td>
        <td><?= e($r['judul']) ?></td>
        <td><?= e($r['nama_kategori']) ?></td>
        <td><?= $r['tanggal_pengaduan'] ?></td>
        <td><?= $r['status'] ?></td>
        <td>
            <a href="../umum/detail.php?id=<?= $r['id_pengaduan'] ?>">Detail</a>
            <?php if ($r['status'] == 'diajukan') { ?>
                | <a href="proses.php?id=<?= $r['id_pengaduan'] ?>">Proses</a>
            <?php } ?>
        </td>
    </tr>
    <?php } ?>
</table>
<?php include '../includes/footer.php'; ?>
