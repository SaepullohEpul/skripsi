<?php
require_once __DIR__ . '/../config/db.php';
session_start();

if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: admin_login.php');
    exit;
}

// ========== TAMBAH KEGIATAN ==========
if (isset($_POST['tambah'])) {
    $judul = trim($_POST['judul']);
    $deskripsi = trim($_POST['deskripsi']);
    $tanggal = $_POST['tanggal'];

    $gambar = null;
    if (!empty($_FILES['gambar']['name'])) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $nama_file = 'kegiatan_' . time() . '.' . $ext;
        $tujuan = __DIR__ . '/uploads/' . $nama_file;
        move_uploaded_file($_FILES['gambar']['tmp_name'], $tujuan);
        $gambar = $nama_file;
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO kegiatan (judul, deskripsi, tanggal, gambar) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'ssss', $judul, $deskripsi, $tanggal, $gambar);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header('Location: kegiatan_admin.php?added=1');
    exit;
}

// ========== UPDATE KEGIATAN ==========
if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $judul = trim($_POST['judul']);
    $deskripsi = trim($_POST['deskripsi']);
    $tanggal = $_POST['tanggal'];

    if (!empty($_FILES['gambar']['name'])) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $nama_file = 'kegiatan_' . time() . '.' . $ext;
        $tujuan = __DIR__ . '/uploads/' . $nama_file;
        move_uploaded_file($_FILES['gambar']['tmp_name'], $tujuan);

        $res = mysqli_query($conn, "SELECT gambar FROM kegiatan WHERE id=$id");
        $old = mysqli_fetch_assoc($res);
        if ($old && $old['gambar'] && is_file(__DIR__ . '/uploads/' . $old['gambar'])) {
            unlink(__DIR__ . '/uploads/' . $old['gambar']);
        }

        $stmt = mysqli_prepare($conn, "UPDATE kegiatan SET judul=?, deskripsi=?, tanggal=?, gambar=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, 'ssssi', $judul, $deskripsi, $tanggal, $nama_file, $id);
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE kegiatan SET judul=?, deskripsi=?, tanggal=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, 'sssi', $judul, $deskripsi, $tanggal, $id);
    }

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header('Location: kegiatan_admin.php?updated=1');
    exit;
}

// ========== HAPUS KEGIATAN ==========
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $res = mysqli_query($conn, "SELECT gambar FROM kegiatan WHERE id=$id");
    $data = mysqli_fetch_assoc($res);
    if ($data && $data['gambar'] && is_file(__DIR__ . '/uploads/' . $data['gambar'])) {
        unlink(__DIR__ . '/uploads/' . $data['gambar']);
    }
    mysqli_query($conn, "DELETE FROM kegiatan WHERE id=$id");
    header('Location: kegiatan_admin.php?deleted=1');
    exit;
}

// ========== AMBIL DATA ==========
$result = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY tanggal DESC");
$kegiatan = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Manajemen Kegiatan</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
        body {font-family: Arial; background:#f4f6f8; margin:0;}
        header {background:#007bff; color:white; padding:15px 25px;}
        main {max-width:1000px; margin:auto; padding:30px;}
        .card {background:white; padding:20px; border-radius:8px; box-shadow:0 0 5px rgba(0,0,0,0.1); margin-bottom:25px;}
        form input, form textarea, form button {width:100%; padding:8px; margin-bottom:10px;}
        form button {background:#007bff; color:white; border:none; border-radius:4px; cursor:pointer;}
        table {width:100%; border-collapse:collapse; margin-top:15px;}
        th,td {border:1px solid #ddd; padding:8px;}
        th {background:#007bff; color:white;}
        .btn {padding:5px 8px; border-radius:4px; color:white; text-decoration:none;}
        .btn-edit{background:#ffc107;} .btn-hapus{background:#dc3545;}
        .btn-kembali {
            display:inline-block;
            background:#007bff;
            color:white;
            padding:10px 15px;
            border-radius:5px;
            text-decoration:none;
            font-weight:bold;
            margin-top:20px;
        }
        .btn-kembali:hover {background:#0056b3;}
</style>
</head>
<body>

<header>
    <div class="logo" style="display:flex; align-items:center; gap:10px;">
        <img src="assets/rm.jpg" alt="Logo Sekolah" style="height:45px; border-radius:5px;">
        <h1>Manajemen kegiatan</h1>
    </div>
</header>

<main>
<?php if(isset($_GET['added'])) echo "<p style='color:green;'>✅ Kegiatan berhasil ditambahkan.</p>"; ?>
<?php if(isset($_GET['updated'])) echo "<p style='color:green;'>✅ Kegiatan berhasil diperbarui.</p>"; ?>
<?php if(isset($_GET['deleted'])) echo "<p style='color:red;'>🗑️ Kegiatan berhasil dihapus.</p>"; ?>

<div class="card">
    <h2>Tambah Kegiatan</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="judul" placeholder="Judul kegiatan" required>
        <textarea name="deskripsi" placeholder="Deskripsi kegiatan" rows="4" required></textarea>
        <input type="date" name="tanggal" required>
        <input type="file" name="gambar" accept="image/*">
        <button type="submit" name="tambah">Tambah Kegiatan</button>
    </form>
</div>

<div class="card">
    <h2>Daftar Kegiatan</h2>
    <?php if(count($kegiatan)>0): ?>
    <table>
        <tr>
            <th>No</th><th>Judul</th><th>Tanggal</th><th>Gambar</th><th>Aksi</th>
        </tr>
        <?php $no=1; foreach($kegiatan as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['judul']) ?></td>
            <td><?= htmlspecialchars($row['tanggal']) ?></td>
            <td>
                <?php if($row['gambar']): ?>
                    <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" width="100">
                <?php else: ?>
                    <em>Tidak ada</em>
                <?php endif; ?>
            </td>
            <td>
                <a href="?edit=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                <a href="?hapus=<?= $row['id'] ?>" class="btn btn-hapus" onclick="return confirm('Hapus kegiatan ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php else: ?>
    <p>Tidak ada kegiatan tercatat.</p>
    <?php endif; ?>
</div>

<?php if(isset($_GET['edit'])): 
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM kegiatan WHERE id=$id");
    $edit = mysqli_fetch_assoc($res);
?>
<div class="card">
    <h2>Edit Kegiatan</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $edit['id'] ?>">
        <input type="text" name="judul" value="<?= htmlspecialchars($edit['judul']) ?>" required>
        <textarea name="deskripsi" rows="4" required><?= htmlspecialchars($edit['deskripsi']) ?></textarea>
        <input type="date" name="tanggal" value="<?= htmlspecialchars($edit['tanggal']) ?>" required>
        <p>Gambar saat ini:</p>
        <?php if($edit['gambar']): ?>
            <img src="uploads/<?= htmlspecialchars($edit['gambar']) ?>" width="120"><br>
        <?php else: ?>
            <em>Tidak ada gambar</em><br>
        <?php endif; ?>
        <input type="file" name="gambar" accept="image/*">
        <button type="submit" name="update">Simpan Perubahan</button>
    </form>
</div>
<?php endif; ?>

<!-- Tombol kembali di bagian bawah -->
<div style="text-align:center;">
    <a href="admin_dashboard.php" class="btn-kembali">⬅️ Kembali ke Dashboard</a>
</div>

</main>
</body>
</html>
