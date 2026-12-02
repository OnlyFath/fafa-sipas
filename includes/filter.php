<?php
$cari = $_GET['cari'] ?? '';
$status = $_GET['status'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$tanggal = $_GET['tanggal'] ?? '';

if (!isset($opsi_status)) {
    $opsi_status = ['diajukan', 'diteruskan', 'diproses', 'selesai', 'ditolak'];
}

if ($cari != "") {
    $where .= " AND p.judul LIKE '%" . q($cari) . "%'";
}
if ($status != "") {
    $where .= " AND p.status='" . q($status) . "'";
}
if ($kategori != "") {
    $where .= " AND p.id_kategori=" . (int)$kategori;
}
if ($tanggal != "") {
    $where .= " AND p.tanggal_pengaduan='" . q($tanggal) . "'";
}

$daftar_kategori = mysqli_query($koneksi, "SELECT * FROM kategori_pengaduan ORDER BY nama_kategori");
?>
<form method="get">
    <input type="text" name="cari" placeholder="Cari judul" value="<?= e($cari) ?>">
    <select name="status">
        <option value="">Semua status</option>
        <?php foreach ($opsi_status as $s) { ?>
            <option value="<?= $s ?>" <?= $status == $s ? 'selected' : '' ?>><?= $s ?></option>
        <?php } ?>
    </select>
    <select name="kategori">
        <option value="">Semua kategori</option>
        <?php while ($k = mysqli_fetch_assoc($daftar_kategori)) { ?>
            <option value="<?= $k['id_kategori'] ?>" <?= $kategori == $k['id_kategori'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
        <?php } ?>
    </select>
    <input type="date" name="tanggal" value="<?= e($tanggal) ?>">
    <button type="submit">Filter</button>
    <a class="tombol" href="?">Reset</a>
</form>
