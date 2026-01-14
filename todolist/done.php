<?php
include '../config/koneksi.php';
$id = $_GET['id'];

mysqli_query($conn, "UPDATE todolists SET is_done=1 WHERE id=$id");
header("Location: index.php");
