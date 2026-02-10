 <?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
$username = isset($_SESSION['username']) ? $_SESSION['username'] : '';
?>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <i class="bi bi-shop"></i> TOKO FYY 
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if($role === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page === 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page === 'penjualan.php') ? 'active' : ''; ?>" href="penjualan.php">
                            <i class="bi bi-receipt"></i> Penjualan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page === 'produk.php') ? 'active' : ''; ?>" href="produk.php">
                            <i class="bi bi-box-seam"></i> Data Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page === 'registrasi.php') ? 'active' : ''; ?>" href="registrasi.php">
                            <i class="bi bi-people"></i> Registrasi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page === 'laporan.php') ? 'active' : ''; ?>" href="laporan.php">
                            <i class="bi bi-file-earmark-text"></i> Laporan
                        </a>
                    </li>
                <?php elseif($role === 'petugas'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page === 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page === 'penjualan.php') ? 'active' : ''; ?>" href="penjualan.php">
                            <i class="bi bi-bag-check"></i> Penjualan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page === 'produk.php') ? 'active' : ''; ?>" href="produk.php">
                            <i class="bi bi-box-seam"></i> Cek Stok
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page === 'laporan.php') ? 'active' : ''; ?>" href="laporan.php">
                            <i class="bi bi-file-earmark-text"></i> Laporan
                        </a>
                    </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link" href="../logout.php">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>