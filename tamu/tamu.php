<?php
require_once "../koneksi.php";

$sql = "SELECT * FROM tamu";
$result = mysqli_query($conn, $sql);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelas</title>
    <script>
        function confirmationDelete(id) {
            if (confirm("Apakah anda yakin?")) {
                window.location.href = "delete_tamu.php?id=" + id;
            }
        }
    </script>
</head>

<body>
    <h1>Data Tamu</h1>
    <a href="../../">Home</a>
    <a href="../create_tamu.php">Tambah Tamu</a><br>
    <table border="1">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nama</th>
                <th>No KTP</th>
                <th>No HP</th>
                <th>No Alamat</th>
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
                    <td><a href="tamu.php?id=<?= htmlspecialchars($row['nama']) ?>"><?= htmlspecialchars($row['nama']) ?></a></td>
                    <td><a href="tamu.php?id=<?= htmlspecialchars($row['no_ktp']) ?>"><?= htmlspecialchars($row['no_ktp']) ?></a></td>
                    <td><a href="tamu.php?id=<?= htmlspecialchars($row['no_hp']) ?>"><?= htmlspecialchars($row['no_hp']) ?></a></td>
                    <td><a href="tamu.php?id=<?= htmlspecialchars($row['alamat']) ?>"><?= htmlspecialchars($row['alamat']) ?></a></td>
                    <td><a href="edit_tamu.php?i(=<?= $row['id'] ?>)">Edit</a>|<a href="#" onclick="confirmationDelete(<?= $row['id'] ?>)">Hapus</a></td>
                <?php } ?>
                </tr>
        </tbody>
    </table>
</body>

</html>