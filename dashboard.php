<?php
session_start();
if(!isset($_SESSION['user'])) header("Location: login.php");

if($_SESSION['role'] == 'admin'){
    header("Location: admin_dashboard.php");
} else if($_SESSION['role'] == 'kasir'){
    header("Location: kasir.php");
} else {
    header("Location: login.php");
}
?>