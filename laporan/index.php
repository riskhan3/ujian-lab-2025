<?php
session_start();
require_once '../koneksi.php';
if (!isset($_SESSION['user'])) { header("Location: ../index.php"); exit; }
$filter_bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : 0;
$filter_tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');
$where = "WHERE YEAR(g.tanggal) = $filter_tahun";
if ($filter_bulan > 0) $where .= " AND MONTH(g.tanggal) = $filter_bulan";
$res = mysqli_query($koneksi, "
    SELECT g.id_transaksi, g.tanggal, k.nama, j.nama_jabatan,
           j.gaji_pokok, j.tunjangan_jabatan,
           g.tunjangan_anak, g.bpjs, g.total_pendapatan
    FROM tbl_gaji_riskhan g
    LEFT JOIN tbl_karyawan_riskhan k ON g.id_karyawan = k.id_karyawan
    LEFT JOIN tbl_jabatan_riskhan j ON k.id_jabatan = j.id_jabatan
    $where ORDER BY g.tanggal DESC, g.id_transaksi
");
$rows = []; $total_all = 0;
if ($res) { while($r=mysqli_fetch_assoc($res)) { $rows[]=$r; $total_all+=$r['total_pendapatan']; } }
$is_print = isset($_GET['print']);
$bln_names = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
?>
<!DOCTYPE html><html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Laporan Gaji Karyawan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<?php if(!$is_print) include '../includes/style.php'; ?>
<style>
@media print {
  .no-print,.sidebar,.topbar { display:none !important; }
  .main-content { margin:0 !important; padding:10px !important; }
  footer { display:none !important; }
}
</style>
</head><body>
<?php if(!$is_print){ include '../includes/header.php'; } ?>
<?php if($is_print): ?>
<div class="p-3">
  <div class="text-center mb-3">
    <h4 class="fw-bold mb-0">LAPORAN PENGGAJIAN KARYAWAN</h4>
    <p class="text-muted mb-0">Periode: <?= $filter_bulan>0 ? $bln_names[$filter_bulan].' '.$filter_tahun : 'Tahun '.$filter_tahun ?></p>
    <hr>
  </div>
<?php else: ?>
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
  <h5 class="mb-0 fw-bold"><i class="bi bi-bar-chart-line me-2"></i>Laporan Gaji Karyawan</h5>
  <div class="d-flex gap-2">
    <a href="?bulan=<?= $filter_bulan ?>&tahun=<?= $filter_tahun ?>&print=1" target="_blank" class="btn btn-sm btn-success"><i class="bi bi-printer me-1"></i>Cetak</a>
    <a href="../transaksi/list.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-list-ul me-1"></i>Daftar Transaksi</a>
  </div>
</div>
<div class="card mb-4 no-print">
  <div class="card-header"><i class="bi bi-funnel me-2"></i>Filter Laporan</div>
  <div class="card-body">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-auto">
        <label class="form-label small fw-semibold mb-1">Bulan</label>
        <select name="bulan" class="form-select form-select-sm">
          <option value="0">Semua Bulan</option>
          <?php for($i=1;$i<=12;$i++): ?>
          <option value="<?= $i ?>" <?= $filter_bulan==$i?'selected':'' ?>><?= $bln_names[$i] ?></option>
          <?php endfor; ?>
        </select>
      </div>
      <div class="col-auto">
        <label class="form-label small fw-semibold mb-1">Tahun</label>
        <select name="tahun" class="form-select form-select-sm">
          <?php for($y=date('Y');$y>=2020;$y--): ?>
          <option value="<?= $y ?>" <?= $filter_tahun==$y?'selected':'' ?>><?= $y ?></option>
          <?php endfor; ?>
        </select>
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search me-1"></i>Filter</button>
        <a href="index.php" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>
<div class="card">
  <div class="card-header"><i class="bi bi-table me-2"></i>Detail Penggajian</div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover table-bordered table-sm mb-0 small">
        <thead class="table-dark">
          <tr>
            <th>No</th><th>ID</th><th>Tanggal</th><th>Nama</th><th>Jabatan</th>
            <th class="text-end">Gaji Pokok</th><th class="text-end">Tunj. Jabatan</th>
            <th class="text-end">Tunj. Anak</th><th class="text-end">BPJS</th><th class="text-end">Total</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($rows)): ?>
          <tr><td colspan="10" class="text-center text-muted py-4">Tidak ada data untuk periode yang dipilih</td></tr>
          <?php else: $no=1; foreach($rows as $r): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($r['id_transaksi']) ?></td>
            <td><?= date('d/m/Y', strtotime($r['tanggal'])) ?></td>
            <td><?= htmlspecialchars($r['nama']??'-') ?></td>
            <td><?= htmlspecialchars($r['nama_jabatan']??'-') ?></td>
            <td class="text-end">Rp <?= number_format($r['gaji_pokok'],0,',','.') ?></td>
            <td class="text-end">Rp <?= number_format($r['tunjangan_jabatan'],0,',','.') ?></td>
            <td class="text-end">Rp <?= number_format($r['tunjangan_anak'],0,',','.') ?></td>
            <td class="text-end text-danger">Rp <?= number_format($r['bpjs'],0,',','.') ?></td>
            <td class="text-end fw-bold text-success">Rp <?= number_format($r['total_pendapatan'],0,',','.') ?></td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
        <?php if(!empty($rows)): ?>
        <tfoot class="table-secondary fw-bold">
          <tr><td colspan="9" class="text-end">TOTAL:</td><td class="text-end text-success">Rp <?= number_format($total_all,0,',','.') ?></td></tr>
        </tfoot>
        <?php endif; ?>
      </table>
    </div>
  </div>
</div>
<?php if($is_print): ?>
<div class="text-end mt-3 small"><p>Dicetak: <?= date('d F Y H:i') ?></p></div>
</div>
<script>window.onload=function(){window.print();}</script>
<?php else: include '../includes/footer.php'; endif; ?>