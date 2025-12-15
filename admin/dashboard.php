<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: login.php');
    exit;
}

$sql = "SELECT w.*, k.nama_kategori 
        FROM wisata w 
        LEFT JOIN kategori k ON w.id_kategori = k.id_kategori 
        ORDER BY w.created_at DESC";
$result = mysqli_query($koneksi, $sql);

$wisata_list = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $wisata_list[] = $row;
    }
}

$result_users = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM users");
$total_users = 0;
if ($result_users) {
    $row = mysqli_fetch_assoc($result_users);
    $total_users = $row['total'];
}

$result_kategori = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kategori");
$total_kategori = 0;
if ($result_kategori) {
    $row = mysqli_fetch_assoc($result_kategori);
    $total_kategori = $row['total'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - Kelola Wisata</title>
<style>
* {margin:0;padding:0;box-sizing:border-box;}
body {font-family: Arial, sans-serif;background:#f5f5f5;}
.header {background:#080E28;color:white;padding:20px 40px;display:flex;justify-content:space-between;align-items:center;}
.header h1 {font-size:24px;}
.logout-btn {background:#e74c3c;color:white;padding:8px 20px;border:none;border-radius:5px;text-decoration:none;cursor:pointer;}
.logout-btn:hover {background:#c0392b;}
.container {max-width:1200px;margin:30px auto;padding:0 20px;}
.stats {display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;margin-bottom:30px;}
.stat-card {background:white;padding:20px;border-radius:8px;box-shadow:0 2px 4px rgba(0,0,0,0.1);}
.stat-card h3 {color:#999;font-size:14px;margin-bottom:10px;}
.stat-card .number {font-size:32px;font-weight:700;color:#080E28;}
.action-bar {display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;}
.btn-add {background:#27ae60;color:white;padding:12px 24px;border:none;border-radius:5px;text-decoration:none;font-weight:600;}
.btn-add:hover {background:#229954;}
.table-container {background:white;border-radius:8px;overflow:hidden;box-shadow:0 2px 4px rgba(0,0,0,0.1);}
table {width:100%;border-collapse:collapse;}
thead {background:#080E28;color:white;}
th, td {padding:15px;text-align:left;border-bottom:1px solid #ddd;}
th {font-weight:600;}
.wisata-img {width:80px;height:60px;object-fit:cover;border-radius:5px;}
.action-buttons {display:flex;gap:8px;}
.btn {padding:6px 12px;border:none;border-radius:4px;text-decoration:none;color:white;font-size:13px;cursor:pointer;display:inline-block;}
.btn-detail {background:#3498db;}
.btn-detail:hover {background:#2980b9;}
.btn-edit {background:#f39c12;}
.btn-edit:hover {background:#e67e22;}
.btn-delete {background:#e74c3c;}
.btn-delete:hover {background:#c0392b;}
.empty-state {text-align:center;padding:60px 20px;color:#999;}
</style>
</head>
<body>
<div class="header">
    <h1>Dashboard Admin - Kelola Wisata</h1>
    <div>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</div>

<div class="container">
    <div class="stats">
        <div class="stat-card">
            <h3>Total Wisata</h3>
            <div class="number"><?php echo count($wisata_list); ?></div>
        </div>
        <div class="stat-card">
            <h3>Total User</h3>
            <div class="number"><?php echo $total_users; ?></div>
        </div>
        <div class="stat-card">
            <h3>Total Kategori</h3>
            <div class="number"><?php echo $total_kategori; ?></div>
        </div>
    </div>

    <div class="action-bar">
        <h2>Daftar Tempat Wisata</h2>
        <a href="tambah.php" class="btn-add">+ Tambah Wisata</a>
    </div>

    <div class="table-container">
        <?php if(count($wisata_list) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama Wisata</th>
                    <th>Lokasi</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($wisata_list as $wisata): ?>
                <tr>
                    <td><img src="../img/<?php echo htmlspecialchars($wisata['gambar']); ?>" alt="<?php echo htmlspecialchars($wisata['nama_wisata']); ?>" class="wisata-img"></td>
                    <td><?php echo htmlspecialchars($wisata['nama_wisata']); ?></td>
                    <td><?php echo htmlspecialchars($wisata['lokasi']); ?></td>
                    <td><?php echo htmlspecialchars($wisata['nama_kategori'] ?? '-'); ?></td>
                    <td>
                        <div class="action-buttons">
                            <a href="detail.php?id=<?php echo $wisata['id_wisata']; ?>" class="btn btn-detail">Detail</a>
                            <a href="edit.php?id=<?php echo $wisata['id_wisata']; ?>" class="btn btn-edit">Edit</a>
                            <a href="hapus.php?id=<?php echo $wisata['id_wisata']; ?>" class="btn btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus wisata ini?')">Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div class="empty-state">
                <h3>Belum ada data wisata</h3>
                <p>Tambahkan wisata pertama Anda!</p>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
