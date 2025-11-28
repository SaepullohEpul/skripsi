<?php
require_once __DIR__ . '/../config/db.php';
session_start();

if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'peserta') {
    header('Location: login.php');
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// Pastikan koneksi valid
if (!isset($conn) || !$conn) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

// Ambil data user
$stmt = mysqli_prepare($conn, 'SELECT nama, email, tingkat, created_at FROM users WHERE id = ? LIMIT 1');
if (!$stmt) die('Query user gagal: ' . mysqli_error($conn));

mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $nama, $email, $tingkat, $created_at);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

// Ambil biodata peserta
$stmt2 = mysqli_prepare($conn, 'SELECT alamat, no_hp, tgl_lahir, jenis_kelamin, asal_sekolah, nama_ortu FROM biodata WHERE user_id = ? LIMIT 1');
if (!$stmt2) die('Query biodata gagal: ' . mysqli_error($conn));

mysqli_stmt_bind_param($stmt2, 'i', $user_id);
mysqli_stmt_execute($stmt2);
mysqli_stmt_bind_result($stmt2, $alamat, $no_hp, $tgl_lahir, $jenis_kelamin, $asal_sekolah, $nama_ortu);
mysqli_stmt_fetch($stmt2);
mysqli_stmt_close($stmt2);

// Cek biodata lengkap
$biodata_lengkap = !empty($alamat) && !empty($no_hp) && !empty($tgl_lahir) && !empty($jenis_kelamin) && !empty($asal_sekolah) && !empty($nama_ortu);
if (!$biodata_lengkap) {
    die('❌ Biodata belum lengkap. Silakan lengkapi terlebih dahulu di dashboard.');
}

// Ambil data file upload
$res = mysqli_prepare($conn, 'SELECT jenis, filename FROM uploads WHERE user_id = ?');
if (!$res) die('Query uploads gagal: ' . mysqli_error($conn));

mysqli_stmt_bind_param($res, 'i', $user_id);
mysqli_stmt_execute($res);
mysqli_stmt_bind_result($res, $jenis, $filename);

$files = [];
while (mysqli_stmt_fetch($res)) {
    $jenis = str_replace(' ', '_', strtolower(trim($jenis)));
    $files[$jenis] = $filename;
}
mysqli_stmt_close($res);

// Dokumen wajib
$required = ['foto_3x4', 'kk', 'ijazah', 'akta', 'kartu_sosial'];
$missing = array_diff($required, array_keys($files));
if (!empty($missing)) {
    die('❌ Dokumen belum lengkap. Tidak bisa mencetak bukti pendaftaran.');
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Bukti Pendaftaran Peserta</title>
<link rel="icon" type="image/jpeg" href="assets/rm.jpg">
<style>
    @page { size: A4; margin: 1.5cm; }
    body {
        font-family: "Times New Roman", serif;
        background: #fff;
        color: #000;
        margin: 0;
        padding: 0;
    }
    .container {
        max-width: 700px;
        margin: 0 auto;
        padding: 20px;
    }
    .kop {
        text-align: center;
        border-bottom: 3px solid #000;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }
    .kop img {
        width: 90px;
        display: block;
        margin: 0 auto 10px;
    }
    .kop h1 { font-size: 20pt; margin: 0; }
    .kop h2 { font-size: 14pt; margin: 3px 0; }
    .kop p { font-size: 11pt; margin: 3px 0; }

    h3 {
        text-align: center;
        text-transform: uppercase;
        text-decoration: underline;
        margin-top: 25px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    td {
        padding: 6px 4px;
        vertical-align: top;
    }
    td.label {
        width: 40%;
        font-weight: bold;
    }

    ul {
        list-style: decimal;
        padding-left: 25px;
    }

    .footer {
        text-align: right;
        margin-top: 60px;
        font-size: 14px;
    }

    .print-btn {
        display: block;
        margin: 40px auto 0;
        padding: 10px 20px;
        background: #007bff;
        color: white;
        border: none;
        cursor: pointer;
        border-radius: 5px;
    }
    .print-btn:hover { background: #0056b3; }
    @media print { .print-btn { display: none; } }
</style>
</head>
<body>
<div class="container">
    <div class="kop">
        <img src="assets/rm.jpg" alt="Logo Lembaga">
        <h1>YAYASAN PENDIDIKAN ISLAM (YPI)</h1>
        <h2>RAUDLATUL MUTA’ALLIMIN</h2>
        <p>Alamat: Jl. KH Ali Nahrowi No.229 Pangauban Pacet Bandung</p>
        <p>Email: SMPBYPIRM@gmail.com | Telepon: 00000000</p>
    </div>

    <h3>Bukti Pendaftaran Peserta</h3>

    <table>
        <tr><td class="label">Nama Lengkap</td><td>: <?php echo htmlspecialchars($nama); ?></td></tr>
        <tr><td class="label">Email</td><td>: <?php echo htmlspecialchars($email); ?></td></tr>
        <!-- Bagian ini diubah: strtoupper() agar huruf besar -->
        <tr><td class="label">Tingkat Pendidikan</td><td>: <?php echo strtoupper(htmlspecialchars($tingkat)); ?></td></tr>
        <tr><td class="label">Tanggal Pendaftaran</td><td>: <?php echo htmlspecialchars(date('d F Y', strtotime($created_at))); ?></td></tr>
        <tr><td class="label">Alamat</td><td>: <?php echo htmlspecialchars($alamat); ?></td></tr>
        <tr><td class="label">No. HP / WA</td><td>: <?php echo htmlspecialchars($no_hp); ?></td></tr>
        <tr><td class="label">Tanggal Lahir</td><td>: <?php echo htmlspecialchars(date('d F Y', strtotime($tgl_lahir))); ?></td></tr>
        <tr><td class="label">Jenis Kelamin</td><td>: <?php echo htmlspecialchars($jenis_kelamin); ?></td></tr>
        <tr><td class="label">Asal Sekolah</td><td>: <?php echo htmlspecialchars($asal_sekolah); ?></td></tr>
        <tr><td class="label">Nama Orang Tua / Wali</td><td>: <?php echo htmlspecialchars($nama_ortu); ?></td></tr>
    </table>

    <h3>Daftar Dokumen Terunggah</h3>
    <ul>
        <?php foreach ($files as $k => $f): ?>
            <li><?php echo strtoupper(htmlspecialchars(str_replace('_', ' ', $k))); ?></li>
        <?php endforeach; ?>
    </ul>

    <div class="footer">
        <p>Dicetak pada: <?php echo date('d F Y'); ?></p>
        <br><br><br>
        <p><strong>( <?php echo htmlspecialchars($nama); ?> )</strong></p>
    </div>

    <button class="print-btn" onclick="window.print()">🖨️ Cetak Dokumen</button>
</div>
</body>
</html>
