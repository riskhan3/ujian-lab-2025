<?php
session_start();
require_once '../koneksi.php';
if (!isset($_SESSION['user'])) { header("Location: ../index.php"); exit; }
$jabatan_res = mysqli_query($koneksi, "SELECT * FROM tbl_jabatan_riskhan ORDER BY nama_jabatan");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
    $id_jabatan = (int)$_POST['id_jabatan'];
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    $jumlah_anak = (int)($_POST['jumlah_anak'] ?? 0);
    mysqli_query($koneksi, "INSERT INTO tbl_karyawan_riskhan (nama, id_jabatan, status, jumlah_anak) VALUES ('$nama', $id_jabatan, '$status', $jumlah_anak)");
    header("Location: index.php?msg=add"); exit;
}
?>
<!DOCTYPE html><html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Tambah Karyawan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<?php include '../includes/style.php'; ?>
</head><body>
<?php include '../includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="mb-0 fw-bold"><i class="bi bi-person-plus me-2"></i>Tambah Karyawan</h5>
  <a href="index.php" class="btn btn-sm btn-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>
<div class="card" style="max-width:500px">
  <div class="card-header">Form Tambah Karyawan</div>
  <div class="card-body">
    <form method="POST">
      <div class="mb-3"><label class="form-label fw-semibold">Nama Karyawan</label>
        <input type="text" name="nama" class="form-control" required></div>
      <div class="mb-3"><label class="form-label fw-semibold">Jabatan</label>
        <select name="id_jabatan" class="form-select" required>
          <option value="">-- Pilih Jabatan --</option>
          <?php while($j=mysqli_fetch_assoc($jabatan_res)): ?>
          <option value="<?= $j['id_jabatan'] ?>"><?= htmlspecialchars($j['nama_jabatan']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="mb-3"><label class="form-label fw-semibold">Status</label>
        <select name="status" class="form-select" onchange="toggleAnak(this.value)" required>
          <option value="">-- Pilih Status --</option>
          <option value="Kawin">Kawin</option>
          <option value="Belum Kawin">Belum Kawin</option>
        </select>
      </div>
      <div class="mb-3" id="anakField" style="display:none">
        <label class="form-label fw-semibold">Jumlah Anak</label>
        <input type="number" name="jumlah_anak" class="form-control" min="0" max="10" value="0">
      </div>
      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
<script>function toggleAnak(s){document.getElementById('anakField').style.display=(s==='Kawin')?'block':'none';}</script>
<?php include '../includes/footer.php'; ?>