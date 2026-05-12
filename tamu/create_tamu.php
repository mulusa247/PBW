<?php
require_once "../koneksi.php";

$result = mysqli_query($conn, "SELECT * FROM tamu ORDER BY nama");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Form Tambah Tamu</h2>
    <form action="proses_create_tamu.php" method="post">  
        <label for="nama">Nama Lengkap : </label><br>
        <input type="text" name="nama" id=""><br>
        <label for="no_ktp">No KTP : </label><br>
        <input type="text" name="no_ktp" id=""><br>
        <label for="no_hp">No HP : </label><br>
        <input type="text" name="no_hp" id=""><br>
        <label for="alamat">Alamat : </label><br>
        <input type="text" name="alamat" id="">
            <?php
            while ($opsi = mysqli_fetch_assoc($result)) {
            ?>
            <?php } ?>
        </select>
        <br>
        <input type="submit" value="Simpan">
        <a href="/PBW/tamu/tamu.php">Batal</a>
    </form>
</body>

</html>