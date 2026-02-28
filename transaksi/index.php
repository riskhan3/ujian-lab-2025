<?php
session_start();
require_once '../koneksi.php';
if (!isset($_SESSION['user'])) { header("Location: ../index.php"); exit; }
$res = mysqli_query($koneksi, "SELECT id_transaksi FROM tbl_gaji_riskhan ORDER BY id_transaksi DESC LIMIT 1");
$row = mysqli_fetch_assoc($res);
$next_id = $row ? ('TRS-' . str_pad((int)substr($row['id_transaksi'],4)+1, 2, '0', STR_PAD_LEFT)) : 'TRS-01';
$karyawan_res = mysqli_query($koneksi, "SELECT id_karyawan, nama FROM tbl_karyawan_riskhan ORDER BY nama");
?>
<!DOCTYPE html><html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Transaksi Gaji</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<?php include '../includes/style.php'; ?>
</head><body>
<?php include '../includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="mb-0 fw-bold"><i class="bi bi-receipt me-2"></i>Transaksi Penggajian</h5>
  <a href="list.php" class="btn btn-sm btn-outline-primary"><i class="bi bi-list-ul me-1"></i>Lihat Daftar</a>
</div>
<?php if (isset($_GET['msg']) && $_GET['msg']==='ok'): ?>
  <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>Transaksi berhasil disimpan! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php elseif (isset($_GET['err'])): ?>
  <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($_GET['err']) ?></div>
<?php endif; ?>
<div class="card" style="max-width:620px">
  <div class="card-header"><i class="bi bi-pencil-square me-2"></i>Form Transaksi Gaji</div>
  <div class="card-body">
    <form method="POST" action="simpan.php">
      <div class="mb-3">
        <label class="form-label fw-semibold">ID Transaksi</label>
        <input type="text" name="id_transaksi" class="form-control" value="<?= $next_id ?>" readonly>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Pilih Karyawan</label>
        <select name="id_karyawan" id="id_karyawan" class="form-select" required onchange="loadKaryawan(this.value)">
          <option value="">-- Pilih Karyawan --</option>
          <?php while($k=mysqli_fetch_assoc($karyawan_res)): ?>
          <option value="<?= $k['id_karyawan'] ?>"><?= htmlspecialchars($k['nama']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div id="info-karyawan" style="display:none">
        <div class="card bg-light mb-3 border-0">
          <div class="card-body py-2 px-3">
            <div class="row g-1 small">
              <div class="col-6"><span class="text-muted">Jabatan:</span> <b id="info-jabatan"></b></div>
              <div class="col-6"><span class="text-muted">Status:</span> <span id="info-status"></span></div>
              <div class="col-6"><span class="text-muted">Gaji Pokok:</span> <span id="info-gaji"></span></div>
              <div class="col-6"><span class="text-muted">Tunjangan Jabatan:</span> <span id="info-tunj"></span></div>
            </div>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Tunjangan Anak (Rp)</label>
          <input type="number" name="tunjangan_anak" id="tunjangan_anak" class="form-control" value="0" readonly>
          <div class="form-text">Otomatis: Rp 150.000/anak (maks 3, hanya Kawin)</div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Potongan BPJS (Rp)</label>
          <input type="number" name="bpjs" id="bpjs" class="form-control" value="0" readonly>
          <div class="form-text">Otomatis: 2% dari Gaji Pokok</div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Total Pendapatan (Rp)</label>
          <input type="number" name="total_pendapatan" id="total_pendapatan" class="form-control fw-bold" value="0" readonly>
          <div class="form-text">= Gaji Pokok + Tunjangan Jabatan + Tunjangan Anak - BPJS</div>
        </div>
      </div>
      <div class="d-flex gap-2 mt-3">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
        <a href="list.php" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
<script>
function fmt(n){return 'Rp '+parseInt(n).toLocaleString('id-ID');}
function loadKaryawan(id){
  if(!id){document.getElementById('info-karyawan').style.display='none';return;}
  fetch('get_karyawan.php?id='+id).then(r=>r.json()).then(d=>{
    if(!d.id_karyawan)return;
    document.getElementById('info-jabatan').textContent=d.nama_jabatan;
    document.getElementById('info-status').textContent=d.status;
    document.getElementById('info-gaji').textContent=fmt(d.gaji_pokok);
    document.getElementById('info-tunj').textContent=fmt(d.tunjangan_jabatan);
    var anak=(d.status==='Kawin')?Math.min(parseInt(d.jumlah_anak)||0,3):0;
    var tunj_anak=anak*150000;
    var bpjs=Math.round(d.gaji_pokok*0.02);
    var total=parseInt(d.gaji_pokok)+parseInt(d.tunjangan_jabatan)+tunj_anak-bpjs;
    document.getElementById('tunjangan_anak').value=tunj_anak;
    document.getElementById('bpjs').value=bpjs;
    document.getElementById('total_pendapatan').value=total;
    document.getElementById('info-karyawan').style.display='block';
  });
}
</script>
<?php include '../includes/footer.php'; ?>