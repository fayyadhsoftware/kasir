<?php
$title = "Dashboard Petugas";
include '../config/database.php';
include '../config/auth_petugas.php';
include '../layout/header.php';
include '../layout/navbar.php';

$nama_petugas = $_SESSION['username'] ?? 'Petugas';
$id_user = $_SESSION['id_user'];
$today = date('Y-m-d');

/* ================= TOTAL PENJUALAN HARI INI ================= */
$q_total = mysqli_query($koneksi, "
    SELECT COALESCE(SUM(total_bayar),0) AS total
    FROM transaksi
    WHERE DATE(created_at) = '$today'
      AND id_user = '$id_user'
");
$total_penjualan = mysqli_fetch_assoc($q_total)['total'];

/* ================= TRANSAKSI TERAKHIR ================= */
$transaksi_hari_ini = [];
$q_transaksi = mysqli_query($koneksi, "
    SELECT id_transaksi, nama_pelanggan, total_bayar, created_at
    FROM transaksi
    WHERE DATE(created_at) = '$today'
      AND id_user = '$id_user'
    ORDER BY created_at DESC
    LIMIT 10
");

while ($row = mysqli_fetch_assoc($q_transaksi)) {
    $transaksi_hari_ini[] = $row;
}
?>

<div class="container-fluid content-wrapper">

    <!-- Greeting -->
    <div class="card mb-4 text-white" style="background:linear-gradient(135deg,#667eea,#764ba2)">
        <div class="card-body">
            <h3>Selamat bekerja, <?= ucfirst($nama_petugas) ?> 👋</h3>
            <p class="mb-0">
                Tetap semangat melayani pelanggan dan pantau stok secara berkala.
            </p>
        </div>
    </div>

    <!-- Summary -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">
                    <h6>Transaksi Saya Hari Ini</h6>
                    <h3><?= count($transaksi_hari_ini) ?> Transaksi</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">
                    <h6>Total Penjualan Hari Ini</h6>
                    <h3 class="text-success">
                        Rp <?= number_format($total_penjualan, 0, ',', '.') ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaksi Terakhir -->
    <div class="card">
        <div class="card-header">Transaksi Terakhir</div>
        <div class="card-body">
            <?php if (!empty($transaksi_hari_ini)): ?>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transaksi_hari_ini as $t): ?>
                            <tr>
                                <td><?= date('H:i', strtotime($t['created_at'])) ?></td>
                                <td><?= $t['nama_pelanggan'] ?></td>
                                <td>Rp <?= number_format($t['total_bayar'], 0, ',', '.') ?></td>
                                <td>
                                    <a href="struk.php?id=<?= $t['id_transaksi'] ?>" class="btn btn-sm btn-primary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-info">
                    Belum ada transaksi hari ini.
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php include '../layout/footer.php'; ?>