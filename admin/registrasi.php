<?php
$title = "Registrasi - Manajemen User";
include '../config/database.php';
include '../config/auth_admin.php';
include '../layout/header.php';
include '../layout/navbar.php';

// Query all users
$query = "SELECT id_user, username, role FROM user ORDER BY role DESC, username ASC";
$result = mysqli_query($koneksi, $query);
?>

<div class="container-fluid content-wrapper">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="page-title mb-0">
                    <i class="bi bi-people"></i> Manajemen User
                </h1>
                <a href="user_tambah.php" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Tambah User
                </a>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card">
        <div class="card-header">
            <i class="bi bi-table"></i> Daftar User Sistem
        </div>
        <div class="card-body">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="30%">Username</th>
                                <th width="25%">Role / Hak Akses</th>
                                <th width="40%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while($row = mysqli_fetch_assoc($result)): 
                            ?>
                                <tr>
                                    <td><strong><?php echo $no++; ?></strong></td>
                                    <td>
                                        <i class="bi bi-person-circle"></i> <?php echo $row['username']; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo ($row['role'] === 'admin') ? 'danger' : 'primary'; ?>">
                                            <i class="bi bi-shield-check"></i> 
                                            <?php echo ucfirst($row['role']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="user_edit.php?id=<?php echo $row['id_user']; ?>" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i> Edit Data
                                        </a>
                                        <a href="user_hapus.php?id=<?php echo $row['id_user']; ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete('Apakah Anda yakin ingin menghapus user ini?');">
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle"></i> Belum ada user terdaftar. 
                    <a href="user_tambah.php" class="alert-link">Tambah user sekarang</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../layout/footer.php'; ?>
