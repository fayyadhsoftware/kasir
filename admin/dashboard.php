<?php
$title = "Dashboard Admin";
include '../config/database.php';
include '../config/auth_admin.php';
include '../layout/header.php';
include '../layout/navbar.php';

/* =============================
   TOTAL PRODUK
============================= */
$q_produk = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total FROM produk
");
$total_produk = mysqli_fetch_assoc($q_produk)['total'];

/* =============================
   PENJUALAN HARI INI
============================= */
$q_hari_ini = mysqli_query($koneksi, "
    SELECT IFNULL(SUM(total_bayar), 0) AS total
    FROM transaksi
    WHERE tanggal_transaksi = CURDATE()
");
$penjualan_hari_ini = mysqli_fetch_assoc($q_hari_ini)['total'];

/* =============================
   PENJUALAN BULAN INI
============================= */
$q_bulan_ini = mysqli_query($koneksi, "
    SELECT IFNULL(SUM(total_bayar), 0) AS total
    FROM transaksi
    WHERE MONTH(tanggal_transaksi) = MONTH(CURDATE())
    AND YEAR(tanggal_transaksi) = YEAR(CURDATE())
");
$penjualan_bulan_ini = mysqli_fetch_assoc($q_bulan_ini)['total'];

/* =============================
   TOTAL PELANGGAN
============================= */
$q_pelanggan = mysqli_query($koneksi, "
    SELECT COUNT(DISTINCT nama_pelanggan) AS total
    FROM transaksi
");
$total_pelanggan = mysqli_fetch_assoc($q_pelanggan)['total'];

/* =============================
   TOTAL PETUGAS
============================= */
$q_petugas = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total
    FROM user
    WHERE role = 'petugas'
");
$total_petugas = mysqli_fetch_assoc($q_petugas)['total'];

/* =============================
   STOK MENIPIS
============================= */
$stok_menipis = mysqli_query($koneksi, "
    SELECT id_produk, nama_produk, harga_jual, stok
    FROM produk
    WHERE stok <= 10
    ORDER BY stok ASC
    LIMIT 10
");
?>

<div class="container-fluid content-wrapper">

    <h2 class="mb-4">Dashboard Admin</h2>

    <div class="row g-3">

        <div class="col-md-3">
            <div class="card shadow p-3">
                <h6>Total Produk</h6>
                <h3><?= $total_produk ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow p-3">
                <h6>Penjualan Hari Ini</h6>
                <h3 class="text-success">
                    Rp <?= number_format($penjualan_hari_ini, 0, ',', '.') ?>
                </h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow p-3">
                <h6>Penjualan Bulan Ini</h6>
                <h3 class="text-primary">
                    Rp <?= number_format($penjualan_bulan_ini, 0, ',', '.') ?>
                </h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow p-3">
                <h6>Total Pelanggan</h6>
                <h3><?= $total_pelanggan ?></h3>
            </div>
        </div>

    </div>

    <div class="row g-3 mt-1">

        <div class="col-md-3">
            <div class="card shadow p-3">
                <h6>Total Petugas</h6>
                <h3><?= $total_petugas ?></h3>
            </div>
        </div>

    </div>

    <!-- STOK MENIPIS -->
    <div class="card mt-4 shadow">
        <div class="card-header">
            Stok Barang Menipis
        </div>
        <div class="card-body">

            <?php if (mysqli_num_rows($stok_menipis) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($p = mysqli_fetch_assoc($stok_menipis)): ?>
                            <tr>
                                <td><?= $p['id_produk'] ?></td>
                                <td><?= $p['nama_produk'] ?></td>
                                <td>Rp <?= number_format($p['harga_jual'], 0, ',', '.') ?></td>
                                <td><?= $p['stok'] ?></td>
                                <td>
                                    <a href="produk_edit.php?id=<?= $p['id_produk'] ?>" class="btn btn-warning btn-sm">
                                        Update Stok
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-success">
                    Semua stok aman 👍
                </div>
            <?php endif; ?>

        </div>
    </div>

</div>

<?php include '../layout/footer.php'; ?>    