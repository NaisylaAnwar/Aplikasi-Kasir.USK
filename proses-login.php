<?php
include 'koneksi.phpx'; 

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");

if (mysqli_num_rows($query) > 0) {
    $data = mysqli_fetch_assoc($query);
   
    $_SESSION['login_stts'] = "oke";
    $_SESSION['user'] = $data['username'];
    $_SESSION['level'] = $data['role'];
   
    session_write_close();
    echo "<script>location.href='dashboard.php';</script>";
    exit();
} else {
    echo "<script>alert('Login Gagal!'); location.href='index.php';</script>";
}
?>
