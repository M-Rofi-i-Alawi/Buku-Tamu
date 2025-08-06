<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu</title>
</head>
<body>
    <h1>Isi keterangan</h1>
    <hr>
    <form action="simpan.php" method="post" name="tamu_undangan">
        <label for=""></label>
        <input type="text" name="nama" placeholder="Nama" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="text" name="alamat" placeholder="Alamat" required><br>
        <input type="text" name="teman_mempelai" placeholder="Teman mempelai Pria/Wanita" required><br>
        <input type="text" name="keterangan" placeholder="Keterangan hadir/tidak" required><br>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>
