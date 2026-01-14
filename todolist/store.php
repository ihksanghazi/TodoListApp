<?php
session_start();
include '../config/koneksi.php';

$title = $_POST['title'];
$user_id = $_SESSION['user_id'];

mysqli_query($conn, "
    INSERT INTO todolists (user_id, title)
    VALUES ($user_id, '$title')
");

header("Location: index.php");
