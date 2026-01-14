<?php
include '../config/koneksi.php';
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM todolists WHERE id=$id");
header("Location: index.php");
