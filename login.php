<!DOCTYPE html>
<html>
<head>
<title>Login Island Cake</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">

</head>
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">

<div class="card p-4 shadow border-0" style="width:400px;border-radius:20px;">

<div class="text-center">

<img src="assets/logo.png" class="logo mb-3">

<h2>Island Cake</h2>

<p class="text-muted">Login Customer</p>

</div>

<form action="proses-login.php" method="POST">

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control">
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control">
</div>

<button class="btn btn-danger w-100">
Login
</button>

</form>

</div>

</div>

</body>
</html>