<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "db_ujianlab_riskhan_025";

$koneksi = mysqli_connect($host, $user, $password, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8");
?>
