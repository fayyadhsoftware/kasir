<?php
session_start();
include 'config/database.php';

if (!isset($_POST['username']) || !isset($_POST['password'])) {
    header("Location: index.php?error=1");
    exit;
}

// If the application database isn't selected yet, redirect to installer
if (!isset($db) || !mysqli_select_db($koneksi, $db)) {
    header("Location: setup.php?error=db_missing");
    exit;
}

// Check if `user` table exists before querying to avoid uncaught mysqli exceptions
try {
    $check_table = mysqli_query($koneksi, "SHOW TABLES LIKE 'user'");
} catch (mysqli_sql_exception $e) {
    header("Location: setup.php?error=db_missing");
    exit;
}

if (!$check_table || mysqli_num_rows($check_table) == 0) {
    header("Location: setup.php?error=table_missing");
    exit;
}

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = $_POST['password'];

// Query to get user from database
$query = mysqli_query($koneksi, "SELECT id_user, username, password, role FROM user WHERE username='$username'");

if (!$query) {
    header("Location: index.php?error=2");
    exit;
}

$user = mysqli_fetch_assoc($query);

// Verify password
if ($user && password_verify($password, $user['password'])) {
    // Login successful
    $_SESSION['login'] = true;
    $_SESSION['id_user'] = $user['id_user'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    // Redirect based on role
    if ($user['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: petugas/dashboard.php");
    }
    exit;
} else {
    // Login failed
    header("Location: index.php?error=1");
    exit;
}
?>
