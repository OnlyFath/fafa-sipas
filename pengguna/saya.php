<?php
$boleh = ['pengguna'];
include '../config/koneksi.php';
include '../includes/cek.php';

if (isset($_POST['hapus'])) {
    $id = (int)($_POST['id'] ?? 0);
    $id_pengguna = (int)$_SESSION['id'];
    mysqli_query($koneksi, "DELETE FROM pengaduan WHERE id_pengaduan=$id AND id_pengguna=$id_pengguna AND status='diajukan'");
    header("Location: saya.php");
    exit;
}

if (isset($_GET['form']) || isset($_POST['simpan'])) {
    $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
    $id_pengguna = (int)$_SESSION['id'];
    $id_kategori = "";
    $judul = "";
    $isi = "";
    $error = [];

    if ($id > 0) {
        $q = mysqli_query($koneksi, "SELECT * FROM pengaduan WHERE id_pengaduan=$id AND id_pengguna=$id_pengguna AND status='diajukan'");
        $lama = mysqli_fetch_assoc($q);
        if (!$lama) {
            die("Pengaduan tidak ditemukan atau tidak bisa diubah. <a href='saya.php'>Kembali</a>");
        }
        $id_kategori = $lama['id_kategori'];
        $judul = $lama['judul'];
        $isi = $lama['isi_pengaduan'];
    }

    if (isset($_POST['simpan'])) {
        $id_kategori = (int)$_POST['id_kategori'];
        $judul = trim($_POST['judul']);
        $isi = trim($_POST['isi']);

        $cek = mysqli_query($koneksi, "SELECT id_kategori FROM kategori_pengaduan WHERE id_kategori=$id_kategori");
        if (mysqli_num_rows($cek) == 0) {
            $error['kategori'] = "Pilih kategori";
        }
        if ($judul == "") {
            $error['judul'] = "Judul wajib diisi";
        } elseif (strlen($judul) < 5 || strlen($judul) > 150) {
            $error['judul'] = "Judul harus 5 sampai 150 karakter";
        }
        if ($isi == "") {
            $error['isi'] = "Isi pengaduan wajib diisi";
        } elseif (strlen($isi) < 10) {
            $error['isi'] = "Isi pengaduan minimal 10 karakter";
        }

        if (count($error) == 0) {
            $j = q($judul);
            $i = q($isi);
            if ($id > 0) {
                mysqli_query($koneksi, "UPDATE pengaduan SET id_kategori=$id_kategori, judul='$j', isi_pengaduan='$i' WHERE id_pengaduan=$id");
            } else {
                mysqli_query($koneksi, "INSERT INTO pengaduan (id_pengguna, id_kategori, judul, isi_pengaduan, tanggal_pengaduan, status)
                    VALUES ($id_pengguna, $id_kategori, '$j', '$i', CURDATE(), 'diajukan')");
            }
            header("Location: saya.php");
            exit;
        }
    }

    $daftar_kategori = mysqli_query($koneksi, "SELECT * FROM kategori_pengaduan ORDER BY nama_kategori");
    include '../includes/header.php';
?>
<h3><?= $id > 0 ? "Ubah Pengaduan" : "Buat Pengaduan" ?></h3>
<form method="post">
    <input type="hidden" name="id" value="<?= $id ?>">
    <?= csrf_input() ?>
    Kategori<br>
    <select name="id_kategori">
        <option value="">-- Pilih kategori --</option>
        <?php while ($k = mysqli_fetch_assoc($daftar_kategori)) { ?>
            <option value="<?= $k['id_kategori'] ?>" <?= $id_kategori == $k['id_kategori'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
        <?php } ?>
    </select>
    <span class="error"><?= $error['kategori'] ?? '' ?></span><br>
    Judul<br>
    <input type="text" name="judul" size="50" value="<?= e($judul) ?>">
    <span class="error"><?= $error['judul'] ?? '' ?></span><br>
    Isi Pengaduan<br>
    <textarea name="isi" rows="6" cols="50"><?= e($isi) ?></textarea>
    <span class="error"><?= $error['isi'] ?? '' ?></span><br>
    <button type="submit" name="simpan">Simpan</button>
    <a class="tombol" href="saya.php">Batal</a>
</form>
<?php
    include '../includes/footer.php';
    exit;
}

$where = " AND p.id_pengguna=" . (int)$_SESSION['id'];

include '../includes/header.php';
echo "<h3>Pengaduan Saya</h3>";
include '../includes/filter.php';

$data = mysqli_query($koneksi, "SELECT p.*, k.nama_kategori
    FROM pengaduan p
    JOIN kategori_pengaduan k ON p.id_kategori=k.id_kategori
    WHERE 1=1 $where ORDER BY p.id_pengaduan DESC");
?>
<br>
<table>
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Kategori</th>
        <th>Tanggal</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($r = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= e($r['judul']) ?></td>
        <td><?= e($r['nama_kategori']) ?></td>
        <td><?= $r['tanggal_pengaduan'] ?></td>
        <td><?= $r['status'] ?></td>
        <td>
            <a href="../umum/detail.php?id=<?= $r['id_pengaduan'] ?>">Detail</a>
            <?php if ($r['status'] == 'diajukan') { ?>
                | <a href="?form&id=<?= $r['id_pengaduan'] ?>">Ubah</a>
                | <form method="post" class="inline">
                <?= csrf_input() ?>
                <input type="hidden" name="hapus" value="1">
                <input type="hidden" name="id" value="<?= $r['id_pengaduan'] ?>">
                <a href="#" onclick="if (confirm('Hapus pengaduan ini?')) this.closest('form').submit(); return false;">Hapus</a>
            </form>
            <?php } ?>
        </td>
    </tr>
    <?php } ?>
</table>
<?php include '../includes/footer.php'; ?>
