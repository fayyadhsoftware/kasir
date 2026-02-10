<?php
$title = "Tambah Produk - Admin";
include '../config/database.php';
include '../config/auth_admin.php';
include '../layout/header.php';
include '../layout/navbar.php';

// Handle form submission
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    
    // Insert ke database
    $query = "INSERT INTO produk (nama_produk, harga_jual, stok, created_at) VALUES ('$nama', '$harga', '$stok', NOW())";
    
    if(mysqli_query($koneksi, $query)) {
        echo "<script>alert('Produk berhasil ditambahkan'); location='produk.php';</script>";
    } else {
        $error = "Error: " . mysqli_error($koneksi);
    }
}
?>

<div class="container-fluid content-wrapper">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="page-title">
                <i class="bi bi-plus-circle"></i> Tambah Produk Baru
            </h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-form-check"></i> Form Input Produk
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
                            <input type="text" class="form-control" id="nama" name="nama" required placeholder="Masukkan nama produk">
                            <div class="invalid-feedback">Nama produk harus diisi</div>
                        </div>

                        <div class="mb-3">
                            <label for="harga" class="form-label">
                                <i class="bi bi-cash-coin"></i> Harga Jual (Rp)
                            </label>
                            <input type="number" class="form-control" id="harga" name="harga" required placeholder="Masukkan harga jual" min="0">
                            <div class="invalid-feedback">Harga jual harus diisi</div>
                        </div>

                        <div class="mb-3">
                            <label for="stok" class="form-label">
                                <i class="bi bi-boxes"></i> Stok Awal
                            </label>
                            <input type="number" class="form-control" id="stok" name="stok" required placeholder="Masukkan stok awal" min="0">
                            <div class="invalid-feedback">Stok awal harus diisi</div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex">
                            <button type="submit" name="simpan" class="btn btn-primary flex-md-fill">
                                <i class="bi bi-check-circle"></i> Simpan Produk
                            </button>
                            <a href="produk.php" class="btn btn-secondary flex-md-fill">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-info-circle"></i> Informasi
                </div>
                <div class="card-body">
                    <h6>Petunjuk Pengisian Form:</h6>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-check-circle text-success"></i> <strong>Nama Produk:</strong> Nama unik untuk mengidentifikasi produk</li>
                        <li><i class="bi bi-check-circle text-success"></i> <strong>Harga Jual:</strong> Harga yang akan dijual ke pelanggan</li>
                        <li><i class="bi bi-check-circle text-success"></i> <strong>Stok Awal:</strong> Jumlah unit produk saat pertama kali ditambahkan</li>
                    </ul>
                    <hr>
                    <h6>Catatan Penting:</h6>
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-lightbulb"></i> Pastikan semua data terisi dengan benar sebelum menyimpan produk.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Form validation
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