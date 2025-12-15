<?php
session_start();
include "koneksi.php";

$error = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = md5($_POST['password']); 

    if ($email == "" || $_POST['password'] == "") {
        $error = "Email dan password harus diisi!";
    } else {

        $sql = "SELECT * FROM users WHERE email = '$email'";
        $query = mysqli_query($koneksi, $sql);
        $user = mysqli_fetch_assoc($query);

        if ($user) {
            if ($password == $user['password']) {

                $_SESSION['user_id']  = $user['id_users'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email']    = $user['email'];
                $_SESSION['role']     = $user['role'];

                header("Location: home.php");
                exit;
            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Email tidak ditemukan!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Info Pariwisata</title>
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
            margin: 100px auto;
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
        input[type="text"], input[type="password"] {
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
        .register-link {
            text-align: center;
            margin-top: 10px;
        }
        .register-link a {
            color: #080E28;
            text-decoration: none;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">

        <h2>Login</h2>

        <?php if ($error != "") { ?>
            <div class="message"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST">
            <label>Email</label>
            <input type="text" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <input type="submit" name="login" value="Login">
        </form>

        <div class="register-link">
            Belum punya akun? <a href="register.php">Daftar di sini</a><br>
            <a href="home.php">Kembali ke beranda</a><br>
        </div>
    </div>
</body>
</html>
