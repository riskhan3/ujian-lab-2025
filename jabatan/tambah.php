<?php
session_start();
require_once '../koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($koneksi, trim($_POST['nama_jabatan']));
    $gaji = (int)$_POST['gaji_pokok'];
    $tunj = (int)$_POST['tunjangan_jabatan'];
    mysqli_query($koneksi, "INSERT INTO tbl_jabatan_riskhan (nama_jabatan, gaji_pokok, tunjangan_jabatan) VALUES ('$nama', $gaji, $tunj)");
    header("Location: index.php?msg=add");
    exit;
}
?>
<!DOCTYPE html><html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Tambah Jabatan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<?php include '../includes/style.php'; ?>
</head><body>
<?php include '../includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Jabatan</h5>
  <a href="index.php" class="btn btn-sm btn-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>
<div class="card" style="max-width:500px">
  <div class="card-header">Form Tambah Jabatan</div>
  <div class="card-body">
    <form method="POST">
      <div class="mb-3"><label class="form-label fw-semibold">Nama Jabatan</label>
        <input type="text" name="nama_jabatan" class="form-control" required></div>
      <div class="mb-3"><label class="form-label fw-semibold">Gaji Pokok (Rp)</label>
        <input type="number" name="gaji_pokok" class="form-control" required min="0"></div>
      <div class="mb-3"><label class="form-label fw-semibold">Tunjangan Jabatan (Rp)</label>
        <input type="number" name="tunjangan_jabatan" class="form-control" required min="0"></div>
      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
