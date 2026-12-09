<?php
// Sesuaikan dengan nama database di phpMyAdmin kamu
$host = "localhost";
$user = "root";
$pass = "";
$db   = "bros_warkop"; 

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>