<?php
$title = "Cek Stok - Petugas";
include '../config/database.php';
include '../config/auth_petugas.php';
include '../layout/header.php';
include '../layout/navbar.php';

// Query semua produk
$query = "SELECT id_produk, nama_produk, harga_jual, stok FROM produk ORDER BY nama_produk ASC";
$result = mysqli_query($koneksi, $query);
?>

<div class="container-fluid content-wrapper">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="page-title">
                <i class="bi bi-box-seam"></i> Cek Stok Barang
            </h1>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card">
        <div class="card-header">
            <i class="bi bi-table"></i> Tabel Stok Barang
        </div>
        <div class="card-body">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="8%">No</th>
                                <th width="35%">Nama Produk</th>
                                <th width="20%">Harga</th>
                                <th width="15%">Stok Tersisa</th>
                                <th width="22%">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while($row = mysqli_fetch_assoc($result)): 
                                // Determine status
                                if($row['stok'] == 0) {
                                    $status = '<span class="badge bg-danger"><i class="bi bi-x-circle"></i> Tidak Tersedia</span>';
                                } elseif($row['stok'] <= 5) {
                                    $status = '<span class="badge bg-warning"><i class="bi bi-exclamation-circle"></i> Stok Menipis</span>';
                                } else {
                                    $status = '<span class="badge bg-success"><i class="bi bi-check-circle"></i> Tersedia</span>';
                                }
                            ?>
                                <tr>
                                    <td><strong><?php echo $no++; ?></strong></td>
                                    <td><?php echo $row['nama_produk']; ?></td>
                                    <td>Rp <?php echo number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                                    <td>
                                        <strong><?php echo $row['stok']; ?> unit</strong>
                                    </td>
                                    <td>
                                        <?php echo $status; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle"></i> Tidak ada data produk.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Legend -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card bg-light">
                <div class="card-body">
                    <h6 class="mb-3"><i class="bi bi-info-circle"></i> Keterangan Status:</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <small>
                                <span class="badge bg-success"><i class="bi bi-check-circle"></i> Tersedia</span>
                                = Stok produktersedia dengan jumlah cukup
                            </small>
                        </div>
                        <div class="col-md-4">
                            <small>
                                <span class="badge bg-warning"><i class="bi bi-exclamation-circle"></i> Stok Menipis</span>
                                = Stok produk terbatas (≤ 5 unit)
                            </small>
                        </div>
                        <div class="col-md-4">
                            <small>
                                <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Tidak Tersedia</span>
                                = Stok produk habis
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../layout/footer.php'; ?>
