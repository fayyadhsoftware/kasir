<?php
$title = "Edit Produk - Admin";
include '../config/database.php';
include '../config/auth_admin.php';
include '../layout/header.php';
include '../layout/navbar.php';

// Get product data
$id = $_GET['id'];
$p = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id'"));

// Handle form submission
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    
    $query = "UPDATE produk SET nama_produk='$nama', harga_jual='$harga', stok='$stok' WHERE id_produk='$id'";
    
    if(mysqli_query($koneksi, $query)) {
        echo "<script>alert('Produk berhasil diubah'); location='produk.php';</script>";
    } else {
        $error = "Error: " . mysqli_error($koneksi);
    }
}
?>

<div class="container-fluid content-wrapper">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="page-title">
                <i class="bi bi-pencil-square"></i> Edit Produk
            </h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-form-check"></i> Form Edit Produk
                </div>
                <div class="card-body">
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-circle"></i> <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="needs-validation">
                        <div class="mb-3">
                            <label for="nama" class="form-label">
                                <i class="bi bi-box-seam"></i> Nama Produk
                            </label>
                            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $p['nama_produk']; ?>" required>
                            <div class="invalid-feedback">Nama produk harus diisi</div>
                        </div>

                        <div class="mb-3">
                            <label for="harga" class="form-label">
                                <i class="bi bi-cash-coin"></i> Harga Jual (Rp)
                            </label>
                            <input type="number" class="form-control" id="harga" name="harga" value="<?php echo $p['harga_jual']; ?>" required min="0">
                            <div class="invalid-feedback">Harga jual harus diisi</div>
                        </div>

                        <div class="mb-3">
                            <label for="stok" class="form-label">
                                <i class="bi bi-boxes"></i> Stok Barang
                            </label>
                            <input type="number" class="form-control" id="stok" name="stok" value="<?php echo $p['stok']; ?>" required min="0">
                            <div class="invalid-feedback">Stok harus diisi</div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex">
                            <button type="submit" name="update" class="btn btn-primary flex-md-fill">
                                <i class="bi bi-check-circle"></i> Simpan Perubahan
                            </button>
                            <a href="produk.php" class="btn btn-secondary flex-md-fill">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-info-circle"></i> Informasi Produk
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-4">ID Produk:</dt>
                        <dd class="col-sm-8"><strong><?php echo $p['id_produk']; ?></strong></dd>
                        
                        <dt class="col-sm-4">Nilai Aset:</dt>
                        <dd class="col-sm-8">
                            <strong>Rp <?php echo number_format($p['harga_jual'] * $p['stok'], 0, ',', '.'); ?></strong>
                        </dd>
                    </dl>
                    <hr>
                    <h6>Petunjuk:</h6>
                    <ul class="list-unstyled small">
                        <li><i class="bi bi-check-circle text-success"></i> Ubah nama produk jika diperlukan</li>
                        <li><i class="bi bi-check-circle text-success"></i> Update harga jual sesuai dengan perubahan harga</li>
                        <li><i class="bi bi-check-circle text-success"></i> Sesuaikan stok dengan kondisi fisik</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        'use strict';
        window.addEventListener('load', function () {
            const forms = document.querySelectorAll('.needs-validation');
            Array.prototype.slice.call(forms).forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    }());
</script>

<?php include '../layout/footer.php'; ?>