<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("location:login.php");
    exit;
}

$user_id = intval($_SESSION['user_id']);

// Ambil data user
$sql_user = "SELECT * FROM users WHERE id_users = $user_id";
$result_user = mysqli_query($koneksi, $sql_user);
$user = mysqli_fetch_assoc($result_user);

if (!$user) {
    session_destroy();
    header("location:login.php");
    exit;
}

$error = '';
$success = '';

// Update profile
if (isset($_POST['update_profile'])) {
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $email = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $no_hp = mysqli_real_escape_string($koneksi, trim($_POST['no_hp']));

    $sql_check = "SELECT * FROM users WHERE email='$email' AND id_users != $user_id";
    $res_check = mysqli_query($koneksi, $sql_check);

    if (mysqli_num_rows($res_check) > 0) {
        $error = "Email sudah digunakan oleh user lain!";
    } else {
        $sql_update = "UPDATE users SET username='$username', email='$email', no_hp='$no_hp' WHERE id_users=$user_id";
        if (mysqli_query($koneksi, $sql_update)) {
            $success = "Profile berhasil diperbarui!";
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            $result_user = mysqli_query($koneksi, "SELECT * FROM users WHERE id_users = $user_id");
            $user = mysqli_fetch_assoc($result_user);
        } else {
            $error = "Gagal memperbarui profile: " . mysqli_error($koneksi);
        }
    }
}

// Hitung jumlah favorit
$sql_fav = "SELECT COUNT(*) as total FROM favorit WHERE id_users = $user_id";
$res_fav = mysqli_query($koneksi, $sql_fav);
$row_fav = mysqli_fetch_assoc($res_fav);
$total_favorit = $row_fav['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile Saya - Info Pariwisata</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background-color:#0f1419;color:#fff}

header {
    background-color: #1a1f2e;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.header-title {
    font-size: 18px; 
    font-weight: 700;
    color: #fff; 
}

.header-icons {
    display: flex;
    gap: 20px; 
    align-items: center;
}

.header-icons a {
    color: #fff; 
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
}

.header-icons i {
    font-size: 23px;
    cursor: pointer;
    transition: color 0.3s;
}

.header-icons a:hover i {
    color: #7C9FD8; 
}

.container{padding:60px 30px;max-width:800px;margin:0 auto}
.profile-header{background-color:#1a1f2e;padding:30px;border-radius:12px;text-align:center;margin-bottom:30px}
.profile-avatar{width:120px;height:120px;background-color:#7C9FD8;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:48px;color:#0f1419}
.profile-name{font-size:28px;font-weight:700;margin-bottom:5px}
.profile-username{color:#ccc;font-size:16px;margin-bottom:15px}
.stats{display:grid;grid-template-columns:1fr;gap:20px;margin-bottom:30px}
.stat-card{background-color:#1a1f2e;padding:20px;border-radius:12px;text-align:center}
.stat-card i{font-size:36px;margin-bottom:10px;color:#7C9FD8}
.stat-card .number{font-size:32px;font-weight:700}
.stat-card .label{color:#ccc;font-size:14px}
.card{background-color:#1a1f2e;border-radius:12px;overflow:hidden;margin-bottom:30px}
.card-header{background-color:#7C9FD8;color:#0f1419;padding:20px;font-size:20px;font-weight:700}
.card-body{padding:30px}
.alert{padding:15px 20px;border-radius:8px;margin-bottom:20px}
.alert-success{background:#d4edda;color:#155724}
.alert-error{background:#f8d7da;color:#721c24}
.form-group{margin-bottom:20px}
.form-group label{display:block;margin-bottom:8px;font-weight:600;color:#fff}
.form-group input{width:100%;padding:12px;border-radius:8px;font-size:14px;border:2px solid #444;background-color:#111;color:#fff}
.form-group input:focus{outline:none;border-color:#7C9FD8}
.btn{padding:12px 30px;border:none;border-radius:8px;font-size:16px;font-weight:600;cursor:pointer;transition:all .3s}
.btn-primary{background-color:#7C9FD8;color:#0f1419}
.btn-primary:hover{background-color:#5E7ACD;transform:translateY(-2px)}
</style>
</head>
<body>
<header>
    <div class="header-title">Profile Saya</div>
    <div class="header-icons">
        <a href="home.php" title="Home"><i class="fa-solid fa-house"></i></a>
        <a href="favorit.php" title="Favorit Saya"><i class="fa-solid fa-heart"></i></a>
        <a href="logout.php" title="Logout"><i class="fa-solid fa-arrow-right-from-bracket"></i></a>
    </div>
</header>

<div class="container">
    <div class="profile-header">
        <div class="profile-avatar"><i class="fa-solid fa-user"></i></div>
        <h1 class="profile-name"><?= htmlspecialchars($user['username']) ?></h1>
        <p class="profile-username">@<?= htmlspecialchars($user['username']) ?></p>
    </div>

    <div class="stats">
        <div class="stat-card">
            <i class="fa-solid fa-heart"></i>
            <div class="number"><?= $total_favorit ?></div>
            <div class="label">Wisata Favorit</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><i class="fa-solid fa-user-circle"></i> Informasi Profile</div>
        <div class="card-body">
            <?php if($success): ?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= $success ?></div><?php endif; ?>
            <?php if($error): ?><div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= $error ?></div><?php endif; ?>
            <form method="post">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>
                <div class="form-group">
                    <label>No. HP</label>
                    <input type="tel" name="no_hp" value="<?= htmlspecialchars($user['no_hp']) ?>" required>
                </div>
                <button type="submit" name="update_profile" class="btn btn-primary">
                    <i class="fa-solid fa-save"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
