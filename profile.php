<?php
include 'koneksi.php';

$user = mysqli_query($conn,
"SELECT * FROM users LIMIT 1");

$data = mysqli_fetch_assoc($user);

$pesanan = mysqli_query($conn,
"SELECT * FROM pesanan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">

</head>
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<body>

<div class="container mt-5">

<div class="profile-box">

<div class="text-center mb-4">

<img src="profile/upload/<?php echo $data['foto']; ?>"
class="profile-img mb-3">

<form action="upload-foto.php"
method="POST"
enctype="multipart/form-data">

</html>