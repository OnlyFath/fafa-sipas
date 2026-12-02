<?php
$boleh = ['admin'];
include '../config/koneksi.php';
include '../includes/cek.php';

if (isset($_POST['hapus'])) {
    $id = (int)($_POST['id'] ?? 0);
    $r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM pengaduan WHERE id_kategori=$id"));
    if ($r['jumlah'] > 0) {
        die("Kategori tidak bisa dihapus karena sudah dipakai pengaduan. <a href='kategori.php'>Kembali</a>");
    }
    mysqli_query($koneksi, "DELETE FROM kategori_pengaduan WHERE id_kategori=$id");
    header("Location: kategori.php");
    exit;
}

if (isset($_GET['form']) || isset($_POST['simpan'])) {
    $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
    $nama = "";
    $keterangan = "";
    $error = [];

    if ($id > 0) {
        $lama = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM kategori_pengaduan WHERE id_kategori=$id"));
        if (!$lama) {
            die("Kategori tidak ditemukan. <a href='kategori.php'>Kembali</a>");
        }
        $nama = $lama['nama_kategori'];
        $keterangan = $lama['keterangan'];
    }

    if (isset($_POST['simpan'])) {
        $nama = trim($_POST['nama']);
        $keterangan = trim($_POST['keterangan']);

        if ($nama == "") {
            $error['nama'] = "Nama kategori wajib diisi";
        } elseif (strlen($nama) < 3 || strlen($nama) > 50) {
            $error['nama'] = "Nama kategori harus 3 sampai 50 karakter";
        } else {
            $cek = mysqli_query($koneksi, "SELECT id_kategori FROM kategori_pengaduan WHERE nama_kategori='" . q($nama) . "' AND id_kategori<>$id");
            if (mysqli_num_rows($cek) > 0) {
                $error['nama'] = "Nama kategori sudah ada";
            }
        }

        if (count($error) == 0) {
            $n = q($nama);
            $k = q($keterangan);
            if ($id > 0) {
                mysqli_query($koneksi, "UPDATE kategori_pengaduan SET nama_kategori='$n', keterangan='$k' WHERE id_kategori=$id");
            } else {
                mysqli_query($koneksi, "INSERT INTO kategori_pengaduan (nama_kategori, keterangan) VALUES ('$n', '$k')");
            }
            header("Location: kategori.php");
            exit;
        }
    }

    include '../includes/header.php';
?>
<h3><?= $id > 0 ? "Ubah Kategori" : "Tambah Kategori" ?></h3>
<form method="post">
    <input type="hidden" name="id" value="<?= $id ?>">
    <?= csrf_input() ?>
    Nama Kategori<br>
    <input type="text" name="nama" value="<?= e($nama) ?>">
    <span class="error"><?= $error['nama'] ?? '' ?></span><br>
    Keterangan<br>
    <textarea name="keterangan" rows="3" cols="40"><?= e($keterangan) ?></textarea><br>
    <button type="submit" name="simpan">Simpan</button>
    <a href="kategori.php">Batal</a>
</form>
<?php
    include '../includes/footer.php';
    exit;
}

$cari = $_GET['cari'] ?? '';
$data = mysqli_query($koneksi, "SELECT * FROM kategori_pengaduan WHERE nama_kategori LIKE '%" . q($cari) . "%' ORDER BY nama_kategori");

include '../includes/header.php';
?>
<h3>Kategori Pengaduan</h3>
<form method="get">
    <input type="text" name="cari" placeholder="Cari kategori" value="<?= e($cari) ?>">
    <button type="submit">Cari</button>
    <a class="tombol" href="?form">Tambah Kategori</a>
</form>
<br>
<table>
    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <th>Keterangan</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($r = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= e($r['nama_kategori']) ?></td>
        <td><?= e($r['keterangan']) ?></td>
        <td>
            <a href="?form&id=<?= $r['id_kategori'] ?>">Ubah</a> |
            <form method="post" class="inline">
                <?= csrf_input() ?>
                <input type="hidden" name="hapus" value="1">
                <input type="hidden" name="id" value="<?= $r['id_kategori'] ?>">
                <a href="#" onclick="if (confirm('Hapus kategori ini?')) this.closest('form').submit(); return false;">Hapus</a>
            </form>
        </td>
    </tr>
    <?php } ?>
</table>
<?php include '../includes/footer.php'; ?>
