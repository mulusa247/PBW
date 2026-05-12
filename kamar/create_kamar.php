<?php
require_once "../koneksi.php";

$result = mysqli_query($conn, "SELECT * FROM kamar ORDER BY id");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Form Tambah Kamar</h2>
    <form action="kamar.php" method="post">  
        <label for="nomor">Nomor Kamar : </label><br>
        <input type="text" name="nama" id=""><br>
        <label for="tipe_kamar">Tipe kamar : </label><br>
        <select name="">Tipe Kamar</select><br>
        <label for="harga">Harga Kamar/Malam : </label><br>
        <input type="text" name="harga" id=""><br>
        
            <?php
            while ($opsi = mysqli_fetch_assoc($result)) {
            ?>
            <option value="<?= htmlspecialchars($opsi['id']) ?>"><?= htmlspecialchars($opsi['nama']) ?></option>
            <?php } ?>
        </select>
        <br>
        <input type="submit" value="Simpan">
        <a href="/PBW/kamar/kamar.php">Batal</a>
    </form>
</body>

</html>