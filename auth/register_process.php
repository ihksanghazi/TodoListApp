<?php
include '../config/koneksi.php';

$name = $_POST['name'];
$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

mysqli_query($conn, "
    INSERT INTO users (name, username, password)
    VALUES ('$name', '$username', '$password')
");

header("Location: login.php");
