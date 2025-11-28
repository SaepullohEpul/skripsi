<?php
require_once __DIR__ . '/../config/db.php';
session_start();

if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'peserta') {
    header('Location: login.php');
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// dokumen wajib
$required = ['foto_3x4', 'kk', 'ijazah', 'akta', 'kartu_sosial'];

// ambil data user
$stmt = mysqli_prepare($conn, 'SELECT nama, tingkat, email FROM users WHERE id = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $nama, $tingkat, $email);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

// ambil data biodata
$stmt2 = mysqli_prepare($conn, 'SELECT alamat, no_hp, tgl_lahir, jenis_kelamin, asal_sekolah, nama_ortu FROM biodata WHERE user_id = ? LIMIT 1');
mysqli_stmt_bind_param($stmt2, 'i', $user_id);
mysqli_stmt_execute($stmt2);
mysqli_stmt_bind_result($stmt2, $alamat, $no_hp, $tgl_lahir, $jenis_kelamin, $asal_sekolah, $nama_ortu);
$has_biodata = mysqli_stmt_fetch($stmt2);
mysqli_stmt_close($stmt2);

// ✅ pastikan biodata kosong diisi string agar tidak error saat dicek
if (!$has_biodata) {
    $alamat = $no_hp = $tgl_lahir = $jenis_kelamin = $asal_sekolah = $nama_ortu = '';
}

// cek apakah biodata sudah lengkap
$biodata_lengkap = (
    !empty($alamat) && 
    !empty($no_hp) && 
    !empty($tgl_lahir) && 
    !empty($jenis_kelamin) && 
    !empty($asal_sekolah) && 
    !empty($nama_ortu)
);

// ambil data upload user
$res = mysqli_prepare($conn, 'SELECT jenis, filename FROM uploads WHERE user_id = ?');
mysqli_stmt_bind_param($res, 'i', $user_id);
mysqli_stmt_execute($res);
mysqli_stmt_bind_result($res, $jenis, $filename);

$have = [];
while (mysqli_stmt_fetch($res)) {
    $have[$jenis] = $filename;
}
mysqli_stmt_close($res);

$missing = array_diff($required, array_keys($have));
$all_uploaded = empty($missing);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard Pendaftar - SPMB</title>
  <link rel="icon" type="image/jpeg" href="assets/rm.jpg">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f4f6f8;
    }
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: linear-gradient(90deg, #35bbe8ff);
      color: white;
      padding: 15px 40px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
    .logo {
      display: flex;
      align-items: center;
      gap: 15px;
    }
    .logo img {
      width: 55px;
      height: 55px;
      border-radius: 50%;
    }
    .logo h1 {
      font-size: 22px;
      margin: 0;
      letter-spacing: 1px;
    }
    .logout-top a {
      color: black;
      background: white;
      padding: 10px 16px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s;
    }
    .logout-top a:hover {
      background: #e2e6ea;
    }

    .dashboard-container {
      max-width: 900px;
      margin: 40px auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.2);
      padding: 30px 40px;
    }
    .profile-card {
      background: linear-gradient(90deg, #35bbe8ff);
      color: #000;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 30px;
      text-align: center;
      font-size: 20px;
      font-weight: 400;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    form {
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      border: 1px solid #ccc;
      margin-top: 25px;
    }
    form label { display: block; margin-top: 10px; font-weight: bold; }
    form input, form select, form textarea, form button {
      width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #ccc; margin-top: 5px;
    }
    form button {
      background: linear-gradient(90deg, #35bbe8ff);
      color: white; border: none; cursor: pointer; font-weight: bold; margin-top: 15px;
    }
    form button:hover { background: linear-gradient(90deg, #2158e1ff); }
    .upload-list { background: #f9f9f9; padding: 20px; border-radius: 10px; margin-top: 30px; }
    .upload-list ul { list-style: none; padding: 0; }
    .upload-list li { padding: 8px 0; border-bottom: 1px solid #ddd; }
    .success { 
      background: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
      padding: 15px;
      border-radius: 6px;
      text-align: center;
      margin-bottom: 20px;
      font-weight: 600;
    }
    .warning { 
      background: #fff3cd;
      color: #856404;
      border: 1px solid #ffeeba;
      padding: 12px;
      border-radius: 6px;
      text-align: center;
      margin-top: 15px;
      font-weight: 600;
    }
    .btn-disabled {
      background: #ccc;
      color: #555;
      cursor: not-allowed;
      pointer-events: none;
      border: none;
      padding: 10px 20px;
      border-radius: 6px;
    }
    .btn-home {
      display: inline-block;
      background: linear-gradient(90deg, #35bbe8ff);
      color: white;
      padding: 10px 20px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
    }
    .btn-home:hover {
      background: linear-gradient(90deg, #2158e1ff);
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">
      <img src="assets/rm.jpg" alt="Logo Sekolah">
      <h1>Dashboard Pendaftar</h1>
    </div>
    <div class="logout-top">
      <a href="logout.php" onclick="return confirm('Apakah Anda yakin ingin logout?')">Logout</a>
    </div>
  </header>

  <div class="dashboard-container">

    <!-- ✅ ALERT SUKSES DI LAYAR -->
    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
      <div id="success-alert" class="success">
        ✅ Biodata berhasil diperbarui!
      </div>
    <?php endif; ?>

    <h2>Selamat Datang, <?php echo htmlspecialchars($nama); ?>!</h2>

    <div class="profile-card">
      <p><strong>Nama:</strong> <?php echo htmlspecialchars($nama); ?></p>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
      <p><strong>Tingkat:</strong> <?php echo strtoupper(htmlspecialchars($tingkat)); ?></p>
    </div>

    <!-- FORM BIODATA -->
    <form action="save_biodata.php" method="post">
      <h3>🧾 Isi / Perbarui Biodata</h3>

      <label>Alamat Lengkap:</label>
      <textarea name="alamat" required><?php echo htmlspecialchars($alamat ?? ''); ?></textarea>

      <label>No. HP / WA:</label>
      <input type="text" name="no_hp" value="<?php echo htmlspecialchars($no_hp ?? ''); ?>" required>

      <label>Tanggal Lahir:</label>
      <input type="date" name="tgl_lahir" value="<?php echo htmlspecialchars($tgl_lahir ?? ''); ?>" required>

      <label>Jenis Kelamin:</label>
      <select name="jenis_kelamin" required>
        <option value="">Pilih</option>
        <option value="Laki-laki" <?php if (($jenis_kelamin ?? '') === 'Laki-laki') echo 'selected'; ?>>Laki-laki</option>
        <option value="Perempuan" <?php if (($jenis_kelamin ?? '') === 'Perempuan') echo 'selected'; ?>>Perempuan</option>
      </select>

      <label>Asal Sekolah:</label>
      <input type="text" name="asal_sekolah" value="<?php echo htmlspecialchars($asal_sekolah ?? ''); ?>" required>

      <label>Nama Orang Tua / Wali:</label>
      <input type="text" name="nama_ortu" value="<?php echo htmlspecialchars($nama_ortu ?? ''); ?>" required>

      <button type="submit">💾 Simpan Biodata</button>
    </form>

    <!-- LIST DOKUMEN -->
    <div class="upload-list">
      <h3>📁 Dokumen yang Telah Diunggah</h3>
      <ul>
        <?php foreach ($required as $r): ?>
          <li>
            <strong><?php echo strtoupper(str_replace('_', ' ', $r)); ?>:</strong>
            <?php if (isset($have[$r])): ?>
              ✅ <a href="uploads/<?php echo urlencode($have[$r]); ?>" target="_blank">Lihat</a>
            <?php else: ?>
              ❌ Belum diunggah
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <!-- FORM UPLOAD DOKUMEN -->
    <?php if (!$all_uploaded): ?>
    <form action="upload_handler.php" method="post" enctype="multipart/form-data">
      <h3>📤 Unggah Dokumen</h3>
      <label>Jenis Dokumen:</label>
      <select name="jenis" required>
        <option value="">Pilih Jenis Dokumen</option>
        <?php foreach ($missing as $m): ?>
          <option value="<?php echo $m; ?>"><?php echo strtoupper(str_replace('_', ' ', $m)); ?></option>
        <?php endforeach; ?>
      </select>

      <label>File Dokumen:</label>
      <input type="file" name="file" required>

      <button type="submit">Upload Sekarang</button>
    </form>
    <?php endif; ?>

    <!-- STATUS PENDAFTARAN -->
    <div style="margin-top:30px; text-align:center;">
      <?php if (!$biodata_lengkap): ?>
        <div class="warning">
          ⚠️ Lengkapi biodata terlebih dahulu untuk mencetak bukti pendaftaran!
        </div>
        <button class="btn-disabled">🖨️ Cetak Bukti Pendaftaran (Terkunci)</button>
      <?php elseif (!$all_uploaded): ?>
        <div class="warning">
          ⚠️ Lengkapi semua dokumen wajib untuk mencetak bukti pendaftaran!
        </div>
        <button class="btn-disabled">🖨️ Cetak Bukti Pendaftaran (Terkunci)</button>
      <?php else: ?>
        <a class="btn-home" href="print_bukti.php" target="_blank">🖨️ Cetak Bukti Pendaftaran</a>
      <?php endif; ?>
    </div>

  </div>

  <!-- ✅ SCRIPT ALERT HILANG OTOMATIS -->
  <script>
    const successAlert = document.getElementById('success-alert');
    if (successAlert) {
      setTimeout(() => {
        successAlert.style.transition = "opacity 0.5s ease";
        successAlert.style.opacity = 0;
        setTimeout(() => successAlert.remove(), 500);
      }, 3000); // 3 detik
    }
  </script>

</body>
</html>
