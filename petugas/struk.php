<?php
date_default_timezone_set('Asia/Jakarta');

$title = "Struk Transaksi";
include '../config/database.php';
include '../config/auth_petugas.php';
include '../layout/header.php';

$id = $_GET['id'] ?? 0;

/* ================= AMBIL DATA TRANSAKSI ================= */
$t = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT * FROM transaksi 
    WHERE id_transaksi = '$id'
"));

$d = mysqli_query($koneksi, "
    SELECT * FROM detail_transaksi dt 
    JOIN produk p ON dt.id_produk = p.id_produk 
    WHERE dt.id_transaksi = '$id'
");

if (!$t) {
    echo "<script>alert('Transaksi tidak ditemukan'); location='dashboard.php';</script>";
    exit;
}

/* ================= FIX WAKTU SUPER AMAN =================
   - Tangani 0000-00-00
   - Tangani jam kosong
   - Tidak mungkin 1970
========================================================= */
$tanggal_db = $t['tanggal_transaksi'];
$jam_db = $t['jam_transaksi'];

if (
    $tanggal_db &&
    $tanggal_db !== '0000-00-00' &&
    $jam_db &&
    $jam_db !== '00:00:00'
) {
    $waktu_transaksi = $tanggal_db . ' ' . $jam_db;
} else {
    // fallback TERAKHIR (aman)
    $waktu_transaksi = date('Y-m-d H:i:s');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi - <?= $t['no_nota']; ?></title>

    <style>
        @media print {
            body {
                font-family: 'Courier New', monospace;
            }

            .no-print {
                display: none;
            }

            .struk-container {
                width: 80mm;
                margin: 0 auto;
            }
        }

        .struk-container {
            max-width: 80mm;
            margin: 20px auto;
            border: 1px solid #ddd;
            padding: 20px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
        }

        .struk-header {
            text-align: center;
            font-weight: bold;
        }

        .struk-divider {
            border-top: 1px solid #000;
            margin: 8px 0;
        }

        .struk-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }

        .struk-item-table {
            width: 100%;
            border-collapse: collapse;
        }

        .struk-item-table td {
            padding: 3px 0;
            border-bottom: 1px dotted #ddd;
        }

        .struk-total {
            font-weight: bold;
            font-size: 13px;
            margin-top: 5px;
        }

        .struk-footer {
            text-align: center;
            font-size: 11px;
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <div class="struk-container">
        <!-- Header -->
        <div class="struk-header">
            <div style="font-size:14px;">TOKO FYY</div>
            <div style="font-size:10px;">Jl. Timur 1 No. 06</div>
            <div style="font-size:10px;">Telp: 082283862675</div>
        </div>

        <div class="struk-divider"></div>

        <!-- Info Transaksi -->
        <div style="font-size:11px;">
            <div class="struk-row">
                <span>No. Nota</span>
                <span><strong><?= $t['no_nota']; ?></strong></span>
            </div>
            <div class="struk-row">
                <span>Kasir</span>
                <span><strong><?= ucfirst($_SESSION['username']); ?></strong></span>
            </div>
            <div class="struk-row">
                <span>Tanggal</span>
                <span>
                    <strong>
                        <?= date('d/m/Y H:i', strtotime($waktu_transaksi)); ?> WIB
                    </strong>
                </span>
            </div>
            <div class="struk-row">
                <span>Pelanggan</span>
                <span><strong><?= $t['nama_pelanggan']; ?></strong></span>
            </div>
        </div>

        <div class="struk-divider"></div>

        <!-- Detail Produk -->
        <table class="struk-item-table">
            <tbody>
                <?php
                $total = 0;
                while ($row = mysqli_fetch_assoc($d)):
                    $subtotal = $row['harga'] * $row['jumlah'];
                    $total += $subtotal;
                    ?>
                    <tr>
                        <td><?= $row['nama_produk']; ?></td>
                        <td align="right"><?= $row['jumlah']; ?></td>
                        <td align="right"><?= number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td align="right"><?= number_format($subtotal, 0, ',', '.'); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="struk-divider"></div>

        <!-- Total -->
        <div class="struk-total">
            <div class="struk-row">
                <span>TOTAL BAYAR</span>
                <span>Rp <?= number_format($total, 0, ',', '.'); ?></span>
            </div>
        </div>

        <!-- Footer -->
        <div class="struk-footer">
            =============================
            <br>Terima kasih 🙏<br>
            =============================
        </div>
    </div>

    <div class="no-print container mt-4 text-center">
        <button onclick="window.print()" class="btn btn-primary">Cetak</button>
        <a href="penjualan.php" class="btn btn-success">Transaksi Baru</a>
        <a href="dashboard.php" class="btn btn-secondary">Dashboard</a>
    </div>

</body>

</html>