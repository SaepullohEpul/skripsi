<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Informasi Program Yayasan</title>
  <link rel="icon" type="image/jpeg" href="assets/rm.jpg">
  <link rel="stylesheet" href="assets/css/style.css">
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
      padding: 20px 40px;
      text-align: center;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
    header h1 {
      margin: 0;
      font-size: 24px;
    }
    .container {
      max-width: 1000px;
      margin: 40px auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.2);
      padding: 30px 40px;
    }
    h2 {
      color: #35bbe8;
      margin-bottom: 20px;
      text-align: center;
    }
    p {
      line-height: 1.6;
      margin-bottom: 15px;
    }
    .program {
      margin-bottom: 25px;
      padding: 15px;
      border-left: 5px solid #35bbe8;
      background: #f9f9f9;
      border-radius: 8px;
    }
    .brosur {
      text-align: center;
      margin-top: 30px;
    }
    .brosur iframe {
      width: 100%;
      max-width: 800px;
      height: 600px;
      border: none;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .btn-home {
      display: inline-block;
      background: linear-gradient(90deg, #35bbe8ff);
      color: white;
      padding: 10px 20px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
      margin-top: 20px;
      text-align: center;
    }
    .btn-home:hover {
      background: linear-gradient(90deg, #4675ebff);
    }
    .btn-unduh {
      display: inline-block;
      background: #28a745;
      color: white;
      padding: 10px 20px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
      margin-top: 15px;
    }
    .btn-unduh:hover {
      background: #1e7e34;
    }
  </style>
</head>
<body>
  <header>
     <div class="logo">
      <img src="assets/rm.jpg" alt="Logo Sekolah" >
      <h1 style="display:inline-block;vertical-align:middle;">Informasi Program Yayasan</h1>
     </div>
  </header>

  <div class="container">

    <div class="program">
      <h3>1. Madrasah Ibtidaiyah (MI)</h3>
      <p>MI adalah jenjang pendidikan dasar yang fokus pada penguasaan ilmu agama dan umum. Program ini bertujuan membentuk siswa yang cerdas, berakhlak mulia, dan siap melanjutkan ke jenjang MTs.</p>
    </div>

    <div class="program">
      <h3>2. Madrasah Tsanawiyah (MTs)</h3>
      <p>MTs merupakan pendidikan menengah pertama dengan kurikulum agama dan umum. Siswa dibimbing agar mampu menguasai pengetahuan dasar agama Islam, keterampilan, serta persiapan jenjang pendidikan MA atau pondok pesantren.</p>
    </div>

    <div class="program">
      <h3>3. Madrasah Aliyah (MA)</h3>
      <p>MA adalah jenjang pendidikan menengah atas yang menekankan pengembangan kemampuan akademik dan religius. Program ini menyiapkan lulusan yang siap melanjutkan ke perguruan tinggi atau mengabdikan diri di masyarakat.</p>
    </div>

    <div class="program">
      <h3>4. Pondok Pesantren</h3>
      <p>Pondok Pesantren menyediakan pendidikan berbasis agama Islam secara intensif, mencakup pengajaran Al-Quran, Hadis, Fiqih, serta keterampilan lain. Lulusan dibentuk menjadi generasi yang berakhlak, mandiri, dan berpengetahuan luas.</p>
    </div>

    <div class="brosur">
      <h3>Brosur Program Yayasan</h3>
      <!-- Ganti brosur.pdf sesuai nama file brosur -->
      <iframe src="assets/brosur.jpeg"></iframe>

      <div>
        <a class="btn-unduh" href="assets/brosur.jpeg" target="_blank" download>📄 Unduh Brosur</a>
      </div>
    </div>

    <div style="text-align:center;">
      <a class="btn-home" href="index.php">🏠 Kembali ke Beranda</a>
    </div>
  </div>
</body>
</html>
