<?php
require_once __DIR__ . '/../config/db.php';
session_start();
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = esc($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $nama = esc($_POST['nama'] ?? '');
    $email = esc($_POST['email'] ?? '');
    $tingkat = in_array($_POST['tingkat'] ?? '', ['MI','MTs','MA', 'PONDOK PESANTREN']) ? $_POST['tingkat'] : null;

    if (!$username || !$password || !$nama || !$tingkat) {
        $errors[] = 'Lengkapi semua field yang wajib.';
    }

    // Validasi panjang password minimal 8 karakter
    if ($password && strlen($password) < 8) {
        $errors[] = 'Password minimal harus 8 karakter.';
    }

    // cek username unik
    $stmt = mysqli_prepare($conn, 'SELECT id FROM users WHERE username = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) > 0) $errors[] = 'Username sudah digunakan.';

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $ins = mysqli_prepare($conn, 'INSERT INTO users (username,password,role,nama,email,tingkat) VALUES (?,?,?,?,?,?)');
        $role = 'peserta';
        mysqli_stmt_bind_param($ins, 'ssssss', $username, $hash, $role, $nama, $email, $tingkat);
        if (mysqli_stmt_execute($ins)) {
            $success = '✅ Registrasi berhasil. Silakan login.';
        } else {
            $errors[] = 'Gagal menyimpan ke database.';
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <link rel="icon" type="image/jpeg" href="assets/rm.jpg">
  <meta charset="utf-8">
  <title>Registrasi Akun - PPDB YPI Raudlatul Muta'allimin</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .password-feedback {
        font-size: 0.9em;
        color: red;
        margin-top: 5px;
    }
    .password-feedback.valid {
        color: green;
    }
  </style>
</head>
<body class="login-body">

  <div class="login-container">
    <div class="login-box">
      <h2>Registrasi Calon Siswa Baru</h2>
      <h4>Isi data dengan benar untuk mendaftar</h4>

      <?php if ($success): ?>
        <p style="color:green; text-align:center;"><?php echo htmlspecialchars($success); ?></p>
      <?php endif; ?>

      <?php foreach ($errors as $e): ?>
        <p style="color:red; text-align:center;"><?php echo htmlspecialchars($e); ?></p>
      <?php endforeach; ?>

      <form name="regForm" method="post" onsubmit="return validateForm()">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" placeholder="Masukkan nama lengkap" value="<?php echo htmlspecialchars($_POST['nama'] ?? ''); ?>" required>

        <label>Username</label>
        <input type="text" name="username" placeholder="Masukkan username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="Masukkan email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>

        <label>Password</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password (minimal 8 karakter)" required>
        <div id="passwordFeedback" class="password-feedback"></div>

        <label>Pilih Tingkat</label>
        <select name="tingkat" required>
          <option value="">-- Pilih Tingkat --</option>
          <option value="mi" <?php if(($_POST['tingkat'] ?? '')=='mi') echo 'selected'; ?>>MI</option>
          <option value="mts" <?php if(($_POST['tingkat'] ?? '')=='mts') echo 'selected'; ?>>MTs</option>
          <option value="ma" <?php if(($_POST['tingkat'] ?? '')=='ma') echo 'selected'; ?>>MA</option>
          <option value="pondok pesantren" <?php if(($_POST['tingkat'] ?? '')=='pondok pesantren') echo 'selected'; ?>>Pondok Pesantren</option>
        </select>

        <button type="submit">Daftar Sekarang</button>

        <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
        <p><a href="index.php" class="btn-home">← Kembali ke Halaman Utama</a></p>
      </form>
    </div>
  </div>

  <script>
    const passwordInput = document.getElementById('password');
    const feedback = document.getElementById('passwordFeedback');

    passwordInput.addEventListener('input', function() {
        if (passwordInput.value.length >= 8) {
            feedback.textContent = 'Password sudah cukup ✅';
            feedback.classList.add('valid');
            feedback.classList.remove('invalid');
        } else {
            feedback.textContent = 'Password minimal 8 karakter ❌';
            feedback.classList.remove('valid');
            feedback.classList.add('invalid');
        }
    });

    function validateForm() {
        if (passwordInput.value.length < 8) {
            alert('Password minimal harus 8 karakter.');
            passwordInput.focus();
            return false;
        }
        return true;
    }
  </script>
</body>
</html>
