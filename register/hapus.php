<?php
include 'koneksi.php';
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM nama_tabel WHERE id = '$id'");
header("location:registrasi.php");
?>
