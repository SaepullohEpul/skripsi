<?php
require_once __DIR__ . '/../config/db.php';
session_start();

// ========== CEK LOGIN ADMIN ==========
if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: admin_login.php');
    exit;
}

// ========== AMBIL DATA ADMIN ==========
$id = $_SESSION['user_id'];
$stmt = mysqli_prepare($conn, 'SELECT nama, username FROM users WHERE id = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $nama, $username);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

// ========== LOGOUT ==========
if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_unset();
    session_destroy();
    header('Location: admin_login.php');
    exit;
}

// ========== HAPUS PENDAFTAR ==========
if (isset($_GET['hapus'])) {
    $hapus_id = (int)$_GET['hapus'];

    // Hapus file-file upload terkait
    $getFiles = mysqli_prepare($conn, 'SELECT filename FROM uploads WHERE user_id = ?');
    mysqli_stmt_bind_param($getFiles, 'i', $hapus_id);
    mysqli_stmt_execute($getFiles);
    mysqli_stmt_bind_result($getFiles, $filename);
    while (mysqli_stmt_fetch($getFiles)) {
        $path = __DIR__ . '/uploads/' . $filename;
        if (is_file($path)) unlink($path);
    }
    mysqli_stmt_close($getFiles);

    // Hapus data dari database
    mysqli_query($conn, "DELETE FROM uploads WHERE user_id = $hapus_id");
    mysqli_query($conn, "DELETE FROM users WHERE id = $hapus_id");

    header('Location: admin_dashboard.php?deleted=1');
    exit;
}

// ========== EXPORT EXCEL ==========
if (isset($_GET['export'])) {
    $kategori = $_GET['export'];
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=pendaftar_$kategori.xls");
    echo "Nama\tUsername\tEmail\tTingkat\tTanggal Daftar\n";

    $filter = '';
    if ($kategori == 'Pondok Pesantren') $filter = "WHERE LOWER(tingkat) LIKE '%pondok pesantren%'";
    elseif ($kategori == 'MA') $filter = "WHERE LOWER(tingkat) LIKE '%ma%'";
    elseif ($kategori == 'MTs') $filter = "WHERE LOWER(tingkat) LIKE '%mts%'";
    elseif ($kategori == 'MI') $filter = "WHERE LOWER(tingkat) LIKE '%mi%'";
    else $filter = "WHERE LOWER(tingkat) NOT LIKE '%ma%' AND LOWER(tingkat) NOT LIKE '%pondok%'";

    $sql = "SELECT nama, username, email, tingkat, created_at FROM users $filter AND role != 'admin' ORDER BY nama ASC";
    $res = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($res)) {
        echo "{$row['nama']}\t{$row['username']}\t{$row['email']}\t{$row['tingkat']}\t{$row['created_at']}\n";
    }
    exit;
}

// ========== PENCARIAN ==========
$search = trim($_GET['search'] ?? '');
$filter_sql = '';
if ($search !== '') {
    $search_esc = mysqli_real_escape_string($conn, $search);
    $filter_sql = "AND (nama LIKE '%$search_esc%' OR tingkat LIKE '%$search_esc%')";
}

// ========== AMBIL DATA PENDAFTAR ==========
$sql = "SELECT id, nama, username, email, tingkat, created_at 
        FROM users 
        WHERE role != 'admin' $filter_sql
        ORDER BY nama ASC";
$res = mysqli_query($conn, $sql);

$pendaftar = [
    'Pondok Pesantren' => [],
    'MA' => [],
    'MTs' => [],
    'MI' => [],
];

