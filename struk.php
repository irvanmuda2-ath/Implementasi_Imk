<?php
include 'koneksi.php';

$query = mysqli_query($conn,
"SELECT * FROM pesanan ORDER BY id DESC LIMIT 1");

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Struk Pembelian</title>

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

<div class="receipt-box">

<h1 class="text-center mb-4">
Struk Pembelian
</h1>

<hr>

<h4>
<?php echo $data['nama_produk']; ?>
</h4>

<p>
Harga : Rp <?php echo number_format($data['harga']); ?>
</p>

<p>
Metode : <?php echo $data['metode']; ?>
</p>

<p>
Tanggal : <?php echo $data['tanggal']; ?>
</p>

<p class="fw-bold text-success">
Status : LUNAS
</p>

<a href="index.php" class="btn btn-danger w-100">
Kembali ke Beranda
</a>

</div>

</div>

</body>
</html>