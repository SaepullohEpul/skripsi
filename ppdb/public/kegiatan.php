<?php
require_once __DIR__ . '/../config/db.php';
session_start();

// Ambil data kegiatan dari database
$query = "SELECT * FROM kegiatan ORDER BY tanggal DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Info Kegiatan - YPI Raudlatul Muta'allimin</title>
  <link rel="icon" type="image/jpeg" href="assets/rm.jpg">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f4f6f8;
      color: #333;
    }
    header {
      background: linear-gradient(90deg, #007bff);
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 30px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    header .logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    header .logo img {
      width: 60px;
      height: 60px;
      border-radius: 15%;
      background: white;
      padding: 5px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.3);
    }
    header h1 {
      font-size: 22px;
      margin: 0;
    }
    .container {
      max-width: 1100px;
      margin: 40px auto;
      background: white;
      border-radius: 12px;
      padding: 30px 40px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
    h2 {
      color: #0077b6;
      text-align: center;
      margin-bottom: 20px;
    }
    .kegiatan-list {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 25px;
    }
    .kegiatan-card {
      background: #f9fbff;
      border-radius: 10px;
      width: 300px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.15);
      overflow: hidden;
      transition: transform 0.3s, box-shadow 0.3s;
      cursor: pointer;
    }
    .kegiatan-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.25);
    }
    .kegiatan-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      transition: transform 0.3s ease;
    }
    .kegiatan-card:hover img {
      transform: scale(1.05);
    }
    .kegiatan-content {
      padding: 15px 20px;
    }
    .kegiatan-content h3 {
      margin: 0;
      color: #023e8a;
      font-size: 18px;
    }
    .tanggal {
      color: #555;
      font-size: 14px;
      margin-bottom: 10px;
    }
    .kegiatan-content p {
      font-size: 15px;
      line-height: 1.5;
    }
    .btn-home {
      display: block;
      width: fit-content;
      margin: 30px auto 0;
      padding: 10px 18px;
      background: linear-gradient(90deg, #007bff);
      color: white;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s;
    }
    .btn-home:hover {
      background: linear-gradient(90deg, #7aa8e3ff);
    }
    @media (max-width: 768px) {
      header {
        flex-direction: column;
        text-align: center;
      }
      .kegiatan-card {
        width: 90%;
      }
    }
    .lightbox {
      display: none;
      position: fixed;
      z-index: 999;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.85);
      justify-content: center;
      align-items: center;
    }
    .lightbox img {
      max-width: 90%;
      max-height: 80%;
      border-radius: 8px;
      box-shadow: 0 0 20px rgba(255,255,255,0.3);
    }
    .lightbox .close {
      position: absolute;
      top: 20px;
      right: 30px;
      font-size: 32px;
      color: white;
      cursor: pointer;
    }
  </style>
</head>
<body>

<header>
  <div class="logo">
    <img src="assets/rm.jpg" alt="Logo Yayasan">
    <h1>Info Kegiatan</h1>
  </div>
</header>

<div class="container">
  <h2>📅 Kegiatan-kegiatan di YPI Raudlatul Muta'allimin</h2>

  <div class="kegiatan-list">
    <?php if ($result && $result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <?php
          // Gunakan path langsung dari folder uploads di dalam public
          $fotoPath = "uploads/" . basename($row['gambar']);
          if (empty($row['gambar']) || !file_exists(__DIR__ . '/' . $fotoPath)) {
            $fotoPath = "assets/rm.jpg"; // fallback jika file tidak ada
          }
        ?>
        <div class="kegiatan-card">
          <img src="<?= htmlspecialchars($fotoPath) ?>" alt="<?= htmlspecialchars($row['judul']) ?>" onclick="openLightbox(this)">
          <div class="kegiatan-content">
            <h3><?= htmlspecialchars($row['judul']) ?></h3>
            <p class="tanggal"><i class="fa-regular fa-clock"></i> <?= date('d M Y', strtotime($row['tanggal'])) ?></p>
            <p><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></p>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p style="text-align:center; color:#777;">Belum ada kegiatan yang ditambahkan.</p>
    <?php endif; ?>
  </div>

  <a href="index.php" class="btn-home">🏠 Kembali ke Beranda</a>
</div>

<!-- LIGHTBOX -->
<div id="lightbox" class="lightbox" onclick="closeLightbox()">
  <span class="close">&times;</span>
  <img id="lightbox-img" src="" alt="Gambar Kegiatan">
</div>

<script>
function openLightbox(imgElement) {
  document.getElementById('lightbox').style.display = 'flex';
  document.getElementById('lightbox-img').src = imgElement.src;
}
function closeLightbox() {
  document.getElementById('lightbox').style.display = 'none';
}
</script>

</body>
</html>
