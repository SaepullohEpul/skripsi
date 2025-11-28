<?php
require_once __DIR__ . '/../config/db.php';

// Simple script to create an admin account. Run once, then delete the file.
$username = 'admin';
$password = 'admin123'; // change after first login

$hash = password_hash($password, PASSWORD_DEFAULT);

// check exist
$stmt = mysqli_prepare($conn, 'SELECT id FROM users WHERE username = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    echo 'Admin sudah ada. Hapus file create_admin.php setelah login.';
    exit;
}

$ins = mysqli_prepare($conn, 'INSERT INTO users (username,password,role,nama,email) VALUES (?,?,?,?,?)');
$role = 'admin'; $nama = 'Administrator'; $email = 'admin@example.com';
mysqli_stmt_bind_param($ins, 'sssss', $username, $hash, $role, $nama, $email);
if (mysqli_stmt_execute($ins)) echo 'Admin berhasil dibuat. Silakan login dengan username "admin" dan password "admin123". Hapus file create_admin.php setelah login.';
else echo 'Gagal membuat admin. Error: '.mysqli_error($conn);
?>