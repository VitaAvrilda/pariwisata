<?php
session_start();
include "koneksi.php"; 

$error = "";
$success = "";

if (isset($_POST['daftar'])) {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($username == "" || $email == "" || $no_hp == "" || $password == "") {
        $error = "Semua field harus diisi!";
    }

    elseif ($password != $confirm) {
        $error = "Password dan konfirmasi tidak cocok!";
    }
    else {

        $sql = "SELECT * FROM users WHERE email = '$email'";
        $query = mysqli_query($koneksi, $sql);
        $cek = mysqli_fetch_assoc($query);

        if ($cek) {
            $error = "Email sudah terdaftar!";
        } else {

            $pass = md5($password);
            $sql2 = "INSERT INTO users (username, email, no_hp, password, role)
                     VALUES ('$username', '$email', '$no_hp', '$pass', 'user')";

            if (mysqli_query($koneksi, $sql2)) {
                // Registrasi berhasil → langsung redirect ke login
                header("Location: login.php?success=1");
                exit;
            } else {
                $error = "Terjadi kesalahan saat registrasi!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Info Pariwisata</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #080E28;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 380px;
            background: #fff;
            margin: 80px auto;
            padding: 30px 25px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #080E28;
            margin-bottom: 25px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #1F2A44;
            font-size: 14px;
        }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #C5CEE0;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
        }
        input[type="submit"] {
            width: 100%;
            background: #080E28;
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background: #0E163F;
        }
        .message {
            text-align: center;
            color: red;
            margin-bottom: 10px;
        }
        .login-link {
            text-align: center;
            margin-top: 10px;
        }
        .login-link a {
            color: #080E28;
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Registrasi</h2>

        <?php if ($error != "") { ?>
            <div class="message"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" required>
            
            <label>Email</label>
            <input type="email" name="email" required>
            
            <label>No. HP</label>
            <input type="text" name="no_hp" required>
            
            <label>Password</label>
            <input type="password" name="password" required>
            
            <label>Konfirmasi Password</label>
            <input type="password" name="confirm_password" required>
            
            <input type="submit" name="daftar" value="Daftar">
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </div>
    </div>
</body>
</html>
