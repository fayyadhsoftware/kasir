<?php
date_default_timezone_set('Asia/Jakarta');

$title = "Detail Transaksi - Petugas";
include '../config/database.php';
include '../config/auth_petugas.php';
include '../layout/header.php';
include '../layout/navbar.php';

$id = $_GET['id'];
$t = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id_transaksi='$id'"));
$d = mysqli_query($koneksi, "
    SELECT * FROM detail_transaksi dt 
    JOIN produk p ON dt.id_produk = p.id_produk 
    WHERE dt.id_transaksi='$id'
");

if (!$t) {
    echo "<script>alert('Data tidak ditemukan');location='laporan.php';</script>";
    exit;
}
?>

<div class="container-fluid content-wrapper">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="page-title">
                <i class="bi bi-receipt"></i> Detail Transaksi
            </h1>
        </div>
    </div>

    <div class="row">
        <!-- KIRI -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-info-circle"></i> Informasi Transaksi
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-1">Nama Pelanggan</h6>
                            <p class="h5"><?= $t['nama_pelanggan']; ?></p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-1">ID Transaksi</h6>
                            <p class="h5"><?= $t['id_transaksi']; ?></p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-1">Waktu Transaksi</h6>
                            <p class="h5">
                                <?= date('d M Y H:i:s', strtotime($t['tanggal_transaksi'])); ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-1">Total Bayar</h6>
                            <p class="h5 text-success">
                                Rp <?= number_format($t['total_bayar'], 0, ',', '.'); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DETAIL PRODUK -->
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-box-seam"></i> Detail Produk
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="35%">Produk</th>
                                    <th width="20%">Harga</th>
                                    <th width="15%">Jumlah</th>
                                    <th width="30%">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $total = 0;
                                while ($r = mysqli_fetch_assoc($d)):
                                    $subtotal = $r['harga'] * $r['jumlah'];
                                    $total += $subtotal;
                                    ?>
                                    <tr>
                                        <td><?= $r['nama_produk']; ?></td>
                                        <td>Rp <?= number_format($r['harga'], 0, ',', '.'); ?></td>
                                        <td><?= $r['jumlah']; ?></td>
                                        <td><strong>Rp <?= number_format($subtotal, 0, ',', '.'); ?></strong></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- KANAN (RINGKASAN) -->
        <div class="col-lg-4">
            <div class="card sticky-top">
                <div class="card-header">
                    <i class="bi bi-calculator"></i> Ringkasan
                </div>
                <div class="card-body">
                    <div class="widget-card widget-info">
                        <h6>Total Harga</h6>
                        <div class="value" style="font-size:2.5rem;">
                            Rp <?= number_format($t['total_bayar'], 0, ',', '.'); ?>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-3">
                        <a href="laporan.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../layout/footer.php'; ?>