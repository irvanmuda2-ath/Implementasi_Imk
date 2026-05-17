<?php
include 'koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn,
"SELECT * FROM produk WHERE id='$id'");

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Detail Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

<div class="container mt-5">

<div class="row">

<div class="col-md-6">
    <img src="assets/products/<?php echo $data['gambar']; ?>" class="img-fluid rounded">
</div>

<div class="col-md-6">
    <h2><?php echo $data['nama_produk']; ?></h2>

    <p class="text-danger fw-bold">
        Rp <?php echo number_format($data['harga']); ?>
    </p>

    <p>
        ⭐ <?php echo $data['rating']; ?>
    </p>

    <a href="index.php" class="btn btn-dark">
        Kembali
    </a>
</div>

</div>

</div>

</body>
</html>