while ($row = mysqli_fetch_assoc($res)) {
    $tingkat = strtolower($row['tingkat']);
    if (strpos($tingkat, 'pondok pesantren') !== false) {
        $pendaftar['Pondok Pesantren'][] = $row;
    } elseif (strpos($tingkat, 'ma') !== false) {
        $pendaftar['MA'][] = $row;
    } elseif (strpos($tingkat, 'mts') !== false) {
        $pendaftar['MTs'][] = $row;
    } elseif (strpos($tingkat, 'mi') !== false) {
        $pendaftar['MI'][] = $row;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <link rel="icon" type="image/jpeg" href="assets/rm.jpg">
    <meta charset="utf-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #f4f6f8; 
            margin: 0; 
            padding: 0;
            opacity: 0;
            animation: fadeIn 0.6s ease-in forwards; 
        }
        @keyframes fadeIn { to { opacity: 1; } }
        header {
            background: #007bff; 
            color: white;
            padding: 15px 25px; 
            display: flex;
            justify-content: space-between; 
            align-items: center;
        }
        header h1 { margin: 0; font-size: 20px; }
        header .logout {
            background: white; 
            color: #007bff;
            padding: 6px 14px; 
            border-radius: 4px;
            text-decoration: none; 
            font-weight: bold;
            transition: background 0.2s;
        }
        header .logout:hover { background: #e2e6ea; }
        main { padding: 30px; max-width: 1100px; margin: 0 auto; }
        .search-box { text-align: center; margin-bottom: 25px; }
        .search-box input[type="text"] {
            width: 60%; padding: 10px; border-radius: 6px;
            border: 1px solid #ccc; font-size: 14px;
        }
        .search-box button {
            background: #007bff; color: white; border: none;
            padding: 10px 15px; border-radius: 6px; cursor: pointer;
        }
        .search-box button:hover { background: #0056b3; }
        .card {
            background: white; padding: 20px;
            border-radius: 8px; box-shadow: 0 0 5px rgba(0,0,0,0.1);
            margin-bottom: 25px;
        }
        h2 { color: #007bff; border-bottom: 2px solid #007bff; padding-bottom: 6px; }
        table {
            width: 100%; border-collapse: collapse; margin-top: 15px;
        }
        table th, table td {
            border: 1px solid #ddd; padding: 8px; text-align: left;
        }
        table th { background: #007bff; color: white; }
        table tr:nth-child(even) { background: #f9f9f9; }
        .btn-detail {
            background: #28a745; color: white;
            padding: 5px 10px; border-radius: 4px;
            text-decoration: none;
        }
        .btn-detail:hover { background: #218838; }
        .btn-hapus {
            background: #dc3545; color: white;
            padding: 5px 10px; border-radius: 4px;
            text-decoration: none; margin-left: 5px;
        }
        .btn-hapus:hover { background: #c82333; }
        .empty { text-align: center; font-style: italic; color: #555; }
        .export-btn {
            float: right; background: #17a2b8;
            color: white; padding: 6px 12px;
            border-radius: 4px; text-decoration: none;
            font-size: 13px;
        }
        .export-btn:hover { background: #138496; }
    </style>
    <!-- Animate.css untuk animasi SweetAlert -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<body>

<header>
    <div class="logo" style="display:flex; align-items:center; gap:10px;">
        <img src="assets/rm.jpg" alt="Logo Sekolah" style="height:45px; border-radius:5px;">
        <h1>Dashboard Admin</h1>
    </div>
    <nav style="display:flex; align-items:center; gap:10px;">
        <a href="kegiatan_admin.php" class="logout">Kegiatan</a>
        <a href="?logout=1" class="logout" onclick="return confirm('Apakah Anda yakin ingin logout?')">Logout</a>
    </nav>
</header>

<main>

<?php if (isset($_GET['deleted'])): ?>
    <p style="color: green; text-align:center;">✅ Pendaftar berhasil dihapus.</p>
<?php endif; ?>

<div class="search-box">
    <form method="get" action="">
        <input type="text" name="search" placeholder="Cari nama atau tingkat..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Cari</button>
    </form>
</div>

<?php foreach ($pendaftar as $kategori => $daftar): ?>
    <div class="card">
        <h2>
            Pendaftar <?= htmlspecialchars($kategori) ?>
            <a href="?export=<?= urlencode($kategori) ?>" class="export-btn">⬇️ Unduh Excel</a>
        </h2>

        <?php if (count($daftar) > 0): ?>
            <table>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Tingkat</th>
                    <th>Tanggal Daftar</th>
                    <th>Aksi</th>
                </tr>
                <?php $no = 1; foreach ($daftar as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['tingkat']) ?></td>
                        <td><?= htmlspecialchars($row['created_at']) ?></td>
                        <td>
                            <a href="view_pendaftar.php?id=<?= $row['id'] ?>" class="btn-detail">Detail</a>
                            <a href="?hapus=<?= $row['id'] ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus pendaftar ini? Semua datanya akan hilang.')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p class="empty">Tidak ada pendaftar <?= htmlspecialchars($kategori) ?><?= $search ? " yang cocok dengan pencarian \"$search\"" : "" ?>.</p>
        <?php endif; ?>
    </div>
<?php endforeach; ?>
</main>
</body>
</html>
