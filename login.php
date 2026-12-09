<?php
session_start();
include 'koneksi.php';
if(isset($_SESSION['user'])) header("Location: dashboard.php");

$err = "";
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $u = mysqli_real_escape_string($conn, $_POST['u']);
    $p = mysqli_real_escape_string($conn, $_POST['p']);
    $q = mysqli_query($conn,"SELECT * FROM users WHERE username='$u' AND password='$p'");
    if(mysqli_num_rows($q) > 0) {
        $data = mysqli_fetch_assoc($q);
        $_SESSION['user'] = $data['username'];
        $_SESSION['role'] = $data['role'];
        header("Location: dashboard.php");
    } else {
        $err = "Username/Password Salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<title>Login - BRO'S WARKOP</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
*{box-sizing:border-box;}
body{background:#0A0A0C; display:flex; justify-content:center; align-items:center; min-height:100vh; margin:0; padding:16px; color:#FFF; font-family:'Segoe UI',Arial,sans-serif;}
.login-box{background:#141418; padding:32px 26px; border-radius:16px; width:100%; max-width:360px; border:1px solid #FF6B00; box-shadow:0 20px 50px rgba(0,0,0,0.7);}
.login-logo{display:block; max-height:76px; width:auto; margin:0 auto 12px; object-fit:contain;}
.login-box h2{color:#FF6B00; text-align:center; margin:0 0 18px; font-size:20px; letter-spacing:0.5px;}
.login-box input{width:100%; padding:12px; margin:8px 0; background:#1C1C22; color:#FFF; border:1px solid #2A2A34; border-radius:10px; font-size:14px;}
.login-box input:focus{outline:none; border-color:#FF6B00;}
.login-box button{width:100%; padding:12px; margin-top:10px; background:linear-gradient(135deg,#FF6B00,#FF8524); color:#FFF; border:none; cursor:pointer; font-weight:bold; border-radius:10px; font-size:15px;}
</style>
</head>
<body>
    <form method="POST" class="login-box">
        <img src="img/logo.jpg" alt="BRO'S WARKOP" class="login-logo">
        <h2>LOGIN STAFF</h2>
        <?php if($err) echo "<p style='color:#EF4444; text-align:center; margin:8px 0;'>$err</p>";?>
        <input type="text" name="u" placeholder="Username" required>
        <input type="password" name="p" placeholder="Password" required>
        <button type="submit">MASUK</button>
        <p style="font-size:12px; color:#888; margin-top:15px; text-align:center;">Admin: rainelchannel / Hanifj1mmy <br> Kasir: kasir01 / kasir123</p>
    </form>
</body></html>