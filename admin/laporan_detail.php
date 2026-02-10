<?php
$title = "Detail Laporan - Admin";
include '../config/database.php';
include '../config/auth_admin.php';
include '../layout/header.php';
include '../layout/navbar.php';

$id = $_GET['id'];
$t = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id_transaksi='$id'"));
$d = mysqli_query($koneksi, "SELECT * FROM detail_transaksi dt JOIN produk p ON dt.id_produk = p.id_produk WHERE dt.id_transaksi='$id'");

if(!$t) {
    echo "<script>alert('Data tidak ditemukan'); location='laporan.php';</script>";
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
        <!-- Left Column - Transaction Info -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-info-circle"></i> Informasi Transaksi
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-1">Nama Pelanggan</h6>
                            <p class="h5"><?php echo $t['nama_pelanggan']; ?></p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-1">No. Nota</h6>
                            <p class="h5"><?php echo $t['no_nota']; ?></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-1">Tanggal & Waktu</h6>
                            <p class="h5">
                                <?php 
                                    $tanggal = date('d M Y', strtotime($t['tanggal_transaksi']));
                                    echo $tanggal . ' - ' . $t['jam_transaksi'];
                                ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-1">Total Bayar</h6>
                            <p class="h5 text-success">Rp <?php echo number_format($t['total_bayar'], 0, ',', '.'); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Produk -->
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
                                    <th width="20%">Harga Satuan</th>
                                    <th width="15%">Jumlah</th>
                                    <th width="30%">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $total = 0;
                                while($row = mysqli_fetch_assoc($d)): 
                                    $subtotal = $row['harga'] * $row['jumlah'];
                                    $total += $subtotal;
                                ?>
                                    <tr>
                                        <td><?php echo $row['nama_produk']; ?></td>
                                        <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                                        <td><?php echo $row['jumlah']; ?></td>
                                        <td><strong>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></strong></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Summary -->
        <div class="col-lg-4">
            <div class="card sticky-top">
                <div class="card-header">
                    <i class="bi bi-calculator"></i> Ringkasan
                </div>
                <div class="card-body">
                    <div class="widget-card widget-info" style="text-align: left;">
                        <h6 style="opacity: 0.9; margin-bottom: 1rem;">Total Transaksi</h6>
                        <div class="value" style="font-size: 2.5rem;">Rp <?php echo number_format($t['total_bayar'], 0, ',', '.'); ?></div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <h6>Informasi Tambahan</h6>
                        <dl class="row small">
                            <dt class="col-6">Jumlah Item:</dt>
                            <dd class="col-6 text-end">
                                <?php 
                                    mysqli_data_seek($d, 0);
                                    $qty_total = 0;
                                    while($row = mysqli_fetch_assoc($d)) {
                                        $qty_total += $row['jumlah'];
                                    }
                                    echo $qty_total;
                                ?>
                            </dd>
                        </dl>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="laporan.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button onclick="window.print()" class="btn btn-primary">
                            <i class="bi bi-printer"></i> Cetak
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../layout/footer.php'; ?>
