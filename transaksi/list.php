<?php
session_start();
require_once '../koneksi.php';
if (!isset($_SESSION['user'])) { header("Location: ../index.php"); exit; }
$res = mysqli_query($koneksi, "
    SELECT g.id_transaksi, g.tanggal, k.nama, j.nama_jabatan,
           g.tunjangan_anak, g.bpjs, g.total_pendapatan
    FROM tbl_gaji_riskhan g
    LEFT JOIN tbl_karyawan_riskhan k ON g.id_karyawan = k.id_karyawan
    LEFT JOIN tbl_jabatan_riskhan j ON k.id_jabatan = j.id_jabatan
    ORDER BY g.tanggal DESC, g.id_transaksi DESC
");
?>
<!DOCTYPE html><html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Daftar Transaksi Gaji</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<?php include '../includes/style.php'; ?>
</head><body>
<?php include '../includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="mb-0 fw-bold"><i class="bi bi-list-ul me-2"></i>Daftar Transaksi Gaji</h5>
  <div class="d-flex gap-2">
    <a href="index.php" class="btn btn-sm btn-primary"><i class="bi bi-plus-circle me-1"></i>Transaksi Baru</a>
    <a href="../laporan/index.php" class="btn btn-sm btn-outline-success"><i class="bi bi-printer me-1"></i>Laporan</a>
  </div>
</div>
<div class="card">
  <div class="card-header"><i class="bi bi-table me-2"></i>Tabel Transaksi</div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover table-striped mb-0 small">
        <thead>
          <tr>
            <th>ID Transaksi</th><th>Tanggal</th><th>Karyawan</th><th>Jabatan</th>
            <th class="text-end">Tunj. Anak</th><th class="text-end">BPJS</th><th class="text-end">Total</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$res || mysqli_num_rows($res)===0): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">Belum ada transaksi</td></tr>
          <?php else: while($r=mysqli_fetch_assoc($res)): ?>
          <tr>
            <td><span class="badge bg-secondary"><?= htmlspecialchars($r['id_transaksi']) ?></span></td>
            <td><?= date('d M Y', strtotime($r['tanggal'])) ?></td>
            <td><?= htmlspecialchars($r['nama']??'-') ?></td>
            <td><?= htmlspecialchars($r['nama_jabatan']??'-') ?></td>
            <td class="text-end">Rp <?= number_format($r['tunjangan_anak'],0,',','.') ?></td>
            <td class="text-end text-danger">Rp <?= number_format($r['bpjs'],0,',','.') ?></td>
            <td class="text-end fw-bold text-success">Rp <?= number_format($r['total_pendapatan'],0,',','.') ?></td>
          </tr>
          <?php endwhile; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include '../includes/footer.php'; ?>