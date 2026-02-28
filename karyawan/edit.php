<?php
session_start();
require_once '../koneksi.php';
if (!isset($_SESSION['user'])) { header("Location: ../index.php"); exit; }
$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: index.php"); exit; }
$res = mysqli_query($koneksi, "SELECT * FROM tbl_karyawan_riskhan WHERE id_karyawan=$id");
$row = $res ? mysqli_fetch_assoc($res) : null;
if (!$row) { header("Location: index.php"); exit; }
$jabatan_res = mysqli_query($koneksi, "SELECT * FROM tbl_jabatan_riskhan ORDER BY nama_jabatan");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
    $id_jabatan = (int)$_POST['id_jabatan'];
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    $jumlah_anak = (int)($_POST['jumlah_anak'] ?? 0);
    mysqli_query($koneksi, "UPDATE tbl_karyawan_riskhan SET nama='$nama', id_jabatan=$id_jabatan, status='$status', jumlah_anak=$jumlah_anak WHERE id_karyawan=$id");
    header("Location: index.php?msg=edit"); exit;
}
?>
<!DOCTYPE html><html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Edit Karyawan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<?php include '../includes/style.php'; ?>
</head><body>
<?php include '../includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="mb-0 fw-bold"><i class="bi bi-pencil me-2"></i>Edit Karyawan</h5>
  <a href="index.php" class="btn btn-sm btn-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>
<div class="card" style="max-width:500px">
  <div class="card-header">Form Edit Karyawan</div>
  <div class="card-body">
    <form method="POST">
      <div class="mb-3"><label class="form-label fw-semibold">Nama Karyawan</label>
        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']) ?>" required></div>
      <div class="mb-3"><label class="form-label fw-semibold">Jabatan</label>
        <select name="id_jabatan" class="form-select" required>
          <option value="">-- Pilih Jabatan --</option>
          <?php while($j=mysqli_fetch_assoc($jabatan_res)): ?>
          <option value="<?= $j['id_jabatan'] ?>" <?= $j['id_jabatan']==$row['id_jabatan']?'selected':'' ?>><?= htmlspecialchars($j['nama_jabatan']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="mb-3"><label class="form-label fw-semibold">Status</label>
        <select name="status" class="form-select" onchange="toggleAnak(this.value)" required>
          <option value="Kawin" <?= $row['status']==='Kawin'?'selected':'' ?>>Kawin</option>
          <option value="Belum Kawin" <?= $row['status']==='Belum Kawin'?'selected':'' ?>>Belum Kawin</option>
        </select>
      </div>
      <div class="mb-3" id="anakField" style="display:<?= $row['status']==='Kawin'?'block':'none' ?>">
        <label class="form-label fw-semibold">Jumlah Anak</label>
        <input type="number" name="jumlah_anak" class="form-control" min="0" max="10" value="<?= $row['jumlah_anak']??0 ?>">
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