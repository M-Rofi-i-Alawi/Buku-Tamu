<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku tamu</title>
</head>
<body>
    <h1>Buku tamu pernikahan</h1>
    <a href="index.php">Kembali ke buku tamu</a><br>
    <h2>Buku Tamu Undangan Pernikahan</h2>
    <a href="tampil.php">Lihat buku tamu</a>
<?php
include("connect.php");

$nama = $_POST['nama'] ?? '';
$email = $_POST['email'] ?? '';
$alamat = $_POST['alamat'] ?? '';
$teman_mempelai = $_POST['teman_mempelai'] ?? '';
$keterangan = $_POST['keterangan'] ?? '';

if ($nama && $email && $alamat && $teman_mempelai && $keterangan) {
    $sql = "INSERT INTO tamu_undangan (nama,email,alamat,teman_mempelai,keterangan) 
            VALUES ('$nama','$email','$alamat','$teman_mempelai','$keterangan')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green;'>✅ Data berhasil disimpan.</p>";
    } else {
        echo "<p style='color:red;'>❌ Error: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color:red;'>⚠️ Data tidak lengkap, silakan kembali ke <a href='index.php'>form</a>.</p>";
}

$conn->close();
?>


</body>
</html>