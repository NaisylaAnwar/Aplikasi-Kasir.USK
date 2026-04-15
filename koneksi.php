<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$user = "root";
$pass = ""; 
$db   = "kasir_db";

$conn = mysqli_connect($host, $user, $pass, $db);
?>