<?php
// header.php - Topbar + Sidebar (session sudah distart oleh file parent)
$current = basename(dirname($_SERVER['PHP_SELF']));
?>
<div class="topbar">
  <div class="brand"><i class="bi bi-cash-coin"></i> Sistem Penggajian</div>
  <span class="user-info"><i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['user'] ?? '') ?></span>
</div>
<div class="sidebar">
  <div class="nav-label">Menu Utama</div>
  <a href="../jabatan/index.php" class="<?= $current==='jabatan'?'active':'' ?>">
    <i class="bi bi-briefcase"></i> Data Jabatan</a>
  <a href="../karyawan/index.php" class="<?= $current==='karyawan'?'active':'' ?>">
    <i class="bi bi-people"></i> Data Karyawan</a>
  <a href="../transaksi/index.php" class="<?= $current==='transaksi'?'active':'' ?>">
    <i class="bi bi-receipt"></i> Transaksi Gaji</a>
  <div class="nav-label">Laporan</div>
  <a href="../laporan/index.php" class="<?= $current==='laporan'?'active':'' ?>">
    <i class="bi bi-bar-chart-line"></i> Laporan Gaji</a>
  <div class="nav-label">Akun</div>
  <a href="../pengguna/tambah.php" class="<?= $current==='pengguna'?'active':'' ?>">
    <i class="bi bi-person-plus"></i> Tambah Pengguna</a>
  <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>
<div class="main-content">