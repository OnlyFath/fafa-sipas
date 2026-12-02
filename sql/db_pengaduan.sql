CREATE DATABASE db_pengaduan;
USE db_pengaduan;

CREATE TABLE pengguna (
  id_pengguna INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama_lengkap VARCHAR(100) NOT NULL,
  role ENUM('pengguna','admin','kaprodi') NOT NULL,
  no_identitas VARCHAR(20),
  no_hp VARCHAR(15)
) ENGINE=InnoDB;

CREATE TABLE kategori_pengaduan (
  id_kategori INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(50) NOT NULL UNIQUE,
  keterangan TEXT
) ENGINE=InnoDB;

CREATE TABLE pengaduan (
  id_pengaduan INT AUTO_INCREMENT PRIMARY KEY,
  id_pengguna INT NOT NULL,
  id_kategori INT NOT NULL,
  judul VARCHAR(150) NOT NULL,
  isi_pengaduan TEXT NOT NULL,
  tanggal_pengaduan DATE NOT NULL,
  status ENUM('diajukan','diteruskan','diproses','selesai','ditolak') NOT NULL DEFAULT 'diajukan',
  tanggal_selesai DATE NULL,
  FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna),
  FOREIGN KEY (id_kategori) REFERENCES kategori_pengaduan(id_kategori)
) ENGINE=InnoDB;

CREATE TABLE tanggapan (
  id_tanggapan INT AUTO_INCREMENT PRIMARY KEY,
  id_pengaduan INT NOT NULL,
  id_pengguna INT NOT NULL,
  isi_tanggapan TEXT NOT NULL,
  status_baru ENUM('diteruskan','diproses','selesai','ditolak') NOT NULL,
  waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_pengaduan) REFERENCES pengaduan(id_pengaduan),
  FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna)
) ENGINE=InnoDB;

INSERT INTO pengguna (username, password, nama_lengkap, role, no_identitas, no_hp) VALUES
('admin',      '$2y$12$rchCE/oNWAYEZax5BEJUWOCV7c2zhFC..kjpO/atb.ZG8fl0p1pL.',   'Admin',                'admin',    '198001012005011001', '081200000001'),
('kaprodi',    '$2y$12$8gcPlfIIMhhEmeuTav3UwutvDvRr22H629aixjT2O8i6ykidSzILO', 'Kaprodi', 'kaprodi',  '197505052003121002', '081200000002'),
('mahasiswa',  '$2y$12$8jACSPIC6FWRYz9we.ScWeLRUaGt/XN36h3tJgby2D7BLvPnyGuwa',     'Mahasiswa',      'pengguna', '250411100201',       '081200000003');

INSERT INTO kategori_pengaduan (nama_kategori, keterangan) VALUES
('Akademik',  'Pengaduan terkait perkuliahan, jadwal, nilai, dan dosen'),
('Fasilitas', 'Pengaduan terkait sarana dan prasarana kampus'),
('Layanan',   'Pengaduan terkait pelayanan administrasi prodi');

INSERT INTO pengaduan (id_pengguna, id_kategori, judul, isi_pengaduan, tanggal_pengaduan, status, tanggal_selesai) VALUES
(3, 2, 'AC laboratorium tidak dingin', 'AC di laboratorium komputer 2 tidak berfungsi sehingga ruangan sangat panas saat praktikum.', CURDATE() - INTERVAL 10 DAY, 'selesai', CURDATE() - INTERVAL 3 DAY),
(3, 1, 'Jadwal kuliah bentrok', 'Jadwal mata kuliah PAW dan Basis Data bentrok pada hari Rabu.', CURDATE() - INTERVAL 5 DAY, 'diproses', NULL),
(3, 3, 'Surat keterangan aktif lama', 'Pengurusan surat keterangan aktif kuliah memakan waktu lebih dari satu minggu.', CURDATE() - INTERVAL 1 DAY, 'diajukan', NULL);

INSERT INTO tanggapan (id_pengaduan, id_pengguna, isi_tanggapan, status_baru) VALUES
(1, 1, 'Pengaduan valid, diteruskan ke kaprodi.', 'diteruskan'),
(1, 2, 'AC sudah diperbaiki oleh bagian sarana prasarana.', 'selesai'),
(2, 1, 'Pengaduan valid, diteruskan ke kaprodi.', 'diteruskan'),
(2, 2, 'Jadwal sedang disusun ulang bersama bagian akademik.', 'diproses');
