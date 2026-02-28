<?php
session_start();
require_once 'koneksi.php';
if (isset($_SESSION['user'])) { header("Location: jabatan/index.php"); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $password = mysqli_real_escape_string($koneksi, trim($_POST['password']));
    $res = mysqli_query($koneksi, "SELECT * FROM tbl_user_riskhan WHERE email='$email' AND password='$password' LIMIT 1");
    if ($res && mysqli_num_rows($res) > 0) {
        $user = mysqli_fetch_assoc($res);
        $_SESSION['user'] = $user['user_name'];
        $_SESSION['id_user'] = $user['id_user'];
        header("Location: jabatan/index.php"); exit;
    } else { $error = 'Email atau password salah!'; }
}
?>
<!DOCTYPE html><html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login - Sistem Penggajian</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root { --primary: #1a3c5e; --accent: #f0a500; }
body { font-family: "Segoe UI", sans-serif; background: linear-gradient(135deg, #1a3c5e 0%, #0d2035 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
.login-card { background: #fff; border-radius: 16px; box-shadow: 0 16px 48px rgba(0,0,0,.3); padding: 2.5rem 2rem; width: 100%; max-width: 400px; }
.login-icon { width: 60px; height: 60px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; }
.login-icon i { color: var(--accent); font-size: 1.8rem; }
.btn-login { background: var(--primary); border: none; color: #fff; width: 100%; padding: .7rem; font-weight: 600; border-radius: 8px; }
.btn-login:hover { opacity: .85; color: #fff; }
</style>
</head><body>
<div class="login-card text-center">
  <div class="login-icon"><i class="bi bi-cash-coin"></i></div>
  <h5 class="fw-bold mb-1">Sistem Penggajian</h5>
  <p class="text-muted small mb-3">Masuk untuk melanjutkan</p>
  <?php if ($error): ?>
  <div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-triangle me-1"></i><?= $error ?></div>
  <?php endif; ?>
  <form method="POST" class="text-start">
    <div class="mb-3">
      <label class="form-label fw-semibold small">Email</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
        <input type="email" name="email" class="form-control" placeholder="admin@yahoo.com" required>
      </div>
    </div>
    <div class="mb-4">
      <label class="form-label fw-semibold small">Password</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-lock"></i></span>
        <input type="password" name="password" class="form-control" placeholder="Password" required>
      </div>
    </div>
    <button type="submit" class="btn btn-login"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk</button>
  </form>
  <p class="text-muted mt-3 mb-0" style="font-size:.75rem">2025 Riskhan | NIM 231000457401025</p>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>