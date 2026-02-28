<?php
session_start();
require_once '../koneksi.php';
if (!isset($_SESSION['user'])) { header("Location: ../index.php"); exit; }
$res = mysqli_query($koneksi, "SELECT k.*, j.nama_jabatan FROM tbl_karyawan_riskhan k LEFT JOIN tbl_jabatan_riskhan j ON k.id_jabatan = j.id_jabatan ORDER BY k.nama");
?>
<!DOCTYPE html><html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Data Karyawan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<?php include '../includes/style.php'; ?>
</head><body>
<?php include '../includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="mb-0 fw-bold"><i class="bi bi-people me-2"></i>Data Karyawan</h5>
  <a href="tambah.php" class="btn btn-sm btn-primary"><i class="bi bi-person-plus me-1"></i>Tambah Karyawan</a>
</div>
<?php if (isset($_GET['msg'])): $msg = $_GET['msg'];
  $alerts = ['add'=>['success','Data karyawan berhasil ditambahkan!'],'edit'=>['success','Data karyawan berhasil diubah!'],'del'=>['danger','Data karyawan berhasil dihapus!']];
  if (isset($alerts[$msg])): [$type, $text] = $alerts[$msg]; ?>
  <div class="alert alert-<?= $type ?> alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i><?= $text ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; endif; ?>
<div class="card">
  <div class="card-header"><i class="bi bi-table me-2"></i>Tabel Karyawan</div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover table-striped mb-0 small">
        <thead><tr><th>No</th><th>Nama</th><th>Jabatan</th><th>Status</th><th>Jml Anak</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php $no=1; if (!$res || mysqli_num_rows($res)===0): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data karyawan</td></tr>
          <?php else: while($r=mysqli_fetch_assoc($res)): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($r['nama']) ?></td>
            <td><?= htmlspecialchars($r['nama_jabatan']??'-') ?></td>
            <td><?= $r['status']==='Kawin' ? '<span class="badge bg-success">Kawin</span>' : '<span class="badge bg-secondary">Belum Kawin</span>' ?></td>
            <td class="text-center"><?= $r['jumlah_anak']??0 ?></td>
            <td>
              <a href="edit.php?id=<?= $r['id_karyawan'] ?>" class="btn btn-warning btn-sm py-0 px-2"><i class="bi bi-pencil"></i></a>
              <a href="hapus.php?id=<?= $r['id_karyawan'] ?>" class="btn btn-danger btn-sm py-0 px-2" onclick="return confirm('Hapus?')"><i class="bi bi-trash"></i></a>
            </td>
          </tr>
          <?php endwhile; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include '../includes/footer.php'; ?>