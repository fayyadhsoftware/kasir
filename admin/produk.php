<?php
$title = "Data Produk - Admin";
include '../config/database.php';
include '../config/auth_admin.php';
include '../layout/header.php';
include '../layout/navbar.php';

// Query semua produk
$query = "SELECT id_produk, nama_produk, harga_jual, stok FROM produk ORDER BY nama_produk ASC";
$result = mysqli_query($koneksi, $query);

// Hitung total nilai inventaris
$total_inventaris = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(harga_jual * stok) as total FROM produk"))['total'];
?>

<div class="container-fluid content-wrapper">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="page-title mb-0">
                    <i class="bi bi-box-seam"></i> Manajemen Produk
                </h1>
                <a href="produk_tambah.php" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Tambah Produk
                </a>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-table"></i> Daftar Produk
        </div>
        <div class="card-body">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="30%">Nama Produk</th>
                                <th width="25%">Harga Jual</th>
                                <th width="15%">Stok</th>
                                <th width="25%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while($row = mysqli_fetch_assoc($result)): 
                            ?>
                                <tr>
                                    <td><strong><?php echo $no++; ?></strong></td>
                                    <td><?php echo $row['nama_produk']; ?></td>
                                    <td>
                                        <strong>Rp <?php echo number_format($row['harga_jual'], 0, ',', '.'); ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo ($row['stok'] <= 10) ? 'danger' : 'success'; ?>">
                                            <?php echo $row['stok']; ?> unit
                                        </span>
                                    </td>
                                    <td>
                                        <a href="produk_edit.php?id=<?php echo $row['id_produk']; ?>" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="produk_hapus.php?id=<?php echo $row['id_produk']; ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete('Apakah Anda yakin ingin menghapus produk ini?');">
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <hr>

                <!-- Total Inventaris -->
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="widget-card widget-info" style="text-align: right;">
                            <h6><i class="bi bi-cash"></i> Total Nilai Inventaris Aset</h6>
                            <div class="value">Rp <?php echo number_format($total_inventaris, 0, ',', '.'); ?></div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle"></i> Belum ada data produk. 
                    <a href="produk_tambah.php" class="alert-link">Tambah produk sekarang</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../layout/footer.php'; ?>