<?php
include '../config/database.php';
include '../config/auth_admin.php';

if (!isset($_GET['id'])) {
    header("Location: penjualan.php");
    exit;
}

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM detail_transaksi WHERE id_transaksi='$id'");
mysqli_query($koneksi, "DELETE FROM transaksi WHERE id_transaksi='$id'");

header("Location: penjualan.php");
exit;
