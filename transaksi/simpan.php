<?php
session_start();
require_once '../koneksi.php';
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id_transaksi = mysqli_real_escape_string($koneksi, trim($_POST['id_transaksi']));
$tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
$id_karyawan = (int)$_POST['id_karyawan'];
$tunjangan_anak = (int)($_POST['tunjangan_anak'] ?? 0);
$bpjs = (int)($_POST['bpjs'] ?? 0);
$total = (int)($_POST['total_pendapatan'] ?? 0);

// Check if id_transaksi already exists (race condition guard)
$cek = mysqli_query($koneksi, "SELECT id_transaksi FROM tbl_gaji_riskhan WHERE id_transaksi='$id_transaksi'");
if (mysqli_num_rows($cek) > 0) {
    $res_last = mysqli_query($koneksi, "SELECT id_transaksi FROM tbl_gaji_riskhan ORDER BY id_transaksi DESC LIMIT 1");
    $last = mysqli_fetch_assoc($res_last)['id_transaksi'];
    $num = (int)substr($last, 4) + 1;
    $id_transaksi = 'TRS-' . str_pad($num, 2, '0', STR_PAD_LEFT);
}

$sql = "INSERT INTO tbl_gaji_riskhan (id_transaksi, tanggal, id_karyawan, tunjangan_anak, bpjs, total_pendapatan)
        VALUES ('$id_transaksi', '$tanggal', $id_karyawan, $tunjangan_anak, $bpjs, $total)";

if (mysqli_query($koneksi, $sql)) {
    header("Location: index.php?msg=ok");
}
else {
    header("Location: index.php?err=" . urlencode(mysqli_error($koneksi)));
}
exit;
?>
