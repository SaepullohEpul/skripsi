<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>SPMB YPI Raudlatul Muta'allimin</title>

  <!-- Favicon -->
  <link rel="icon" type="image/jpeg" href="assets/rm.jpg">
  <link rel="stylesheet" href="assets/css/style.css">

  <!-- Tambahkan Font Awesome untuk ikon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body> 
  <header>
    <div class="logo">
      <img src="assets/rm.jpg" alt="Logo">
      <h1>SPMB YPI Raudlatul Muta'allimin</h1>
    </div>
    <nav>
      <a href="informasi.php">Informasi Program Pendidikan</a>
      <a href="register.php">Registrasi</a>
      <a href="login.php">Login Pendaftar</a>
      <a href="admin_login.php">Login Admin</a>
    </nav>
  </header>

  <section class="hero">
    <div class="overlay">
      <h2>Selamat Datang di Website SPMB YPI Raudlatul Muta'allimin</h2>
      <p>Penerimaan Siswa/Siswi Baru untuk jenjang MI, MTs, MA, dan Pondok Pesantren.</p>
    </div>
  </section>

  <!-- Gunakan wadah flex untuk menata info-card sejajar -->
  <section class="main">
    <div class="info-container">

      <div class="info-card">
        <h2>📋 Syarat Pendaftaran</h2>
        <ol>
          <li>Foto ukuran 3x4 (berlatar merah/biru)</li>
          <li>Fotokopi Kartu Keluarga</li>
          <li>Fotokopi Ijazah / SKHUN</li>
          <li>Fotokopi Akta Kelahiran</li>
          <li>Kartu Sosial (PKH, KIP, dll)</li>
        </ol>
      </div>

      <div class="info-card">
        <h2>📝 Alur Pendaftaran</h2>
        <ol>
          <li>Daftar akun pendaftar melalui menu <strong>Registrasi</strong>.</li>
          <li>Pilih jenjang yang dituju (<em>MI / MTs / MA / Pondok Pesantren</em>).</li>
          <li>Login kemudian lengkapi data diri dan unggah dokumen persyaratan.</li>
          <li>Setelah semua data lengkap, cetak bukti pendaftaran.</li>
        </ol>
      </div>

      <div class="info-card">
        <h2>⏰ Waktu Pendaftaran</h2>
        <p>
          Pendaftaran dibuka setiap hari kerja:<br>
          Senin – Kamis: 08.00 – 12.00 WIB<br>
          Jum’at: 08.00 – 11.00 WIB
        </p>
      </div>

      <div class="info-card">
        <h2>☎️ Kontak Panitia</h2>
        <p>
          Jika ada pertanyaan, silakan hubungi kami di:<br>
          <strong>Email:</strong> SPMBYPIRM@gmail.com<br>
          <strong>Telepon / WA:</strong> +62 858-6288-1371 (Muhamad Ramdan, S.E)<br>
          <strong>Instagram:</strong> raudlatul_mutaallimin
        </p>
      </div>

      <div class="info-card">
  <h2>📍 Lokasi</h2>
  <p>
    <strong>YPI Raudlatul Muta’allimin</strong><br>
    Jl. KH Ali Nahrowi No.229, Desa Pangauban,<br>
    Kecamatan Pacet, Kabupaten Bandung
  </p>

  <!-- Box Google Maps -->
  <div class="map-box">
    <iframe 
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.025147279508!2d107.69593797365283!3d-7.12308306985314!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68bfb0d4cb83ab%3A0xee676e58d6fdf909!2sPondok%20Pesantren%20Raudlatul%20Muta'allimin!5e0!3m2!1sid!2sid!4v1730685685176!5m2!1sid!2sid"
      width="100%" 
      height="100" 
      style="border:0; border-radius:8px;"
      allowfullscreen="" 
      loading="lazy" 
      referrerpolicy="no-referrer-when-downgrade">
    </iframe>
  </div>
</div>


      <!-- 🆕 Info Card baru berisi link kegiatan -->
      <div class="info-card">
        <h2><i class="fa-solid fa-calendar-days"></i> Info Kegiatan</h2>
        <p>
          Lihat jadwal dan dokumentasi kegiatan terbaru yayasan, seperti lomba santri, kegiatan pesantren, dan acara tahunan.
        </p>
        <a href="kegiatan.php" class="btn-info">📅 Lihat Info Kegiatan</a>
      </div>

    </div>
  </section>

  <footer>
    <p>© 2025 SPMB YPI Raudlatul Muta’allimin — Copyright.</p>
  </footer>
</body>
</html>
