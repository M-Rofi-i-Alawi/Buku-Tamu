<?php
$hostname = "localhost";
$username = "root";
$password = "";
$db = "bukutamu";

$conn = mysqli_connect($hostname, $username, $password, $db);

if (!$conn) {
    die ("koneksi gagal untuk terhubung".mysqli_connect_error());
} 
?>
