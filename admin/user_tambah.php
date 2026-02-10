<?php
$title = "Tambah User - Admin";
include '../config/database.php';
include '../config/auth_admin.php';
include '../layout/header.php';
include '../layout/navbar.php';

// Handle form submission
if (isset($_POST['simpan'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    
    // Check if username already exists
    $check = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$username'"));
    
    if($check > 0) {
        $error = "Username sudah digunakan!";
    } else {
        $query = "INSERT INTO user (username, password, role) VALUES ('$username', '$password', '$role')";
        
        if(mysqli_query($koneksi, $query)) {
            echo "<script>alert('User berhasil ditambahkan'); location='registrasi.php';</script>";
        } else {
            $error = "Error: " . mysqli_error($koneksi);
        }
    }
}
?>

<div class="container-fluid content-wrapper">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="page-title">
                <i class="bi bi-person-plus"></i> Tambah User Baru
            </h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-form-check"></i> Form Input User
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
                            <label for="username" class="form-label">
                                <i class="bi bi-person"></i> Username
                            </label>
                            <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required>
                            <small class="text-muted">Gunakan nama unik tanpa spasi</small>
                            <div class="invalid-feedback">Username harus diisi</div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">
                                <i class="bi bi-key"></i> Password
                            </label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                            <small class="text-muted">Minimal 6 karakter</small>
                            <div class="invalid-feedback">Password harus diisi</div>
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">
                                <i class="bi bi-shield-check"></i> Role / Hak Akses
                            </label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="admin">Admin - Akses Penuh Sistem</option>
                                <option value="petugas">Petugas - Akses Kasir/Penjualan</option>
                            </select>
                            <div class="invalid-feedback">Role harus dipilih</div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex">
                            <button type="submit" name="simpan" class="btn btn-primary flex-md-fill">
                                <i class="bi bi-check-circle"></i> Simpan User
                            </button>
                            <a href="registrasi.php" class="btn btn-secondary flex-md-fill">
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
                    <h6>Petunjuk Pembuatan User:</h6>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-check-circle text-success"></i> <strong>Username:</strong> Identitas unik untuk login</li>
                        <li><i class="bi bi-check-circle text-success"></i> <strong>Password:</strong> Minimal 6 karakter untuk keamanan</li>
                        <li><i class="bi bi-check-circle text-success"></i> <strong>Role:</strong> Tentukan hak akses user</li>
                    </ul>
                    
                    <hr>
                    
                    <h6>Penjelasan Role:</h6>
                    <div class="badge bg-danger me-2">Admin</div> Dapat mengelola seluruh sistem
                    <div class="badge bg-primary mt-2">Petugas</div> Hanya dapat melakukan penjualan/transaksi
                    
                    <hr>
                    
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-exclamation-triangle"></i> Pastikan data benar sebelum menyimpan!
                    </div>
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
</body>

</html>