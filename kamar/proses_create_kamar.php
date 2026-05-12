<?php
require_once "../koneksi.php";

$nomor_kamar = mysqli_real_escape_string($conn, trim($_POST['nomor_kamar']));
$tipe_per_kamar = mysqli_real_escape_string($conn, trim($_POST['tipe_per_kamar']));
$harga_per_malam = mysqli_real_escape_string($conn, trim($_POST['harga_per_malam']));

function ifEmpty($data, $input)
{
    if (empty($input)) {
        echo $data . " is required";
        exit();
    }
}

ifEmpty("nomor_kamar", $nomor_kamar);
ifEmpty("tipe_per_kamar", $tipe_per_kamar);
ifEmpty("harga_per_malam", $harga_per_malam);


$sql = "INSERT INTO kamar (nomor_kamar, tipe_per_kamar, harga_per_malam) VALUES ('$_POST[nomor_kamar]', '$_POST[tipe_per_kamar]', '$_POST[harga_per_malam]'')";
if (mysqli_query($conn, $sql)) {
    header("Location: kamar.php");
}
