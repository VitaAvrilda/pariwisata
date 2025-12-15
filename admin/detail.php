<?php
session_start();
include '../koneksi.php'; 

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: dashboard.php');
    exit;
}

$sql = "SELECT w.*, k.nama_kategori 
        FROM wisata w 
        LEFT JOIN kategori k ON w.id_kategori = k.id_kategori 
        WHERE w.id_wisata = $id";
$result = mysqli_query($koneksi, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    header('Location: dashboard.php');
    exit;
}

$wisata = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Wisata - <?php echo htmlspecialchars($wisata['nama_wisata']); ?></title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background-color:#f5f5f5}
        .header{background:#080E28;color:white;padding:20px 40px}
        .header h1{font-size:24px}
        .container{max-width:900px;margin:30px auto;padding:0 20px}
        .detail-card{background:white;padding:30px;border-radius:8px;box-shadow:0 2px 4px rgba(0,0,0,0.1)}
        .wisata-image{width:100%;max-height:400px;object-fit:cover;border-radius:8px;margin-bottom:30px}
        .detail-item{margin-bottom:25px}
        .detail-label{font-weight:600;color:#555;margin-bottom:8px;font-size:14px}
        .detail-value{color:#333;font-size:16px;line-height:1.6}
        .wisata-title{font-size:28px;font-weight:700;color:#080E28;margin-bottom:10px}
        .button-group{display:flex;gap:10px;margin-top:30px}
        .btn{padding:12px 24px;border:none;border-radius:5px;cursor:pointer;font-size:14px;font-weight:600;text-decoration:none;display:inline-block;text-align:center}
        .btn-primary{background:#080E28;color:white}
        .btn-primary:hover{background:#0E163F}
        .btn-secondary{background:#95a5a6;color:white}
        .btn-secondary:hover{background:#7f8c8d}
        .info-badge{display:inline-block;background:#3498db;color:white;padding:5px 12px;border-radius:4px;font-size:14px}
    </style>
</head>
<body>
    <div class="header">
        <h1>Detail Wisata</h1>
    </div>

    <div class="container">
        <div class="detail-card">
            <img src="../img/<?php echo htmlspecialchars($wisata['gambar']); ?>" 
                 alt="<?php echo htmlspecialchars($wisata['nama_wisata']); ?>" 
                 class="wisata-image">

            <h2 class="wisata-title"><?php echo htmlspecialchars($wisata['nama_wisata']); ?></h2>

            <div class="detail-item">
                <div class="detail-label">Lokasi</div>
                <div class="detail-value"><?php echo htmlspecialchars($wisata['lokasi']); ?></div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Kategori</div>
                <div class="detail-value">
                    <span class="info-badge"><?php echo htmlspecialchars($wisata['nama_kategori'] ?: 'Tidak ada kategori'); ?></span>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Deskripsi</div>
                <div class="detail-value"><?php echo nl2br(htmlspecialchars($wisata['deskripsi'])); ?></div>
            </div>

            <div class="button-group">
                <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                <a href="edit_wisata.php?id=<?php echo $wisata['id_wisata']; ?>" class="btn btn-primary">Edit Wisata</a>
            </div>
        </div>
    </div>
</body>
</html>
