<?php
require_once __DIR__ . '/../config/db.php'; // pastikan path sesuai
session_start();

if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'peserta') {
    header('Location: login.php');
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// Ambil data dari form
$alamat = trim($_POST['alamat'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$tgl_lahir = trim($_POST['tgl_lahir'] ?? '');
$jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
$asal_sekolah = trim($_POST['asal_sekolah'] ?? '');
$nama_ortu = trim($_POST['nama_ortu'] ?? '');

// Cek apakah biodata sudah ada
$check = mysqli_prepare($conn, "SELECT id FROM biodata WHERE user_id = ? LIMIT 1");
mysqli_stmt_bind_param($check, 'i', $user_id);
mysqli_stmt_execute($check);
mysqli_stmt_store_result($check);

if (mysqli_stmt_num_rows($check) > 0) {
    // Update biodata
    $stmt = mysqli_prepare($conn, "UPDATE biodata SET alamat=?, no_hp=?, tgl_lahir=?, jenis_kelamin=?, asal_sekolah=?, nama_ortu=? WHERE user_id=?");
    mysqli_stmt_bind_param($stmt, 'ssssssi', $alamat, $no_hp, $tgl_lahir, $jenis_kelamin, $asal_sekolah, $nama_ortu, $user_id);
} else {
    // Insert biodata baru
    $stmt = mysqli_prepare($conn, "INSERT INTO biodata (user_id, alamat, no_hp, tgl_lahir, jenis_kelamin, asal_sekolah, nama_ortu) VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'issssss', $user_id, $alamat, $no_hp, $tgl_lahir, $jenis_kelamin, $asal_sekolah, $nama_ortu);
}

mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
mysqli_stmt_close($check);

// Kembali ke dashboard
header('Location: dashboard.php?success=1');
exit;

?>
