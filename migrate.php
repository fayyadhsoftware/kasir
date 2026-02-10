<?php
// Skrip migrasi sederhana untuk memastikan tabel/kolom yang dibutuhkan ada
require_once 'config/database.php';

header('Content-Type: text/html; charset=utf-8');

echo "<h2>Migrasi — Memperbaiki struktur database</h2>\n";

// Pastikan database ada
global $db, $koneksi;
if (!mysqli_select_db($koneksi, $db)) {
    $create_db_sql = "CREATE DATABASE IF NOT EXISTS `" . mysqli_real_escape_string($koneksi, $db) . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if (!mysqli_query($koneksi, $create_db_sql)) {
        die("Gagal membuat database: " . mysqli_error($koneksi));
    }
    mysqli_select_db($koneksi, $db);
    echo "Database <strong>$db</strong> dibuat dan dipilih.<br>\n";
} else {
    echo "Database <strong>$db</strong> sudah ada dan dipilih.<br>\n";
}

// Buat tabel jika belum ada (aman dijalankan berkali-kali)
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
    if (mysqli_query($koneksi, $q)) {
        echo "Query berhasil: CREATE TABLE (sudah ada atau berhasil dibuat).<br>\n";
    } else {
        echo "Gagal menjalankan query CREATE: " . mysqli_error($koneksi) . "<br>\n";
    }
}

// Fungsi pembantu untuk memeriksa keberadaan kolom
function column_exists($koneksi, $table, $column)
{
    $res = mysqli_query($koneksi, "SHOW COLUMNS FROM `$table` LIKE '" . mysqli_real_escape_string($koneksi, $column) . "'");
    if (!$res)
        return false;
    return mysqli_num_rows($res) > 0;
}

// Pastikan kolom transaksi.total_bayar ada
if (!column_exists($koneksi, 'transaksi', 'total_bayar')) {
    // Jika kolom jam_transaksi belum ada, tambahkan terlebih dahulu
    if (!column_exists($koneksi, 'transaksi', 'jam_transaksi')) {
        $add_jam = "ALTER TABLE transaksi ADD COLUMN jam_transaksi TIME NOT NULL DEFAULT '00:00:00'";
        if (mysqli_query($koneksi, $add_jam)) {
            echo "Kolom <strong>transaksi.jam_transaksi</strong> berhasil ditambahkan.<br>\n";
        } else {
            echo "Gagal menambahkan kolom jam_transaksi: " . mysqli_error($koneksi) . "<br>\n";
        }
    }

    // Tambahkan total_bayar tanpa menentukan posisi kolom (lebih aman)
    $alter = "ALTER TABLE transaksi ADD COLUMN total_bayar DECIMAL(12,2) NOT NULL DEFAULT 0";
    if (mysqli_query($koneksi, $alter)) {
        echo "Kolom <strong>transaksi.total_bayar</strong> berhasil ditambahkan.<br>\n";
    } else {
        echo "Gagal menambahkan kolom total_bayar: " . mysqli_error($koneksi) . "<br>\n";
    }
} else {
    echo "Kolom <strong>transaksi.total_bayar</strong> sudah ada.<br>\n";
}

// Masukkan akun default jika tabel user masih kosong
$res = mysqli_query($koneksi, "SELECT COUNT(*) as c FROM user");
$count = ($res) ? mysqli_fetch_assoc($res)['c'] : 0;
if ($count == 0) {
    $admin_hash = password_hash('admin', PASSWORD_BCRYPT);
    $petugas_hash = password_hash('petugas', PASSWORD_BCRYPT);
    $ins = "INSERT INTO user (username, password, role) VALUES
        ('admin', '" . mysqli_real_escape_string($koneksi, $admin_hash) . "', 'admin'),
        ('petugas1', '" . mysqli_real_escape_string($koneksi, $petugas_hash) . "', 'petugas')";
    if (mysqli_query($koneksi, $ins)) {
        echo "Akun default berhasil ditambahkan.<br>\n";
    } else {
        echo "Gagal menambahkan akun default: " . mysqli_error($koneksi) . "<br>\n";
    }
} else {
    echo "Tabel <strong>user</strong> sudah berisi data ($count baris).<br>\n";
}

echo "<hr>Migrasi selesai. Silakan kembali ke <a href='index.php'>Login</a>.";

?>