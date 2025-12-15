<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

$kategori_result = mysqli_query($koneksi, "SELECT * FROM kategori");
$kategori_list = [];
while ($row = mysqli_fetch_assoc($kategori_result)) {
    $kategori_list[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_wisata = trim($_POST['nama_wisata']);
    $lokasi = trim($_POST['lokasi']);
    $id_kategori = intval($_POST['id_kategori']);
    $deskripsi = trim($_POST['deskripsi']);
    
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $file_tmp = $_FILES['gambar']['tmp_name'];
        $file_name = basename($_FILES['gambar']['name']);
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg','jpeg','png','gif'];
        
        if (!in_array($file_ext, $allowed_ext)) {
            $error = "Ekstensi file tidak diperbolehkan. Gunakan JPG, JPEG, PNG, atau GIF.";
        } else {
            $upload_dir = '../img/';
            $target_file = $upload_dir . $file_name;
            if (!move_uploaded_file($file_tmp, $target_file)) {
                $error = "Gagal mengupload file gambar.";
            }
        }
    } else {
        $error = "Silakan pilih file gambar.";
    }

    if (empty($nama_wisata) || empty($lokasi) || empty($deskripsi)) {
        $error = "Semua field harus diisi!";
    }

    if ($error == '') {
        $sql = "INSERT INTO wisata (nama_wisata, lokasi, id_kategori, deskripsi, gambar)
                VALUES ('$nama_wisata', '$lokasi', '$id_kategori', '$deskripsi', '$file_name')";
        if (mysqli_query($koneksi, $sql)) {
            $success = "Wisata berhasil ditambahkan!";
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Terjadi kesalahan: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Tempat Wisata Baru</title>
<style>
    body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 0; }
    .container { max-width: 600px; margin: 50px auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);}
    h1 { text-align: center; margin-bottom: 20px; }
    .form-group { margin-bottom: 15px; }
    label { display: block; margin-bottom: 5px; font-weight: bold; }
    input[type="text"], select, textarea, input[type="file"] { width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc; }
    textarea { resize: vertical; min-height: 100px; }
    .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
    .btn-primary { background: #27ae60; color: #fff; }
    .btn-primary:hover { background: #229954; }
    .btn-secondary { background: #95a5a6; color: #fff; text-decoration: none; display: inline-block; text-align: center; }
    .btn-secondary:hover { background: #7f8c8d; }
    .message { padding: 10px; margin-bottom: 15px; border-radius: 5px; }
    .error { background: #fee; color: #c00; border: 1px solid #fcc; }
    .success { background: #efe; color: #0a0; border: 1px solid #cfc; }
</style>
</head>
<body>
<div class="container">
    <h1>Tambah Tempat Wisata Baru</h1>
    <?php if($error): ?>
        <div class="message error"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="message success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nama Wisata *</label>
            <input type="text" name="nama_wisata" required>
        </div>
        <div class="form-group">
            <label>Lokasi *</label>
            <input type="text" name="lokasi" required>
        </div>
        <div class="form-group">
            <label>Kategori *</label>
            <select name="id_kategori" required>
                <option value="">Pilih Kategori</option>
                <?php foreach($kategori_list as $kat): ?>
                    <option value="<?php echo $kat['id_kategori']; ?>"><?php echo htmlspecialchars($kat['nama_kategori']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Deskripsi *</label>
            <textarea name="deskripsi" required></textarea>
        </div>
        <div class="form-group">
            <label>Gambar *</label>
            <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.gif" required>
        </div>
        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="dashboard.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
</body>
</html>
