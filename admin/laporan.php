<?php
$boleh = ['admin'];
include '../config/koneksi.php';
include '../includes/cek.php';

$bulan = (int)($_GET['bulan'] ?? date('n'));
$tahun = (int)($_GET['tahun'] ?? date('Y'));
if ($bulan < 1 || $bulan > 12) {
    $bulan = (int)date('n');
}
if ($tahun < 2000 || $tahun > 2100) {
    $tahun = (int)date('Y');
}
$nama_bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

$q = mysqli_query($koneksi, "SELECT COUNT(*) AS total,
    IFNULL(SUM(status='selesai'), 0) AS selesai,
    IFNULL(SUM(status='diproses'), 0) AS diproses,
    AVG(CASE WHEN status='selesai' THEN DATEDIFF(tanggal_selesai, tanggal_pengaduan) END) AS rata
    FROM pengaduan
    WHERE MONTH(tanggal_pengaduan)=$bulan AND YEAR(tanggal_pengaduan)=$tahun");
$ringkas = mysqli_fetch_assoc($q);

$rekap = mysqli_query($koneksi, "SELECT k.nama_kategori,
    COUNT(p.id_pengaduan) AS total,
    IFNULL(SUM(p.status='diajukan'), 0) AS diajukan,
    IFNULL(SUM(p.status='diteruskan'), 0) AS diteruskan,
    IFNULL(SUM(p.status='diproses'), 0) AS diproses,
    IFNULL(SUM(p.status='selesai'), 0) AS selesai,
    IFNULL(SUM(p.status='ditolak'), 0) AS ditolak
    FROM kategori_pengaduan k
    LEFT JOIN pengaduan p ON p.id_kategori=k.id_kategori
        AND MONTH(p.tanggal_pengaduan)=$bulan AND YEAR(p.tanggal_pengaduan)=$tahun
    GROUP BY k.id_kategori, k.nama_kategori
    ORDER BY k.nama_kategori");

include '../includes/header.php';
?>
<h3>Laporan</h3>
<form method="get">
    <select name="bulan">
        <?php foreach ($nama_bulan as $no => $nama) { ?>
            <option value="<?= $no ?>" <?= $bulan == $no ? 'selected' : '' ?>><?= $nama ?></option>
        <?php } ?>
    </select>
    <input type="number" name="tahun" value="<?= $tahun ?>">
    <button type="submit">Tampilkan</button>
</form>

<h4>Ringkasan <?= $nama_bulan[$bulan] ?? '' ?> <?= $tahun ?></h4>
<p>Total pengaduan: <?= $ringkas['total'] ?></p>
<p>Pengaduan selesai: <?= $ringkas['selesai'] ?></p>
<p>Pengaduan diproses: <?= $ringkas['diproses'] ?></p>
<p>Rata-rata lama penyelesaian: <?= $ringkas['rata'] !== null ? round($ringkas['rata'], 1) . " hari" : "-" ?></p>

<h4>Rekap per Kategori</h4>
<table>
    <tr>
        <th>Kategori</th>
        <th>Total</th>
        <th>Diajukan</th>
        <th>Diteruskan</th>
        <th>Diproses</th>
        <th>Selesai</th>
        <th>Ditolak</th>
    </tr>
    <?php while ($r = mysqli_fetch_assoc($rekap)) { ?>
    <tr>
        <td><?= e($r['nama_kategori']) ?></td>
        <td><?= $r['total'] ?></td>
        <td><?= $r['diajukan'] ?></td>
        <td><?= $r['diteruskan'] ?></td>
        <td><?= $r['diproses'] ?></td>
        <td><?= $r['selesai'] ?></td>
        <td><?= $r['ditolak'] ?></td>
    </tr>
    <?php } ?>
</table>
<?php include '../includes/footer.php'; ?>
