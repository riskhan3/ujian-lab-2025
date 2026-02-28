<?php
session_start();
require_once '../koneksi.php';
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit;
}
$id = mysqli_real_escape_string($koneksi, $_GET['id'] ?? '');
if ($id) {
    mysqli_query($koneksi, "DELETE FROM tbl_jabatan_riskhan WHERE id_jabatan='$id'");
}
header("Location: index.php?msg=del");
exit;
?>
