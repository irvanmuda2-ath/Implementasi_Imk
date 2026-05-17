<?php

session_start();
include 'koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location:login.php");
}

$user = mysqli_query($conn, "SELECT * FROM users LIMIT 1");
$data = mysqli_fetch_assoc($user);

if(isset($_GET['cari'])){

    $cari = $_GET['cari'];

    $produk = mysqli_query($conn,
    "SELECT * FROM produk
    WHERE nama_produk LIKE '%$cari%'");

}else{

    $produk = mysqli_query($conn,
    "SELECT * FROM produk");

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Island Cake</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="preconnect"
href="https://fonts.googleapis.com">

<link rel="preconnect"
href="https://fonts.gstatic.com"
crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="sidebar">

<div class="text-center">

<img src="assets/logo.png" class="logo rounded-circle">

<h3 class="mt-3 fw-bold">
Island Cake
</h3>

<p>Sweet Dessert</p>

</div>

<hr>

<a href="index.php"
class="btn btn-light w-100 mb-2">

<i class="bi bi-house"></i>
Beranda

</a>

<a href="profile.php"
class="btn btn-light w-100 mb-2">

<i class="bi bi-person-circle"></i>
Profile

</a>

<a href="logout.php"
class="btn btn-danger w-100">

<i class="bi bi-box-arrow-right"></i>
Logout

</a>

<hr>

<h5>Alamat Toko</h5>

<p>
Jl. Anggrek Putih No.7
<br>
Cianjur, Jawa Barat
</p>

</div>

<div class="main">

<nav class="navbar navbar-expand-lg bg-white shadow-sm rounded-4 px-4 py-3 mb-4">

<div class="container-fluid">

<h4 class="fw-bold text-danger mb-0">
Dashboard Island Cake
</h4>

<div class="d-flex align-items-center gap-3">

<input type="time" class="form-control">

<img src="profile/upload/<?php echo $data['foto']; ?>"
width="50"
height="50"
class="rounded-circle object-fit-cover border border-3 border-danger">

</div>

</div>

</nav>

<div class="d-flex justify-content-between mb-4">

<form class="d-flex">

<input type="text"
name="cari"
class="form-control me-2"
placeholder="Cari produk...">

<button class="btn btn-dark">
Cari
</button>

</form>

</div>

<div class="row">

<?php while($p = mysqli_fetch_assoc($produk)){ ?>

<div class="col-md-4 mb-4">

<div class="card shadow border-0">

<img src="assets/products/<?php echo $p['gambar']; ?>"
class="card-img-top">

<div class="card-body">

<h5>
<?php echo $p['nama_produk']; ?>
</h5>

<p class="text-danger fw-bold">
Rp <?php echo number_format($p['harga']); ?>
</p>

<p>
⭐ <?php echo $p['rating']; ?>
</p>

<a href="detail.php?id=<?php echo $p['id']; ?>"
class="btn btn-danger w-100">

Detail Produk

</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>