<?php
session_start();

/* ==========================
   RESET CART
========================== */
if (isset($_GET['reset']) && $_GET['reset'] === 'true') {
    unset($_SESSION['cart']);
    header("Location: penjualan.php");
    exit;
}

/* ==========================
   INCLUDE
========================== */
$title = "Penjualan - Petugas";
include '../config/database.php';
include '../config/auth_petugas.php';
include '../layout/header.php';
include '../layout/navbar.php';

/* ==========================
   INIT CART
========================== */
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* ==========================
   AMBIL PRODUK
========================== */
$produk = mysqli_query($koneksi, "
    SELECT id_produk, nama_produk, harga_jual, stok
    FROM produk
    WHERE stok > 0
    ORDER BY nama_produk ASC
");

/* ==========================
   HITUNG TOTAL
========================== */
$total = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['harga'] * $item['jumlah'];
    }
}
?>

<div class="container-fluid content-wrapper">
    <h1 class="page-title mb-3">
        <i class="bi bi-bag-check"></i> Penjualan / Kasir
    </h1>

    <div class="row" style="height: calc(100vh - 300px);">

        <!-- PRODUK -->
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-box-seam"></i> Pilih Produk
                </div>
                <div class="card-body overflow-auto">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($produk)): ?>
                                <tr>
                                    <td><strong><?= $row['nama_produk']; ?></strong></td>
                                    <td>Rp <?= number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                                    <td>
                                        <span class="badge bg-<?= ($row['stok'] <= 5) ? 'warning' : 'success'; ?>">
                                            <?= $row['stok']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <form method="POST" action="tambah_cart.php">
                                            <input type="hidden" name="id_produk" value="<?= $row['id_produk']; ?>">
                                            <input type="hidden" name="nama_produk" value="<?= $row['nama_produk']; ?>">
                                            <input type="hidden" name="harga" value="<?= $row['harga_jual']; ?>">
                                            <input type="hidden" name="stok" value="<?= $row['stok']; ?>">
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="bi bi-plus-circle"></i> Tambah
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- KERANJANG -->
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-cart-check"></i> Keranjang
                </div>
                <div class="card-body overflow-auto">
                    <form method="POST" action="proses_transaksi.php">

                        <div class="mb-3">
                            <label class="form-label">Nama Pelanggan</label>
                            <input type="text" name="pelanggan" class="form-control" required>
                        </div>

                        <table class="table table-sm">
                            <tbody>
                                <?php if (!empty($_SESSION['cart'])): ?>
                                    <?php foreach ($_SESSION['cart'] as $item): ?>
                                        <tr>
                                            <td><?= $item['nama']; ?></td>
                                            <td><?= $item['jumlah']; ?></td>
                                            <td>
                                                Rp <?= number_format($item['harga'] * $item['jumlah'], 0, ',', '.'); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">
                                            Keranjang kosong
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>

                        <h4 class="text-success">
                            Total: Rp <?= number_format($total, 0, ',', '.'); ?>
                        </h4>

                        <div class="mb-3">
                            <label class="form-label">Uang Bayar</label>
                            <input type="number" id="bayar" name="bayar" class="form-control form-control-lg"
                                min="<?= $total ?>" oninput="hitungKembalian()" required>
                        </div>

                        <div class="mb-3 bg-light p-2 rounded">
                            <small>Kembalian:</small>
                            <h5 id="kembalian">Rp 0</h5>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary" <?= empty($_SESSION['cart']) ? 'disabled' : ''; ?>>
                                Konfirmasi Pembayaran
                            </button>

                            <a href="penjualan.php?reset=true"
                                class="btn btn-secondary <?= empty($_SESSION['cart']) ? 'disabled' : '' ?>"
                                onclick="return confirm('Yakin reset keranjang?')">
                                Reset
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    function hitungKembalian() {
        const total = <?= $total ?>;
        const bayar = parseInt(document.getElementById('bayar').value) || 0;
        const kembalian = bayar - total;
        document.getElementById('kembalian').innerText =
            'Rp ' + Math.max(0, kembalian).toLocaleString('id-ID');
    }
</script>

<?php include '../layout/footer.php'; ?>