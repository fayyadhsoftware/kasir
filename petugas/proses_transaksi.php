<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

include '../config/database.php';
include '../config/auth_petugas.php';

/* ================= VALIDASI ================= */
if (
    !isset($_POST['pelanggan'], $_POST['bayar']) ||
    trim($_POST['pelanggan']) === '' ||
    trim($_POST['bayar']) === '' ||
    empty($_SESSION['cart'])
) {
    echo "<script>alert('Data transaksi tidak lengkap');window.location='penjualan.php';</script>";
    exit;
}

$pelanggan = mysqli_real_escape_string($koneksi, $_POST['pelanggan']);
$bayar = (int) $_POST['bayar'];

/* ================= HITUNG TOTAL ================= */
$total = 0;
foreach ($_SESSION['cart'] as $c) {
    $total += $c['harga'] * $c['jumlah'];
}

if ($bayar < $total) {
    echo "<script>alert('Uang pembayaran tidak cukup');history.back();</script>";
    exit;
}

/* ================= SIMPAN TRANSAKSI (FIX 1970) ================= */
$no_nota = 'INV-' . date('YmdHis');

$query = "
INSERT INTO transaksi
(no_nota, nama_pelanggan, total_bayar, id_user, tanggal_transaksi, jam_transaksi)
VALUES
(
    '$no_nota',
    '$pelanggan',
    '$total',
    '{$_SESSION['id_user']}',
    CURDATE(),
    CURTIME()
)
";

if (!mysqli_query($koneksi, $query)) {
    die('Error transaksi: ' . mysqli_error($koneksi));
}

$id_transaksi = mysqli_insert_id($koneksi);

/* ================= DETAIL + UPDATE STOK ================= */
foreach ($_SESSION['cart'] as $c) {
    $id_produk = $c['id'];
    $harga = $c['harga'];
    $jumlah = $c['jumlah'];
    $subtotal = $harga * $jumlah;

    mysqli_query($koneksi, "
        INSERT INTO detail_transaksi
        (id_transaksi, id_produk, harga, jumlah, subtotal)
        VALUES
        ('$id_transaksi', '$id_produk', '$harga', '$jumlah', '$subtotal')
    ");

    mysqli_query($koneksi, "
        UPDATE produk
        SET stok = stok - $jumlah
        WHERE id_produk = '$id_produk'
    ");
}

/* ================= BERSIHKAN CART ================= */
unset($_SESSION['cart']);

/* ================= KE STRUK ================= */
header("Location: struk.php?id=$id_transaksi");
exit;
