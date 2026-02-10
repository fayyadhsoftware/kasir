<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "new_kasir"; // ← NAMA DATABASE KAMU

// Connect to MySQL server
$koneksi = mysqli_connect($host, $user, $pass);

if (!$koneksi) {
    die("Koneksi MySQL gagal: " . mysqli_connect_error());
}

// Ensure database exists and select it. If missing, create it and run migrations automatically.
if (!mysqli_select_db($koneksi, $db)) {
    $create_db_sql = "CREATE DATABASE IF NOT EXISTS `" . mysqli_real_escape_string($koneksi, $db) . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if (!mysqli_query($koneksi, $create_db_sql)) {
        die("Gagal membuat database: " . mysqli_error($koneksi));
    }
    mysqli_select_db($koneksi, $db);
}

// --- Automatic migration: create tables/columns and default users if missing ---
$create_queries = [
    // Tabel user
    "CREATE TABLE IF NOT EXISTS user (
        id_user INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin','petugas') NOT NULL DEFAULT 'petugas',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    // Tabel produk
    "CREATE TABLE IF NOT EXISTS produk (
        id_produk INT PRIMARY KEY AUTO_INCREMENT,
        nama_produk VARCHAR(100) NOT NULL,
        harga_jual DECIMAL(10,2) NOT NULL,
        stok INT NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    // Tabel transaksi
    "CREATE TABLE IF NOT EXISTS transaksi (
        id_transaksi INT PRIMARY KEY AUTO_INCREMENT,
        no_nota VARCHAR(50) NOT NULL UNIQUE,
        nama_pelanggan VARCHAR(100) NOT NULL,
        tanggal_transaksi DATE NOT NULL,
        jam_transaksi TIME NOT NULL,
        total_bayar DECIMAL(12,2) NOT NULL,
        id_user INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    // Tabel detail transaksi
    "CREATE TABLE IF NOT EXISTS detail_transaksi (
        id_detail INT PRIMARY KEY AUTO_INCREMENT,
        id_transaksi INT NOT NULL,
        id_produk INT NOT NULL,
        harga DECIMAL(10,2) NOT NULL,
        jumlah INT NOT NULL,
        subtotal DECIMAL(12,2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi) ON DELETE CASCADE,
        FOREIGN KEY (id_produk) REFERENCES produk(id_produk) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
];

foreach ($create_queries as $q) {
    @mysqli_query($koneksi, $q);
}

// Helper to check column existence
function column_exists_db($koneksi, $table, $column)
{
    $res = @mysqli_query($koneksi, "SHOW COLUMNS FROM `" . mysqli_real_escape_string($koneksi, $table) . "` LIKE '" . mysqli_real_escape_string($koneksi, $column) . "'");
    if (!$res) return false;
    return mysqli_num_rows($res) > 0;
}

// Ensure jam_transaksi exists
if (!column_exists_db($koneksi, 'transaksi', 'jam_transaksi')) {
    @mysqli_query($koneksi, "ALTER TABLE transaksi ADD COLUMN jam_transaksi TIME NOT NULL DEFAULT '00:00:00'");
}

// Ensure total_bayar exists
if (!column_exists_db($koneksi, 'transaksi', 'total_bayar')) {
    @mysqli_query($koneksi, "ALTER TABLE transaksi ADD COLUMN total_bayar DECIMAL(12,2) NOT NULL DEFAULT 0");
}

// Insert default users if user table empty
$res = @mysqli_query($koneksi, "SELECT COUNT(*) as c FROM user");
$count = ($res) ? mysqli_fetch_assoc($res)['c'] : 0;
if ($count == 0) {
    $admin_hash = password_hash('admin', PASSWORD_BCRYPT);
    $petugas_hash = password_hash('petugas', PASSWORD_BCRYPT);
    $ins = "INSERT IGNORE INTO user (username, password, role) VALUES
        ('admin', '" . mysqli_real_escape_string($koneksi, $admin_hash) . "', 'admin'),
        ('petugas1', '" . mysqli_real_escape_string($koneksi, $petugas_hash) . "', 'petugas')";
    @mysqli_query($koneksi, $ins);
}

// --- End automatic migration ---
