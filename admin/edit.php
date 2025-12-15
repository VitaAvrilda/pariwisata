<?php
session_start();
include '../koneksi.php'; 

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header('Location: dashboard.php');
    exit;
}

$sql = "SELECT * FROM wisata WHERE id_wisata = $id";
$result = mysqli_query($koneksi, $sql);
if (!$result || mysqli_num_rows($result) == 0) {
    header('Location: dashboard.php');
    exit;
}
$wisata = mysqli_fetch_assoc($result);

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
    $gambar = $wisata['gambar']; 

    if (isset($_FILES['gambar_file']) && $_FILES['gambar_file']['error'] == 0) {
        $upload_dir = '../img/'; 
        $file_tmp = $_FILES['gambar_file']['tmp_name'];
        $file_name = basename($_FILES['gambar_file']['name']);
        $target_file = $upload_dir . $file_name;

        if (move_uploaded_file($file_tmp, $target_file)) {
            $gambar = 'img/' . $file_name;
        } else {
            $error = 'Gagal mengupload gambar.';
        }
    }

    if (empty($nama_wisata) || empty($lokasi) || empty($deskripsi) || empty($gambar)) {
        $error = 'Semua field harus diisi!';
    }

    if (!$error) {
        $sql_update = "UPDATE wisata SET nama_wisata='$nama_wisata', lokasi='$lokasi', id_kategori=$id_kategori, deskripsi='$deskripsi', gambar='$gambar' WHERE id_wisata=$id";
        if (mysqli_query($koneksi, $sql_update)) {
            $success = 'Wisata berhasil diupdate!';
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Terjadi kesalahan saat mengupdate wisata: ' . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Data Wisata</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background-color:#f5f5f5}
.header{background:#080E28;color:white;padding:20px 40px}
.header h1{font-size:24px}
.container{max-width:800px;margin:30px auto;padding:0 20px}
.form-card{background:white;padding:30px;border-radius:8px;box-shadow:0 2px 4px rgba(0,0,0,0.1)}
.form-group{margin-bottom:20px}
label{display:block;margin-bottom:8px;font-weight:600;color:#333}
input[type="text"], select, textarea{width:100%;padding:10px;border:1px solid #ddd;border-radius:5px;font-size:14px;font-family:inherit}
textarea{resize:vertical;min-height:120px}
.button-group{display:flex;gap:10px;margin-top:30px}
.btn{padding:12px 24px;border:none;border-radius:5px;cursor:pointer;font-size:14px;font-weight:600;text-decoration:none;display:inline-block;text-align:center}
.btn-primary{background:#f39c12;color:white;flex:1}
.btn-primary:hover{background:#e67e22}
.btn-secondary{background:#95a5a6;color:white}
.btn-secondary:hover{background:#7f8c8d}
.message{padding:12px;border-radius:5px;margin-bottom:20px}
.error{background:#fee;color:#c00;border:1px solid #fcc}
.success{background:#efe;color:#0a0;border:1px solid #cfc}
.current-image{max-width:200px;border-radius:8px;margin-top:10px}
</style>
</head>
<body>
<div class="header"><h1>Edit Data Wisata</h1></div>
<div class="container">
    <div class="form-card">
        <?php if($error): ?><div class="message error"><?php echo $error; ?></div><?php endif; ?>
        <?php if($success): ?><div class="message success"><?php echo $success; ?></div><?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Wisata *</label>
                <input type="text" name="nama_wisata" value="<?php echo htmlspecialchars($wisata['nama_wisata']); ?>" required>
            </div>

            <div class="form-group">
                <label>Lokasi *</label>
                <input type="text" name="lokasi" value="<?php echo htmlspecialchars($wisata['lokasi']); ?>" required>
            </div>

            <div class="form-group">
                <label>Kategori *</label>
                <select name="id_kategori" required>
                    <option value="">Pilih Kategori</option>
                    <?php foreach($kategori_list as $kat): ?>
                        <option value="<?php echo $kat['id_kategori']; ?>" <?php echo $wisata['id_kategori']==$kat['id_kategori']?'selected':''; ?>>
                            <?php echo htmlspecialchars($kat['nama_kategori']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Deskripsi Singkat *</label>
                <textarea name="deskripsi" required><?php echo htmlspecialchars($wisata['deskripsi']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Gambar Saat Ini</label>
                <img src="../img/<?php echo htmlspecialchars($wisata['gambar']); ?>" class="current-image" alt="Current Image">
            </div>

            <div class="form-group">
                <label>Upload Gambar Baru</label>
                <input type="file" name="gambar_file" accept="image/*">
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="dashboard.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
