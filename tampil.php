<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku  tamu</title>
</head>
<body>
    <h1>Buku tamu</h1>
    <a href="index.php">Kembali ke buku tamu</a><br>
    <h2>Buku tamu</h2>
    <a href="tampil.php">Lihat buku tamu</a>
    <hr>
    <?php
    include("connect.php");
    // tampilkan hasil
    $sql = "SELECT * FROM tamu_undangan";
    $result = $conn->query($sql);
    $No =1;
    if ($result->num_rows >0){
        while($row = $result->fetch_assoc()){
            echo "<br>".
            "No             :".$No++."<br>".
            "nama           :".$row["nama"]."<br>".
            "email          :".$row["email"]."<br>".
            "alamat         :".$row["alamat"]."<br>".
            "teman_mempelai :".$row["teman_mempelai"]."<br>".
            "keterangan     :".$row["keterangan"]."<br>";
        }
    }else{
        echo " 0 result";
    }
    $conn->close();
    ?>
</body>
</html>