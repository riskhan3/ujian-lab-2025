<?php
// AJAX endpoint: returns karyawan data by id as JSON
require_once '../koneksi.php';

$id = mysqli_real_escape_string($koneksi, $_GET['id'] ?? '');
if (!$id) {
    echo json_encode([]);
    exit;
}

$res = mysqli_query($koneksi, "
    SELECT k.id_karyawan, k.nama, k.status, k.jumlah_anak,
           j.gaji_pokok, j.tunjangan_jabatan, j.nama_jabatan
    FROM tbl_karyawan_riskhan k
    LEFT JOIN tbl_jabatan_riskhan j ON k.id_jabatan = j.id_jabatan
    WHERE k.id_karyawan = '$id'
    LIMIT 1
");

$data = $res ? mysqli_fetch_assoc($res) : [];
header('Content-Type: application/json');
echo json_encode($data);
?>
