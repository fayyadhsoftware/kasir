<?php
$title = "Edit Data User";
include '../config/database.php';
include '../config/auth_admin.php';
include '../layout/header.php';
include '../layout/navbar.php';

$id = $_GET['id'];
$user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM user WHERE id_user='$id'"));

// Handle form submission
if (isset($_POST['update'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $role = $_POST['role'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $query = "UPDATE user SET username='$username', role='$role', password='$hash' WHERE id_user='$id'";
    } else {
        $query = "UPDATE user SET username='$username', role='$role' WHERE id_user='$id'";
    }

    if(mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data user berhasil diperbarui'); location='registrasi.php';</script>";
    } else {
        $error = "Error: " . mysqli_error($koneksi);
    }
}
?>

<div class="container-fluid content-wrapper">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="page-title">
                <i class="bi bi-pencil-square"></i> Edit Data User
            </h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-form-check"></i> Form Edit User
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
                            <input type="text" class="form-control" id="username" name="username" value="<?php echo $user['username']; ?>" required>
                            <div class="invalid-feedback">Username harus diisi</div>
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">
                                <i class="bi bi-shield-check"></i> Role Akses
                            </label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="admin" <?php echo ($user['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                                <option value="petugas" <?php echo ($user['role'] === 'petugas') ? 'selected' : ''; ?>>Petugas</option>
                            </select>
                            <div class="invalid-feedback">Role harus dipilih</div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">
                                <i class="bi bi-key"></i> Ganti Password
                            </label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password baru">
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i> Kosongkan jika tidak ingin diganti
                            </small>
                        </div>

                        <div class="d-grid gap-2 d-md-flex">
                            <button type="submit" name="update" class="btn btn-primary flex-md-fill">
                                <i class="bi bi-check-circle"></i> Simpan Perubahan
                            </button>
                            <a href="registrasi.php" class="btn btn-secondary flex-md-fill">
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
                    <i class="bi bi-info-circle"></i> Informasi User
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-5">ID User:</dt>
                        <dd class="col-sm-7"><strong><?php echo $user['id_user']; ?></strong></dd>
                        
                        <dt class="col-sm-5">Role Aktif:</dt>
                        <dd class="col-sm-7">
                            <span class="badge bg-<?php echo ($user['role'] === 'admin') ? 'danger' : 'primary'; ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </dd>
                    </dl>
                    <hr>
                    <h6>Petunjuk Pengubahan Password:</h6>
                    <ul class="list-unstyled small">
                        <li><i class="bi bi-check-circle text-success"></i> Gunakan kombinasi huruf besar, kecil, dan angka</li>
                        <li><i class="bi bi-check-circle text-success"></i> Minimal 6 karakter untuk keamanan</li>
                        <li><i class="bi bi-check-circle text-success"></i> Jangan gunakan password yang mudah ditebak</li>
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
