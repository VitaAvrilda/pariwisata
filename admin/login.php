<?php
session_start();
include '../koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi!';
    } else {
        // Cek admin
        $username = mysqli_real_escape_string($koneksi, $username);
        $query = "SELECT * FROM admin WHERE username_admin = '$username' LIMIT 1";
        $result = mysqli_query($koneksi, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $admin = mysqli_fetch_assoc($result);
            
            if (md5($password) == $admin['password_admin']) {
                // Set session
                $_SESSION['admin_id'] = $admin['id_admin'];
                $_SESSION['admin_username'] = $admin['username_admin'];
                $_SESSION['is_admin'] = true;

                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Username atau Password salah';
            }
        } else {
            $error = 'Username atau Password salah';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin - Info Pariwisata</title>
<style>
body { font-family: Arial, sans-serif; background: #080E28; margin:0; padding:0; }
.container { width: 380px; background: #fff; margin: 100px auto; padding: 30px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.2);}
h2 { text-align:center; color:#080E28; margin-bottom:25px; }
label { display:block; margin-bottom:5px; }
input[type=text], input[type=password] { width:100%; padding:10px; margin-bottom:15px; border-radius:8px; border:1px solid #C5CEE0;}
input[type=submit] { width:100%; padding:10px; border:none; border-radius:8px; background:#080E28; color:#fff; cursor:pointer; }
input[type=submit]:hover { background:#0E163F; }
.message { text-align:center; color:red; margin-bottom:10px; }
.back-link { text-align:center; margin-top:10px;}
.back-link a { color:#080E28; text-decoration:none;}
.back-link a:hover { text-decoration:underline;}
</style>
</head>
<body>
<div class="container">
    <h2>Login Admin</h2>
    <?php if($error): ?>
        <div class="message"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <input type="submit" value="Login">
    </form>
    <div class="back-link">
        <a href="../login.php">← Kembali ke halaman user</a>
    </div>
</div>
</body>
</html>
