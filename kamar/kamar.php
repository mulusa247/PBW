<?php
require_once "../koneksi.php";

$sql = "SELECT * FROM kamar";
$result = mysqli_query($conn, $sql);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kamar</title>
    <script>
        function confirmationDelete(id) {
            if (confirm("Apakah anda yakin?")) {
                window.location.href = "delete_kamar.php?id=" + id;
            }
        }
    </script>
</head>

<body>
    <h1>Data Tamu</h1>
    <a href="../">Home</a>
    <a href="../kamar/create_kamar.php">Tambah Kamar</a><br>
    <table border="1">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nomor Kamar</th>
                <th>Tipe</th>
                <th>Harga/Malam</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $nomor++;
            ?>
                <tr>
                    <td><?= $nomor ?></td>
                    <td><a href="kamar.php?id=<?= htmlspecialchars($row['nomor_kamar']) ?>"><?= htmlspecialchars($row['nomor_kamar']) ?></a></td>
                    <td><a href="kamar.php?id=<?= htmlspecialchars($row['tipe_kamar']) ?>"><?= htmlspecialchars($row['tipe_kamar']) ?></a></td>
                    <td><a href="kamar.php?id=<?= htmlspecialchars($row['harga_per_malam']) ?>"><?= htmlspecialchars($row['harga_per_malam']) ?></a></td>
                    <td><a href="kamar.php?id=<?= htmlspecialchars($row['status']) ?>"><?= htmlspecialchars($row['status']) ?></a></td>
                    <td><a href="edit_tamu.php?i(=<?= $row['id'] ?>)">Edit</a>|<a href="#" onclick="confirmationDelete(<?= $row['id'] ?>)">Hapus</a></td>
                <?php } ?>
                </tr>
        </tbody>
    </table>
</body>

</html>