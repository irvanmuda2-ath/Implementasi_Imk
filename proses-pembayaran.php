<?php
include 'koneksi.php';

$nama = $_POST['nama_produk'];
$harga = $_POST['harga'];
$metode = $_POST['metode'];

mysqli_query($conn,
"INSERT INTO pesanan(nama_produk,harga,metode,tanggal)
VALUES(
'$nama',
'$harga',
'$metode',
NOW()
)");

header("Location:struk.php");
?>