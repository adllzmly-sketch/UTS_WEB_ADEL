<?php
session_start();
include "koneksi.php";

$user = $_POST['username'];
$pass = $_POST['password'];

$data = mysqli_query($conn,"SELECT * FROM admin WHERE username='$user'");
$d = mysqli_fetch_assoc($data);

if($d && $pass == $d['password']){
    $_SESSION['login'] = true;

    // notif sukses
    $_SESSION['notif'] = "Login berhasil";

    header("Location: admin/dashboard.php");
    exit;
}else{
    // notif gagal
    $_SESSION['notif'] = "Login gagal";

    header("Location: login.php");
    exit;
}