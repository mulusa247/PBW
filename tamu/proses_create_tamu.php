<?php
require_once "../koneksi.php";

$nama = mysqli_real_escape_string($conn, trim($_POST['nama']));
$no_ktp = mysqli_real_escape_string($conn, trim($_POST['no_ktp']));
$no_hp = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
$alamat = mysqli_real_escape_string($conn, trim($_POST['alamat']));

function ifEmpty($data, $input)
{
    if (empty($input)) {
        echo $data . " is required";
        exit();
    }
}

ifEmpty("nama", $nama);
ifEmpty("no_ktp", $no_ktp);
ifEmpty("no_hp", $no_hp);
ifEmpty("alamat", $alamat);


$sql = "INSERT INTO tamu (nama, no_ktp, no_hp, alamat) VALUES ('$_POST[nama]', '$_POST[no_ktp]', '$_POST[no_hp]', '$_POST[alamat]')";
if (mysqli_query($conn, $sql)) {
    header("Location: tamu.php");
}
