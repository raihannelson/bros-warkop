<?php
session_start();
include 'koneksi.php';

if(isset($_SESSION['admin'])) header("Location: admin_dashboard.php");

$err = "";
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $u = mysqli_real_escape_string($conn, $_POST['u']);
    $p = $_POST['p'];
    // Login sesuai permintaan kamu
    if($u == 'raihannelson' && $p == 'hanifj1mmy') {
        $_SESSION['admin'] = $u;
        header("Location: admin_dashboard.php");
    } else {
        $err = "Username/Password Salah!";
    }
}
?>
<!DOCTYPE html>
<html><body style="background:#1a1a1a; display:flex; justify-content:center; align-items:center; height:100vh; color:white; font-family:Arial;">
    <form method="POST" style="background:#222; padding:30px; border-radius:10px; width:300px; border:2px solid #FFC107;">
        <h2 style="color:#FFC107; text-align:center;">Admin Login</h2>
        <?php if($err) echo "<p style='color:red; text-align:center;'>$err</p>";?>
        <input type="text" name="u" placeholder="Username" value="raihannelson" style="width:100%; padding:10px; margin:10px 0; background:#333; color:white; border:1px solid #555;"><br>
        <input type="password" name="p" placeholder="Password" value="hanifj1mmy" style="width:100%; padding:10px; margin:10px 0; background:#333; color:white; border:1px solid #555;"><br>
        <button type="submit" style="width:100%; padding:10px; background:#FFD700; border:none; cursor:pointer; font-weight:bold;">MASUK</button>
    </form>
</body></html>