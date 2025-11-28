<?php
require_once __DIR__ . '/../config/db.php';
session_start();
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = esc($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, 'SELECT id,password,role FROM users WHERE username = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $id, $hash, $role);

    if (mysqli_stmt_fetch($stmt)) {
        if (password_verify($password, $hash)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['role'] = $role;
            if ($role === 'admin') header('Location: admin_dashboard.php');
            else header('Location: dashboard.php');
            exit;
        } else {
            $err = '❌ Username atau password salah.';
        }
    } else {
        $err = '❌ Username atau password salah.';
    }
    mysqli_stmt_close($stmt);
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login Pendaftar</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    /* Pesan error */
    .error-msg {
      background: rgba(255, 0, 0, 0.1);
      color: #d32f2f;
      border: 1px solid #ef9a9a;
      padding: 10px 15px;
      border-radius: 6px;
      margin-bottom: 15px;
      text-align: center;
      font-weight: bold;
      animation: fadeIn 0.5s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-5px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Password toggle */
    .password-wrapper {
      position: relative;
    }

    .password-wrapper input {
      width: 90%;
      padding-right: 40px; /* ruang untuk tombol mata */
    }

    .toggle-password {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      width: 24px;
      height: 24px;
      cursor: pointer;
      background: url('data:image/svg+xml;utf8,<svg fill="%23555" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 5c-7 0-11 7-11 7s4 7 11 7 11-7 11-7-4-7-11-7zm0 12c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8.5c-1.93 0-3.5 1.57-3.5 3.5s1.57 3.5 3.5 3.5 3.5-1.57 3.5-3.5-1.57-3.5-3.5-3.5z"/></svg>') no-repeat center;
    }

    .toggle-password.show {
      background: url('data:image/svg+xml;utf8,<svg fill="%23555" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 5c-7 0-11 7-11 7s4 7 11 7 11-7 11-7-4-7-11-7zm0 12c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5z"/></svg>') no-repeat center;
    }
  </style>
</head>
<link rel="icon" type="image/jpeg" href="assets/rm.jpg">
<body class="login-body">
  <div class="login-container">
    <div class="login-logo">
      <img src="assets/rm.jpg" alt="Logo Sekolah">
    </div>
    <h2>LOGIN PENDAFTAR</h2>
    <h4>SPMB YPI Raudlatul Muta'allimin</h4>

    <div class="login-box">
      <?php if (!empty($err)): ?>
        <div class="error-msg"><?= htmlspecialchars($err) ?></div>
      <?php endif; ?>

      <form method="post">
        <label>Username</label>
        <input type="text" name="username" placeholder="Masukkan username" required>

        <label>Password</label>
        <div class="password-wrapper">
          <input type="password" name="password" id="password" placeholder="Masukkan password" required>
          <span class="toggle-password" onclick="togglePassword()"></span>
        </div>

        <button type="submit">LOGIN</button>
      </form>

      <p><a href="register.php" class="btn-home">Belum punya akun? Daftar</a></p>
      <p><a href="index.php" class="btn-home">← Kembali ke Halaman Utama</a></p>
    </div>
  </div>

  <script>
    function togglePassword() {
      const passwordInput = document.getElementById("password");
      const toggle = document.querySelector(".toggle-password");
      if (passwordInput.type === "password") {
        passwordInput.type = "text";
        toggle.classList.add('show');
      } else {
        passwordInput.type = "password";
        toggle.classList.remove('show');
      }
    }
  </script>
</body>
</html>
