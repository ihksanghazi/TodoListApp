<?php
session_start();
include '../config/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM users WHERE username='$username'")
);

if ($user && password_verify($password, $user['password'])) {

    $_SESSION['login'] = true;
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['name'] = $user['name'];

    header("Location: ../dashboard/index.php");
    exit;
} else {

    // simpan pesan error ke session
    $_SESSION['error'] = "Username atau password salah!";

    // kembali ke halaman login
    header("Location: login.php");
    exit;
}
