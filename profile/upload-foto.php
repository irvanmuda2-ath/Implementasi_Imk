<?php
include 'koneksi.php';

$namaFile = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

move_uploaded_file($tmp,
"profile/upload/".$namaFile);

mysqli_query($conn,
"UPDATE users SET foto='$namaFile' WHERE id=1");

header("Location:profile.php");
?>