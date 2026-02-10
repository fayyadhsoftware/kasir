<?php
$title = "Laporan Penjualan - Admin";
include '../config/database.php';
include '../config/auth_admin.php';
include '../layout/header.php';
include '../layout/navbar.php';

/* =============================
   DEFAULT FILTER TANGGAL
============================= */
$mulai = $_GET['mulai'] ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');

/* =============================
   DETEKSI KOLOM TANGGAL & TOTAL
============================= */
$date_col = null;
$has_total = false;

$cols = mysqli_query($koneksi, "SHOW COLUMNS FROM transaksi");
while ($c = mysqli_fetch_assoc($cols)) {
    if (in_array($c['Field'], ['tanggal_transaksi', 'tanggal', 'tgl', 'created_at'])) {
        $date_col = $c['Field'];
    }
    if ($c['Field'] === 'total_bayar') {
        $has_total = true;
    }
}

/* =============================
   WHERE FILTER
============================= */
$where = ($date_col && isset($_GET['filter']))
    ? "WHERE DATE($date_col) BETWEEN '$mulai' AND '$sampai'"
    : "";

/* =============================
   QUERY DATA LAPORAN
============================= */
if ($has_total) {

    $data_query = "
        SELECT 
            id_transaksi,
            no_nota,
            nama_pelanggan,
            total_bayar,
            DATE_FORMAT($date_col,'%d/%m/%Y') AS tanggal
        FROM transaksi
        $where
        ORDER BY $date_col DESC
    ";

    $sum_query = "
        SELECT 
            COALESCE(SUM(total_bayar),0) AS omset,
            COUNT(*) AS jumlah
        FROM transaksi
        $where
    ";

} else {

    $data_query = "
        SELECT 
            t.id_transaksi,
            t.no_nota,
            t.nama_pelanggan,
            DATE_FORMAT(t.$date_col,'%d/%m/%Y') AS tanggal,
            COALESCE(SUM(d.subtotal),0) AS total_bayar
        FROM transaksi t
        JOIN detail_transaksi d ON t.id_transaksi = d.id_transaksi
        " . ($where ? "WHERE DATE(t.$date_col) BETWEEN '$mulai' AND '$sampai'" : "") . "
        GROUP BY t.id_transaksi
        ORDER BY t.$date_col DESC
    ";

    $sum_query = "
        SELECT 
            COALESCE(SUM(d.subtotal),0) AS omset,
            COUNT(DISTINCT t.id_transaksi) AS jumlah
        FROM transaksi t
        JOIN detail_transaksi d ON t.id_transaksi = d.id_transaksi
        " . ($where ? "WHERE DATE(t.$date_col) BETWEEN '$mulai' AND '$sampai'" : "");
}

$data = mysqli_query($koneksi, $data_query);
$sum = mysqli_fetch_assoc(mysqli_query($koneksi, $sum_query));
?>

<div class="container-fluid content-wrapper">

    <h1 class="mb-4"><i class="bi bi-file-earmark-text"></i> Laporan Penjualan</h1>

    <!-- FILTER -->
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-funnel"></i> Filter Data</div>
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
                    <button name="filter" class="btn btn-primary w-100">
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
        <div class="col-md-6">
            <div class="widget-card widget-success">
                <h6><i class="bi bi-cash-coin"></i> Total Omset</h6>
                <div class="value">Rp <?= number_format($sum['omset'], 0, ',', '.') ?></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="widget-card widget-info">
                <h6><i class="bi bi-receipt"></i> Jumlah Transaksi</h6>
                <div class="value"><?= $sum['jumlah'] ?> Transaksi</div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card">
        <div class="card-header"><i class="bi bi-table"></i> Data Laporan</div>
        <div class="card-body">
            <?php if (mysqli_num_rows($data) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Total Bayar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            while ($r = mysqli_fetch_assoc($data)): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $r['tanggal'] ?></td>
                                    <td><?= $r['nama_pelanggan'] ?></td>
                                    <td><strong>Rp <?= number_format($r['total_bayar'], 0, ',', '.') ?></strong></td>
                                    <td>
                                        <a href="laporan_detail.php?id=<?= $r['id_transaksi'] ?>" class="btn btn-info btn-sm">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">Tidak ada data</div>
            <?php endif ?>
        </div>
    </div>

</div>

<?php include '../layout/footer.php'; ?>