-- Membuat Database
CREATE DATABASE IF NOT EXISTS db_ujianlab_riskhan_025;
USE db_ujianlab_riskhan_025;

-- Tabel User
CREATE TABLE tbl_user_riskhan (
    id_user int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    user_name varchar(25) NOT NULL,
    email varchar(100) UNIQUE NOT NULL,
    password varchar(15) NOT NULL
);

-- Tabel Jabatan
CREATE TABLE tbl_jabatan_riskhan (
    id_jabatan int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    nama_jabatan varchar(50) NOT NULL,
    gaji_pokok int(11) NOT NULL,
    tunjangan_jabatan int(11) NOT NULL
);

-- Tabel Karyawan
CREATE TABLE tbl_karyawan_riskhan (
    id_karyawan int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    nama varchar(35) NOT NULL,
    id_jabatan int(11),
    status enum('Kawin', 'Belum Kawin') NOT NULL,
    jumlah_anak smallint(2),
    FOREIGN KEY (id_jabatan) REFERENCES tbl_jabatan_riskhan(id_jabatan)
);

-- Tabel Transaksi (Penyimpanan Gaji)
CREATE TABLE tbl_gaji_riskhan (
    id_transaksi varchar(11) NOT NULL PRIMARY KEY,
    tanggal date NOT NULL,
    id_karyawan int(11) NOT NULL,
    tunjangan_anak int(11),
    bpjs int(11),
    total_pendapatan int(11)
);

-- Input Data Master
INSERT INTO tbl_user_riskhan (user_name, email, password) VALUES
('admin', 'admin@yahoo.com', 'Admin123'),
('Operator', 'op@yahoo.com', 'Op123');

INSERT INTO tbl_jabatan_riskhan (nama_jabatan, gaji_pokok, tunjangan_jabatan) VALUES
('Manejer IT', 8500000, 850000),
('Manejer Keuangan', 9000000, 900000),
('Maneger Pemasaran', 8000000, 800000),
('Staff IT', 4500000, 450000),
('Staff Keuangan', 5000000, 500000),
('Staff Pemasaran', 4750000, 475000);
