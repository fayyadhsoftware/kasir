<?php
include '../config/database.php';
include '../config/auth_admin.php';

$id = isset($_GET['id']) ? $_GET['id'] : '';

if($id) {
    $query = "DELETE FROM user WHERE id_user='$id'";
    
    if(mysqli_query($koneksi, $query)) {
        echo "<script>alert('User berhasil dihapus'); location='registrasi.php';</script>";
    } else {
        echo "<script>alert('Error: Gagal menghapus user'); location='registrasi.php';</script>";
    }
} else {
    echo "<script>location='registrasi.php';</script>";
}
?>
