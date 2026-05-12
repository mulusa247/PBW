<?php
require_once "../koneksi.php";
$id = $_GET['id'];

$resulttamu = mysqli_query($conn, "SELECT * FROM tamu WHERE id='$id'");
$resulthasil = mysqli_query($conn, "SELECT * FROM tamu ORDER BY nama");
$resulttamu = mysqli_fetch_assoc($resulttamu);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Form Edit Tamu</h2>
    <form action="proses_edit_mahasiswa.php?id=<?= $id ?>" method="post">
        <label for="nama">Input Nama : </label>
        <input type="text" name="nama" id="" value="<?= $resultMhs['nama'] ?>"><br>
        <label for="no_ktp">Input No KTP : </label>
        <input type="text" name="no_ktp" id="" value="<?= $resultMhs['no_ktp'] ?>"><br>
        <label for="no_hp">Input No HP : </label>
        <input type="text" name="no_hp" id="" value="<?= $resultMhs['no_hp'] ?>"><br>
        <label for="alamat">Input Alamat : </label>
        <input type="text" name="alamat" id="" value="<?= $resultMhs['alamat'] ?>"><br>
        <select name="tamu">
            <?php
            while ($opsi = mysqli_fetch_assoc($resulthasil)) {
            ?>
                <option value="<?= htmlspecialchars($opsi['id']) ?>" <?php if ($opsi['id'] == $resulttamu['idKelas']) echo "selected" ?>><?= htmlspecialchars($opsi['nama']) ?></option>
            <?php } ?>
        </select>
        <br>
        <input type="submit" value="Simpan">
    </form>
</body>

</html>