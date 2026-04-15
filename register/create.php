<?php
include 'koneksi.php';

$nama     = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password']; 
$role     = $_POST['role'];

$sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('User berhasil didaftarkan!'); window.location='registrasi.php';</script>";
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>
