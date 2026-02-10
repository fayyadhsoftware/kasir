<?php
$title = "Penjualan - Admin";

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
   DETEKSI STRUKTUR TABEL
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
   SELECT FIELD DINAMIS
   (jam diambil dari DATETIME)
============================= */
$select_date = $date_col ? "t.$date_col" : "NULL";

$total_expr = $has_total
    ? "t.total_bayar"
    : "(SELECT COALESCE(SUM(d.subtotal),0)
        FROM detail_transaksi d
        WHERE d.id_transaksi = t.id_transaksi)";

/* =============================
   QUERY UTAMA
============================= */
$query = "
    SELECT 
        t.id_transaksi,
        t.no_nota,
        $select_date AS tanggal_transaksi,
        t.nama_pelanggan,
        $total_expr AS total_bayar
    FROM transaksi t
";

if (isset($_GET['filter']) && $date_col) {
    $query .= " WHERE DATE($select_date) BETWEEN '$mulai' AND '$sampai'";
}

$query .= $date_col
    ? " ORDER BY $select_date DESC"
    : " ORDER BY t.id_transaksi DESC";

$result = mysqli_query($koneksi, $query);
?>

<div class="container-fluid content-wrapper">

    <h4 class="mb-4">
        <i class="bi bi-receipt"></i> Riwayat Transaksi
    </h4>

    <!-- FILTER -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Mulai Tanggal</label>
                    <input type="date" name="mulai" class="form-control" value="<?= $mulai ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="sampai" class="form-control" value="<?= $sampai ?>">
                </div>
                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button class="btn btn-primary w-100" name="filter">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="penjualan.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card">
        <div class="card-body table-responsive">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No. Nota</th>
                            <th>Tanggal & Waktu</th>
                            <th>Nama Pelanggan</th>
                            <th>Total Bayar</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td>
                                    <span class="badge bg-secondary">
                                        <?= $row['no_nota'] ?>
                                    </span>
                                </td>
                                <td>
                                    <!-- ✅ TANGGAL + JAM DARI DATETIME -->
                                    <?= date('d/m/Y H:i:s', strtotime($row['tanggal_transaksi'])) ?>
                                </td>
                                <td><?= strtoupper($row['nama_pelanggan']) ?></td>
                                <td class="fw-bold text-primary">
                                    Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?>
                                </td>
                                <td>
                                    <!-- LIHAT DETAIL -->
                                    <button class="btn btn-info btn-sm" onclick="toggleDetail(<?= $row['id_transaksi'] ?>)">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    <!-- HAPUS -->
                                    <a href="hapus_penjualan.php?id=<?= $row['id_transaksi'] ?>"
                                        onclick="return confirm('Yakin ingin menghapus transaksi ini?')"
                                        class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>

                            <!-- DETAIL TRANSAKSI -->
                            <tr id="detail-<?= $row['id_transaksi'] ?>" style="display:none;">
                                <td colspan="5">
                                    <table class="table table-sm mb-0">
                                        <thead class="table-secondary">
                                            <tr>
                                                <th>Produk</th>
                                                <th>Harga</th>
                                                <th>Jumlah</th>
                                                <th>Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $dq = mysqli_query($koneksi, "
                                                SELECT p.nama_produk, d.harga, d.jumlah, d.subtotal
                                                FROM detail_transaksi d
                                                JOIN produk p ON d.id_produk = p.id_produk
                                                WHERE d.id_transaksi = '{$row['id_transaksi']}'
                                            ");
                                            while ($d = mysqli_fetch_assoc($dq)):
                                                ?>
                                                <tr>
                                                    <td><?= $d['nama_produk'] ?></td>
                                                    <td>Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                                                    <td><?= $d['jumlah'] ?></td>
                                                    <td>Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
                                                </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-info">Tidak ada data transaksi</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function toggleDetail(id) {
        const row = document.getElementById('detail-' + id);
        row.style.display = (row.style.display === 'none' || row.style.display === '')
            ? 'table-row'
            : 'none';
    }
</script>

<?php include '../layout/footer.php'; ?>