<?php
require_once __DIR__ . '/../config/db.php';
session_start();

if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'peserta') {
    header('Location: login.php'); 
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// Jika bukan metode POST atau file tidak diupload
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['file'])) {
    header('Location: dashboard.php?status=error');
    exit;
}

$jenis = $_POST['jenis'] ?? '';
$allowed = ['foto_3x4','kk','ijazah','akta','kartu_sosial'];

// Validasi jenis dokumen
if (!in_array($jenis, $allowed)) {
    header('Location: dashboard.php?status=error&reason=invalid');
    exit;
}

$uploaddir = __DIR__ . '/uploads/';
if (!is_dir($uploaddir)) mkdir($uploaddir, 0755, true);

$file = $_FILES['file'];

// Jika error upload
if ($file['error'] !== UPLOAD_ERR_OK) {
    header('Location: dashboard.php?status=error');
    exit;
}

// Validasi ukuran (maks 2MB)
if ($file['size'] > 2 * 1024 * 1024) {
    header('Location: dashboard.php?status=error&reason=size');
    exit;
}

// Validasi ekstensi
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowed_ext = ['jpg', 'jpeg', 'png', 'pdf'];
if (!in_array($ext, $allowed_ext)) {
    header('Location: dashboard.php?status=error&reason=ext');
    exit;
}

// Simpan file
$filename = $user_id . '_' . $jenis . '_' . time() . '.' . $ext;
$dest = $uploaddir . $filename;

if (!move_uploaded_file($file['tmp_name'], $dest)) {
    header('Location: dashboard.php?status=error');
    exit;
}

// Cek apakah jenis dokumen sudah pernah diupload
$stmt = mysqli_prepare($conn, 'SELECT id FROM uploads WHERE user_id = ? AND jenis = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'is', $user_id, $jenis);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    mysqli_stmt_bind_result($stmt, $upload_id);
    mysqli_stmt_fetch($stmt);
    $update = mysqli_prepare($conn, 'UPDATE uploads SET filename = ?, uploaded_at = NOW() WHERE id = ?');
    mysqli_stmt_bind_param($update, 'si', $filename, $upload_id);
    mysqli_stmt_execute($update);
    mysqli_stmt_close($update);
} else {
    $insert = mysqli_prepare($conn, 'INSERT INTO uploads (user_id, jenis, filename, uploaded_at) VALUES (?, ?, ?, NOW())');
    mysqli_stmt_bind_param($insert, 'iss', $user_id, $jenis, $filename);
    mysqli_stmt_execute($insert);
    mysqli_stmt_close($insert);
}

mysqli_stmt_close($stmt);

// Redirect dengan notifikasi sukses
header('Location: dashboard.php?status=success');
exit;
?>
