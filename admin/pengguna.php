<?php
$boleh = ['admin'];
include '../config/koneksi.php';
include '../includes/cek.php';

if (isset($_POST['hapus'])) {
    $id = (int)($_POST['id'] ?? 0);

    if ($id == $_SESSION['id']) {
        die("Anda tidak bisa menghapus akun sendiri. <a href='pengguna.php'>Kembali</a>");
    }

    $a = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM pengaduan WHERE id_pengguna=$id"));
    $b = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM tanggapan WHERE id_pengguna=$id"));

    if ($a['jumlah'] > 0 || $b['jumlah'] > 0) {
        die("Pengguna tidak bisa dihapus karena sudah punya data pengaduan atau tanggapan. <a href='pengguna.php'>Kembali</a>");
    }

    mysqli_query($koneksi, "DELETE FROM pengguna WHERE id_pengguna=$id");
    header("Location: pengguna.php");
    exit;
}

if (isset($_GET['form']) || isset($_POST['simpan'])) {
    $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
    $username = "";
    $nama = "";
    $role = "pengguna";
    $no_identitas = "";
    $no_hp = "";
    $error = [];

    if ($id > 0) {
        $q = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE id_pengguna=$id");
        $lama = mysqli_fetch_assoc($q);
        if (!$lama) {
            die("Pengguna tidak ditemukan. <a href='pengguna.php'>Kembali</a>");
        }
        $username = $lama['username'];
        $nama = $lama['nama_lengkap'];
        $role = $lama['role'];
        $no_identitas = $lama['no_identitas'];
        $no_hp = $lama['no_hp'];
    }

    if (isset($_POST['simpan'])) {
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $nama = trim($_POST['nama']);
        $role = $_POST['role'] ?? '';
        if ($id > 0 && $id == $_SESSION['id']) {
            $role = $lama['role'];
        }
        $no_identitas = trim($_POST['no_identitas']);
        $no_hp = trim($_POST['no_hp']);

        if ($username == "") {
            $error['username'] = "Username wajib diisi";
        } elseif (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
            $error['username'] = "Username 3-50 karakter (huruf, angka, underscore)";
        } else {
            $cek = mysqli_query($koneksi, "SELECT id_pengguna FROM pengguna WHERE username='" . q($username) . "' AND id_pengguna<>$id");
            if (mysqli_num_rows($cek) > 0) {
                $error['username'] = "Username sudah dipakai";
            }
        }
        if ($id == 0 && strlen($password) < 6) {
            $error['password'] = "Password wajib diisi, minimal 6 karakter";
        } elseif ($id > 0 && $password != "" && strlen($password) < 6) {
            $error['password'] = "Password baru minimal 6 karakter";
        }
        if ($nama == "") {
            $error['nama'] = "Nama lengkap wajib diisi";
        } elseif (strlen($nama) > 100) {
            $error['nama'] = "Nama maksimal 100 karakter";
        }
        if (!in_array($role, ['pengguna', 'admin', 'kaprodi'])) {
            $error['role'] = "Role tidak valid";
        }
        if (strlen($no_identitas) > 20) {
            $error['no_identitas'] = "NIM/NIP maksimal 20 karakter";
        }
        if ($no_hp != "" && !preg_match('/^[0-9]{8,15}$/', $no_hp)) {
            $error['no_hp'] = "No HP harus angka 8-15 digit";
        }

        if (count($error) == 0) {
            $u = q($username);
            $n = q($nama);
            $i = q($no_identitas);
            $hp = q($no_hp);

            if ($id > 0) {
                mysqli_query($koneksi, "UPDATE pengguna SET username='$u', nama_lengkap='$n', role='$role', no_identitas='$i', no_hp='$hp' WHERE id_pengguna=$id");
                if ($password != "") {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    mysqli_query($koneksi, "UPDATE pengguna SET password='$hash' WHERE id_pengguna=$id");
                }
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                mysqli_query($koneksi, "INSERT INTO pengguna (username, password, nama_lengkap, role, no_identitas, no_hp)
                    VALUES ('$u', '$hash', '$n', '$role', '$i', '$hp')");
            }
            header("Location: pengguna.php");
            exit;
        }
    }

    include '../includes/header.php';
?>
<h3><?= $id > 0 ? "Ubah Pengguna" : "Tambah Pengguna" ?></h3>
<form method="post">
    <input type="hidden" name="id" value="<?= $id ?>">
    <?= csrf_input() ?>
    Username<br>
    <input type="text" name="username" value="<?= e($username) ?>">
    <span class="error"><?= $error['username'] ?? '' ?></span><br>
    Password <?= $id > 0 ? "(kosongkan jika tidak diganti)" : "" ?><br>
    <input type="password" name="password">
    <span class="error"><?= $error['password'] ?? '' ?></span><br>
    Nama Lengkap<br>
    <input type="text" name="nama" value="<?= e($nama) ?>">
    <span class="error"><?= $error['nama'] ?? '' ?></span><br>
    Role<br>
    <select name="role" <?= ($id > 0 && $id == $_SESSION['id']) ? 'disabled' : '' ?>>
        <?php foreach (['pengguna', 'admin', 'kaprodi'] as $r) { ?>
            <option value="<?= $r ?>" <?= $role == $r ? 'selected' : '' ?>><?= $r ?></option>
        <?php } ?>
    </select>
    <span class="error"><?= $error['role'] ?? '' ?></span><br>
    NIM / NIP<br>
    <input type="text" name="no_identitas" value="<?= e($no_identitas) ?>">
    <span class="error"><?= $error['no_identitas'] ?? '' ?></span><br>
    No HP<br>
    <input type="text" name="no_hp" value="<?= e($no_hp) ?>">
    <span class="error"><?= $error['no_hp'] ?? '' ?></span><br>
    <button type="submit" name="simpan">Simpan</button>
    <a href="pengguna.php">Batal</a>
</form>
<?php
    include '../includes/footer.php';
    exit;
}

$cari = $_GET['cari'] ?? '';
$role = $_GET['role'] ?? '';

$sql = "SELECT * FROM pengguna WHERE (nama_lengkap LIKE '%" . q($cari) . "%' OR username LIKE '%" . q($cari) . "%')";
if ($role != "") {
    $sql .= " AND role='" . q($role) . "'";
}
$data = mysqli_query($koneksi, $sql . " ORDER BY role, nama_lengkap");

include '../includes/header.php';
?>
<h3>Data Pengguna</h3>
<form method="get">
    <input type="text" name="cari" placeholder="Cari nama / username" value="<?= e($cari) ?>">
    <select name="role">
        <option value="">Semua role</option>
        <?php foreach (['pengguna', 'admin', 'kaprodi'] as $r) { ?>
            <option value="<?= $r ?>" <?= $role == $r ? 'selected' : '' ?>><?= $r ?></option>
        <?php } ?>
    </select>
    <button type="submit">Cari</button>
    <a class="tombol" href="?form">Tambah Pengguna</a>
</form>
<br>
<table>
    <tr>
        <th>No</th>
        <th>Username</th>
        <th>Nama Lengkap</th>
        <th>Role</th>
        <th>NIM/NIP</th>
        <th>No HP</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($r = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= e($r['username']) ?></td>
        <td><?= e($r['nama_lengkap']) ?></td>
        <td><?= e($r['role']) ?></td>
        <td><?= e($r['no_identitas']) ?></td>
        <td><?= e($r['no_hp']) ?></td>
        <td>
            <a href="?form&id=<?= $r['id_pengguna'] ?>">Ubah</a> |
            <form method="post" class="inline">
                <?= csrf_input() ?>
                <input type="hidden" name="hapus" value="1">
                <input type="hidden" name="id" value="<?= $r['id_pengguna'] ?>">
                <a href="#" onclick="if (confirm('Hapus pengguna ini?')) this.closest('form').submit(); return false;">Hapus</a>
            </form>
        </td>
    </tr>
    <?php } ?>
</table>
<?php include '../includes/footer.php'; ?>
