<?php
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
include '../config/koneksi.php';

$error = "";
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username == "" || $password == "") {
        $error = "Username dan password wajib diisi";
    } else {
        $q = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE username='" . q($username) . "'");
        $user = mysqli_fetch_assoc($q);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['id'] = $user['id_pengguna'];
            $_SESSION['nama'] = $user['nama_lengkap'];
            $_SESSION['role'] = $user['role'];
            header("Location: ../index.php");
            exit;
        } else {
            $error = "Username atau password salah";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="kotak login">
<h2>Pengaduan dan Aspirasi</h2>
<p class="error"><?= $error ?></p>
<form method="post">
    Username<br>
    <input type="text" name="username" value="<?= e($_POST['username'] ?? '') ?>"><br>
    Password<br>
    <input type="password" name="password"><br>
    <button type="submit" name="login" style="width:100%">Masuk</button>
</form>
</div>
</body>
</html>
