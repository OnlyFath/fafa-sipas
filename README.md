# SIPAS - Sistem Pengaduan dan Aspirasi

Aplikasi web untuk menyampaikan pengaduan dan aspirasi mahasiswa, dibuat dengan PHP Native dan MySQL (MySQLi). Project mandiri mata kuliah Pengembangan Aplikasi Web, Teknik Informatika, Universitas Trunojoyo Madura.

Oleh : Achmad Fathir Muzakky <br>
NIM : 250411100201 <br>
Kelas : IF-2B

## Fitur

Aplikasi punya tiga role dan tidak ada registrasi akun baru (akun dibuat oleh admin).

- **Pengguna**: membuat, melihat, mengubah, dan menghapus pengaduan. Ubah dan hapus hanya bisa saat status masih `diajukan`.
- **Admin**: melihat semua pengaduan, meneruskan ke kaprodi atau menolak dengan catatan, mengelola kategori dan pengguna, serta melihat laporan bulanan dengan rekap per kategori.
- **Kaprodi**: menerima pengaduan yang diteruskan, memberi feedback dan mengubah status, serta melihat riwayat tanggapan.

Semua halaman daftar punya pencarian dan filter (judul, status, kategori, tanggal).

## Alur Status

```
diajukan -> diteruskan / ditolak (admin) -> diproses -> selesai / ditolak (kaprodi)
```

Setiap perubahan status dicatat di tabel `tanggapan`.

## Keamanan

- Input teks yang masuk query diamankan dengan `mysqli_real_escape_string`
- Output diamankan dengan `htmlspecialchars` untuk mencegah XSS
- Penghapusan memakai POST dengan token CSRF
- Password disimpan dengan `password_hash`
- Cookie sesi HttpOnly dan SameSite Lax, ID sesi diperbarui setelah login

## Teknologi

PHP 8 (Native), MySQL / MariaDB, HTML dan CSS biasa, dijalankan di Laragon.

## Cara Menjalankan di Lokal

1. Clone atau download repo ini, lalu taruh foldernya di `C:\laragon\www\fafa-sipas`.
2. Nyalakan Apache dan MySQL di Laragon.
3. Buat database baru bernama `db_pengaduan`, lalu import file `db_pengaduan.sql`.
4. Cek kredensial database di `config/koneksi.php`. Bawaan Laragon: user `root`, password kosong.
5. Buka `http://localhost/fafa-sipas` di browser.

File `db_pengaduan.sql` memakai `DROP TABLE`, jadi jangan diimport ke database yang sudah berisi data penting.

## Akun Uji

| Username | Password | Role |
|---|---|---|
| mahasiswa | mahasiswa123 | mahasiswa |
| admin | admin123 | admin |
| kaprodi | kaprodi123 | kaprodi |

## Struktur Folder

```
fafa-sipas/
├── index.php
├── db_pengaduan.sql
├── config/koneksi.php
├── includes/        cek.php, header.php, footer.php, filter.php
├── auth/            login.php, logout.php
├── pengguna/        saya.php
├── sql/             db_pengaduan.sql
├── admin/           pengaduan.php, proses.php, kategori.php, pengguna.php, laporan.php
├── kaprodi/         masuk.php, tanggapi.php, riwayat.php
├── umum/            detail.php
└── assets/          style.css
```
