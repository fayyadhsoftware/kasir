<?php
session_start();
include '../config/database.php';
include '../config/auth_petugas.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Get product ID from GET or POST
$id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id_produk']) ? $_POST['id_produk'] : '');

if($id) {
    // Ambil detail produk dari database
    $p = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_produk, nama_produk, harga_jual, stok FROM produk WHERE id_produk='$id'"));
    
    if($p) {
        // Cek apakah produk sudah ada di keranjang
        if (isset($_SESSION['cart'][$id])) {
            // Cek apakah menambah satu produk akan melebihi stok
            if($_SESSION['cart'][$id]['jumlah'] < $p['stok']) {
                $_SESSION['cart'][$id]['jumlah']++;
            }
        } else {
            // Tambah item baru ke keranjang
            $_SESSION['cart'][$id] = [
                'id' => $id,
                'nama' => $p['nama_produk'],
                'harga' => $p['harga_jual'],
                'stok' => $p['stok'],
                'jumlah' => 1
            ];
        }
    }
}

// Redirect kembali ke halaman penjualan
header("Location: penjualan.php");
exit;
?>
