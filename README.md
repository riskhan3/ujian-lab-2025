# 💰 Sistem Penggajian Karyawan

Aplikasi web berbasis **PHP & MySQL** untuk mengelola penggajian karyawan secara terstruktur dan efisien. Dibuat sebagai bagian dari **Ujian Laboratorium 2025**.

> **Nama:** Riskhan  
> **NIM:** 231000457401025

---

## 📋 Fitur Utama

| Fitur | Deskripsi |
|---|---|
| 🔐 **Login** | Autentikasi pengguna dengan session |
| 👔 **Master Jabatan** | CRUD data jabatan beserta gaji pokok & tunjangan |
| 👥 **Master Karyawan** | CRUD data karyawan dengan referensi jabatan |
| 💸 **Transaksi Gaji** | Input & hitung gaji otomatis dengan AJAX |
| 📊 **Laporan Gaji** | Laporan penggajian dengan filter bulan/tahun & cetak |
| 👤 **Manajemen Pengguna** | Tambah & kelola akun pengguna sistem |

---

## 🗂️ Struktur Direktori

```
ujian-lab-2025/
├── index.php              # Halaman Login
├── koneksi.php            # Konfigurasi koneksi database
├── logout.php             # Proses logout
├── database.sql           # Skrip SQL untuk membuat database & tabel
│
├── includes/              # Komponen tampilan bersama
│   ├── header.php         # Topbar & Sidebar navigasi
│   ├── footer.php         # Footer halaman
│   └── style.php          # CSS global aplikasi
│
├── jabatan/               # Modul Data Jabatan
│   ├── index.php          # Daftar jabatan
│   ├── tambah.php         # Form tambah jabatan
│   ├── edit.php           # Form edit jabatan
│   └── hapus.php          # Proses hapus jabatan
│
├── karyawan/              # Modul Data Karyawan
│   ├── index.php          # Daftar karyawan
│   ├── tambah.php         # Form tambah karyawan
│   ├── edit.php           # Form edit karyawan
│   └── hapus.php          # Proses hapus karyawan
│
├── transaksi/             # Modul Transaksi Gaji
│   ├── index.php          # Form input transaksi gaji
│   ├── list.php           # Daftar riwayat transaksi gaji
│   ├── simpan.php         # Proses simpan transaksi
│   └── get_karyawan.php   # API AJAX untuk data karyawan
│
├── pengguna/              # Modul Manajemen Pengguna
│   ├── tambah.php         # Form tambah pengguna
│   ├── edit.php           # Form edit pengguna
│   └── hapus.php          # Proses hapus pengguna
│
└── laporan/               # Modul Laporan
    └── index.php          # Laporan gaji (filter + cetak)
```

---

## 🗄️ Skema Database

Database: `db_ujianlab_riskhan_025`

### Tabel `tbl_user_riskhan`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id_user` | INT (PK, AI) | ID pengguna |
| `user_name` | VARCHAR(25) | Nama pengguna |
| `email` | VARCHAR(100) | Email (UNIQUE) |
| `password` | VARCHAR(15) | Password |

### Tabel `tbl_jabatan_riskhan`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id_jabatan` | INT (PK, AI) | ID jabatan |
| `nama_jabatan` | VARCHAR(50) | Nama jabatan |
| `gaji_pokok` | INT | Gaji pokok (Rp) |
| `tunjangan_jabatan` | INT | Tunjangan jabatan (Rp) |

### Tabel `tbl_karyawan_riskhan`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id_karyawan` | INT (PK, AI) | ID karyawan |
| `nama` | VARCHAR(35) | Nama karyawan |
| `id_jabatan` | INT (FK) | Referensi ke tbl_jabatan |
| `status` | ENUM | `Kawin` / `Belum Kawin` |
| `jumlah_anak` | SMALLINT | Jumlah anak tanggungan |

### Tabel `tbl_gaji_riskhan`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id_transaksi` | VARCHAR(11) (PK) | ID transaksi unik |
| `tanggal` | DATE | Tanggal transaksi |
| `id_karyawan` | INT (FK) | Referensi ke tbl_karyawan |
| `tunjangan_anak` | INT | Tunjangan anak |
| `bpjs` | INT | Potongan BPJS |
| `total_pendapatan` | INT | Total gaji bersih |

---

## ⚙️ Logika Perhitungan Gaji

```
Tunjangan Anak   = Rp 150.000 × jumlah_anak (maks. 3 anak)
BPJS             = 5% × gaji_pokok
Total Pendapatan = Gaji Pokok + Tunjangan Jabatan + Tunjangan Anak - BPJS
```

---

## 🚀 Cara Instalasi & Menjalankan

### Prasyarat
- **XAMPP** (PHP ≥ 7.4, MySQL/MariaDB)
- Browser modern (Chrome, Firefox, Edge)

### Langkah-langkah

1. **Clone repository ini**
   ```bash
   git clone https://github.com/<username>/ujian-lab-2025.git
   ```

2. **Letakkan di folder XAMPP**
   ```
   Salin folder ke: C:\xampp\htdocs\ujian-lab-2025\
   ```

3. **Import database**
   - Buka **phpMyAdmin** → `http://localhost/phpmyadmin`
   - Buat database baru atau jalankan file `database.sql`:
     ```sql
     SOURCE /path/to/database.sql;
     ```
   - Atau klik **Import** di phpMyAdmin dan pilih file `database.sql`

4. **Konfigurasi koneksi** *(jika perlu)*
   - Edit file `koneksi.php` sesuaikan dengan konfigurasi MySQL Anda:
   ```php
   $host = "localhost";
   $user = "root";
   $password = "";          // sesuaikan jika ada password
   $db = "db_ujianlab_riskhan_025";
   ```

5. **Jalankan aplikasi**
   - Buka browser → `http://localhost/ujian-lab-2025/`
   - Login dengan akun default:

   | Email | Password | Role |
   |---|---|---|
   | `admin@yahoo.com` | `Admin123` | Admin |
   | `op@yahoo.com` | `Op123` | Operator |

---

## 🛠️ Teknologi yang Digunakan

| Teknologi | Versi | Keterangan |
|---|---|---|
| PHP | ≥ 7.4 | Server-side scripting |
| MySQL / MariaDB | ≥ 5.7 | Database |
| Bootstrap | 5.3.3 | Framework CSS & komponen UI |
| Bootstrap Icons | 1.11.3 | Ikon antarmuka |
| jQuery / Vanilla JS | — | AJAX auto-fill data karyawan |

---

## 📸 Tampilan Halaman

| Halaman | Deskripsi |
|---|---|
| **Login** | Form login sederhana dengan validasi |
| **Data Jabatan** | Tabel daftar jabatan + CRUD |
| **Data Karyawan** | Tabel daftar karyawan + CRUD |
| **Transaksi Gaji** | Form input gaji dengan AJAX auto-fill & kalkulasi otomatis |
| **Laporan Gaji** | Laporan dengan filter periode & opsi cetak |

---

## 📝 Lisensi

Proyek ini dibuat untuk keperluan **Ujian Laboratorium 2025** — Program Studi Teknik Informatika.

---

<p align="center">Made with ❤️ by <strong>Riskhan</strong> · NIM 231000457401025 · 2025</p>
