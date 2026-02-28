<?php
session_start();
require_once '../koneksi.php';
if (!isset($_SESSION['user'])) { header("Location: ../index.php"); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($koneksi, trim($_POST['user_name']));
    $email    = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $password = mysqli_real_escape_string($koneksi, trim($_POST['password']));
    mysqli_query($koneksi, "INSERT INTO tbl_user_riskhan (user_name, email, password) VALUES ('$username', '$email', '$password')");
    header("Location: tambah.php?msg=ok"); exit;
}
?>
<!DOCTYPE html><html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Tambah Pengguna</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<?php include '../includes/style.php'; ?>
</head><body>
<?php include '../includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="mb-0 fw-bold"><i class="bi bi-person-plus me-2"></i>Tambah Pengguna</h5>
</div>
<?php if (isset($_GET['msg']) && $_GET['msg']==='ok'): ?>
  <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>Pengguna berhasil ditambahkan!
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<div class="card" style="max-width:500px">
  <div class="card-header">Form Tambah Pengguna</div>
  <div class="card-body">
    <form method="POST">
      <div class="mb-3"><label class="form-label fw-semibold">Username</label>
        <input type="text" name="user_name" class="form-control" required></div>
      <div class="mb-3"><label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" required></div>
      <div class="mb-3"><label class="form-label fw-semibold">Password</label>
        <input type="password" name="password" class="form-control" required></div>
      <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
    </form>
  </div>
</div>
<?php include '../includes/footer.php'; ?>