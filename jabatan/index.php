<?php
session_start();
require_once '../koneksi.php';
if (!isset($_SESSION['user'])) { header("Location: ../index.php"); exit; }
$res = mysqli_query($koneksi, "SELECT * FROM tbl_jabatan_riskhan ORDER BY nama_jabatan");
?>
<!DOCTYPE html><html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Data Jabatan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<?php include '../includes/style.php'; ?>
</head><body>
<?php include '../includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="mb-0 fw-bold"><i class="bi bi-briefcase me-2"></i>Data Jabatan</h5>
  <a href="tambah.php" class="btn btn-sm btn-primary"><i class="bi bi-plus-circle me-1"></i>Tambah Jabatan</a>
</div>
<?php if (isset($_GET['msg'])): $msg = $_GET['msg'];
  $alerts = ['add'=>['success','Data jabatan berhasil ditambahkan!'],'edit'=>['success','Data jabatan berhasil diubah!'],'del'=>['danger','Data jabatan berhasil dihapus!']];
  if (isset($alerts[$msg])): [$type, $text] = $alerts[$msg]; ?>
  <div class="alert alert-<?= $type ?> alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i><?= $text ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; endif; ?>
<div class="card">
  <div class="card-header"><i class="bi bi-table me-2"></i>Tabel Jabatan</div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover table-striped mb-0 small">
        <thead><tr><th>No</th><th>Nama Jabatan</th><th class="text-end">Gaji Pokok</th><th class="text-end">Tunjangan Jabatan</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php $no=1; if (!$res || mysqli_num_rows($res)===0): ?>
          <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data jabatan</td></tr>
          <?php else: while($r=mysqli_fetch_assoc($res)): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($r['nama_jabatan']) ?></td>
            <td class="text-end">Rp <?= number_format($r['gaji_pokok'],0,',','.') ?></td>
            <td class="text-end">Rp <?= number_format($r['tunjangan_jabatan'],0,',','.') ?></td>
            <td>
              <a href="edit.php?id=<?= $r['id_jabatan'] ?>" class="btn btn-warning btn-sm py-0 px-2"><i class="bi bi-pencil"></i></a>
              <a href="hapus.php?id=<?= $r['id_jabatan'] ?>" class="btn btn-danger btn-sm py-0 px-2" onclick="return confirm('Hapus?')"><i class="bi bi-trash"></i></a>
            </td>
          </tr>
          <?php endwhile; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include '../includes/footer.php'; ?>