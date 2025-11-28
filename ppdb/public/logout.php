<?php
session_start();
session_unset();   // hapus semua session
session_destroy(); // destroy session

// redirect ke halaman login
header("Location: login.php");
exit;
