<?php
require_once __DIR__ . '/../config/db.php';
session_start();

// Pastikan admin login
if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: admin_login.php');
    exit;
}

// Ambil ID peserta dari parameter GET
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data dari tabel users
$stmt = mysqli_prepare($conn, 'SELECT nama, username, email, tingkat, created_at FROM users WHERE id = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
mysqli_stmt_bind_result($stmt, $nama, $username, $email, $tingkat, $created_at);
mysqli_stmt_fetch($stmt);

// Jika tidak ditemukan
if (mysqli_stmt_num_rows($stmt) === 0) {
    echo "<h3>Data pendaftar tidak ditemukan.</h3>";
    echo '<p><a href="admin_dashboard.php">Kembali</a></p>';
    exit;
}
mysqli_stmt_close($stmt);

// Ambil biodata peserta
$stmt2 = mysqli_prepare($conn, 'SELECT alamat, no_hp, tgl_lahir, jenis_kelamin, asal_sekolah, nama_ortu FROM biodata WHERE user_id = ? LIMIT 1');
mysqli_stmt_bind_param($stmt2, 'i', $id);
mysqli_stmt_execute($stmt2);
mysqli_stmt_bind_result($stmt2, $alamat, $no_hp, $tgl_lahir, $jenis_kelamin, $asal_sekolah, $nama_ortu);
mysqli_stmt_fetch($stmt2);
mysqli_stmt_close($stmt2);

// Ambil dokumen peserta
$res = mysqli_prepare($conn, 'SELECT jenis, filename FROM uploads WHERE user_id = ?');
mysqli_stmt_bind_param($res, 'i', $id);
mysqli_stmt_execute($res);
mysqli_stmt_bind_result($res, $jenis, $filename);

$files = [];
while (mysqli_stmt_fetch($res)) {
    $files[$jenis] = $filename;
}
mysqli_stmt_close($res);
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/jpeg" href="assets/rm.jpg">
    <title>Detail Pendaftar</title>
    <style>
    @page { size: A4; margin: 2.5cm; }
    body {
        font-family: "Times New Roman", serif;
        color: #000;
        background: #fff;
        margin: 0;
        padding: 0;
    }
    .container {
        width: 100%;
        max-width: 800px;
        margin: auto;
        padding: 20px 30px;
        border: 1px solid #000;
    }
    h2 {
        text-align: center;
        text-transform: uppercase;
        text-decoration: underline;
        margin-bottom: 30px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 25px;
    }
    td { padding: 6px 4px; vertical-align: top; }
    td.label { width: 35%; font-weight: bold; }
    ul { list-style: decimal; padding-left: 25px; }
    .dokumen a { color: #000; text-decoration: none; }
    .footer { text-align: right; margin-top: 50px; font-size: 14px; }
    a.back { text-decoration: none; color: #007bff; }
    a.back:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Detail Pendaftar</h2>

        <table>
            <tr><td class="label">Nama Lengkap</td><td><?php echo htmlspecialchars($nama); ?></td></tr>
            <tr><td class="label">Username</td><td><?php echo htmlspecialchars($username); ?></td></tr>
            <tr><td class="label">Email</td><td><?php echo htmlspecialchars($email); ?></td></tr>
            <tr><td class="label">Tingkat</td><td><?php echo htmlspecialchars(strtoupper($tingkat)); ?></td></tr>
            <tr><td class="label">Tanggal Daftar</td><td><?php echo htmlspecialchars($created_at); ?></td></tr>
            <tr><td class="label">Tanggal Lahir</td><td><?php echo htmlspecialchars($tgl_lahir ?: '-'); ?></td></tr>
            <tr><td class="label">Jenis Kelamin</td><td><?php echo htmlspecialchars($jenis_kelamin ?: '-'); ?></td></tr>
            <tr><td class="label">Alamat</td><td><?php echo nl2br(htmlspecialchars($alamat ?: '-')); ?></td></tr>
            <tr><td class="label">No. HP / WA</td><td><?php echo htmlspecialchars($no_hp ?: '-'); ?></td></tr>
            <tr><td class="label">Asal Sekolah</td><td><?php echo htmlspecialchars($asal_sekolah ?: '-'); ?></td></tr>
            <tr><td class="label">Nama Orang Tua / Wali</td><td><?php echo htmlspecialchars($nama_ortu ?: '-'); ?></td></tr>
        </table>

        <h3>📁 Dokumen Peserta</h3>
        <ul>
            <?php
            $jenis_dokumen = ['foto_3x4', 'kk', 'ijazah', 'akta', 'kartu_sosial'];
            foreach ($jenis_dokumen as $k): ?>
                <li>
                    <strong><?php echo strtoupper(str_replace('_', ' ', $k)); ?>:</strong>
                    <?php if (isset($files[$k])): ?>
                        <a href="uploads/<?php echo urlencode($files[$k]); ?>" target="_blank">Lihat</a>
                    <?php else: ?>
                        Belum diunggah
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>

        <p style="text-align:center; margin-top:40px;">
            <a href="admin_dashboard.php" class="back">⬅️ Kembali ke Dashboard</a>
        </p>
    </div>
</body>
</html>
