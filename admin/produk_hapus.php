<?php
include '../config/database.php';
include '../config/auth_admin.php';

$id = isset($_GET['id']) ? $_GET['id'] : '';

if($id) {
    $query = "DELETE FROM produk WHERE id_produk='$id'";
    
    if(mysqli_query($koneksi, $query)) {
        echo "<script>alert('Produk berhasil dihapus'); location='produk.php';</script>";
    } else {
        echo "<script>alert('Error: Gagal menghapus produk'); location='produk.php';</script>";
    }
} else {
    echo "<script>location='produk.php';</script>";
}
?>
