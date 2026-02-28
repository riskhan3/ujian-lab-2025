<?php
session_start();
require_once '../koneksi.php';
if (!isset($_SESSION['user'])) { header("Location: ../index.php"); exit; }
$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: tambah.php"); exit; }
$res = mysqli_query($koneksi, "SELECT * FROM tbl_user_riskhan WHERE id_user=$id");
$row = $res ? mysqli_fetch_assoc($res) : null;
if (!$row) { header("Location: tambah.php"); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($koneksi, trim($_POST['user_name']));
    $email    = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $password = trim($_POST['password']);
    if ($password !== '') {
        $password = mysqli_real_escape_string($koneksi, $password);
        mysqli_query($koneksi, "UPDATE tbl_user_riskhan SET user_name='$username', email='$email', password='$password' WHERE id_user=$id");
    } else {
        mysqli_query($koneksi, "UPDATE tbl_user_riskhan SET user_name='$username', email='$email' WHERE id_user=$id");
    }
    header("Location: tambah.php?msg=ok"); exit;
}
?>
<!DOCTYPE html><html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Edit Pengguna</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<?php include '../includes/style.php'; ?>
</head><body>
<?php include '../includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="mb-0 fw-bold"><i class="bi bi-pencil me-2"></i>Edit Pengguna</h5>
  <a href="tambah.php" class="btn btn-sm btn-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>
<div class="card" style="max-width:500px">
  <div class="card-header">Form Edit Pengguna</div>
  <div class="card-body">
    <form method="POST">
      <div class="mb-3"><label class="form-label fw-semibold">Username</label>
        <input type="text" name="user_name" class="form-control" value="<?= htmlspecialchars($row['user_name']) ?>" required></div>
      <div class="mb-3"><label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($row['email']) ?>" required></div>
      <div class="mb-3"><label class="form-label fw-semibold">Password Baru (opsional)</label>
        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diganti"></div>
      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
        <a href="tambah.php" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
<?php include '../includes/footer.php'; ?>