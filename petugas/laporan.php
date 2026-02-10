<?php
date_default_timezone_set('Asia/Jakarta');

$title = "Laporan Transaksi - Petugas";
include '../config/database.php';
include '../config/auth_petugas.php';
include '../layout/header.php';
include '../layout/navbar.php';

/* ===============================
   DEFAULT FILTER TANGGAL
================================ */
$mulai = $_GET['mulai'] ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');

/* ===============================
   QUERY DATA TRANSAKSI
   (GABUNG TANGGAL + JAM)
================================ */
$where = "WHERE tanggal_transaksi BETWEEN '$mulai' AND '$sampai'";

$data = mysqli_query($koneksi, "
    SELECT 
        id_transaksi,
        CONCAT(tanggal_transaksi,' ',jam_transaksi) AS tanggal_jam,
        nama_pelanggan,
        total_bayar
    FROM transaksi
    $where
    ORDER BY tanggal_transaksi DESC, jam_transaksi DESC
");

/* ===============================
   QUERY OMSET & JUMLAH
================================ */
$sum = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT 
        COALESCE(SUM(total_bayar),0) AS omset,
        COUNT(*) AS jumlah
    FROM transaksi
    $where
"));

$omset = $sum['omset'];
$jumlah = $sum['jumlah'];
?>

<div class="container-fluid content-wrapper">

    <div class="row mb-4">
        <div class="col-12">
            <h1 class="page-title">
                <i class="bi bi-file-earmark-text"></i> Laporan Transaksi
            </h1>
        </div>
    </div>

    <!-- FILTER -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-funnel"></i> Filter Data
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-5">
                    <label class="form-label">Mulai Tanggal</label>
                    <input type="date" class="form-control" name="mulai" value="<?= $mulai ?>">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" class="form-control" name="sampai" value="<?= $sampai ?>">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Filter
                    </button>
                </div>
            </form>
            <a href="laporan.php" class="btn btn-secondary mt-2">
                <i class="bi bi-arrow-clockwise"></i> Reset
            </a>
        </div>
    </div>

    <!-- SUMMARY -->
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="widget-card widget-success">
                <h6><i class="bi bi-cash-coin"></i> Omset</h6>
                <div class="value">
                    Rp <?= number_format($omset, 0, ',', '.') ?>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="widget-card widget-info">
                <h6><i class="bi bi-receipt"></i> Total Transaksi</h6>
                <div class="value">
                    <?= number_format($jumlah) ?> Transaksi
                </div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card">
        <div class="card-header">
            <i class="bi bi-table"></i> Data Transaksi
        </div>
        <div class="card-body">

            <?php if (mysqli_num_rows($data) > 0): ?>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal & Jam</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        while ($row = mysqli_fetch_assoc($data)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <?= date('d/m/Y H:i:s', strtotime($row['tanggal_jam'])) ?>
                                </td>
                                <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                                <td>
                                    <strong>
                                        Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?>
                                    </strong>
                                </td>
                                <td>
                                    <a href="laporan_detail.php?id=<?= $row['id_transaksi'] ?>" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-info">
                    Tidak ada data transaksi pada periode ini
                </div>
            <?php endif ?>

        </div>
    </div>

</div>

<?php include '../layout/footer.php'; ?>