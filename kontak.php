<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kontak</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
background:linear-gradient(135deg,#0d6efd,#4facfe,#00f2fe);
min-height:100vh;
}

/* Navbar */
.navbar{
background:rgba(255,255,255,.1)!important;
backdrop-filter:blur(15px);
}

.navbar-brand{
color:white !important;
font-size:30px;
font-weight:bold;
}

.nav-link{
color:white !important;
margin-left:15px;
}

/* Kontak */
.kontak{
padding:100px 0;
}

.card-kontak{
background:rgba(255,255,255,.15);
backdrop-filter:blur(20px);
border:none;
border-radius:30px;
padding:50px;
color:white;
box-shadow:0 15px 40px rgba(0,0,0,.2);
}

.card-kontak h1{
font-size:55px;
font-weight:bold;
}

.form-control{
border-radius:15px;
padding:15px;
border:none;
}

textarea{
resize:none;
}

.btn-kirim{
border-radius:50px;
padding:12px 35px;
font-weight:bold;
}

/* Sosmed */
.sosmed a{
width:60px;
height:60px;
background:white;
color:#0d6efd;
display:inline-flex;
align-items:center;
justify-content:center;
border-radius:50%;
font-size:28px;
text-decoration:none;
margin-right:10px;
transition:.4s;
}

.sosmed a:hover{
transform:translateY(-8px);
}

/* Footer */
footer{
background:#111;
color:white;
text-align:center;
padding:20px;
}

</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
<div class="container">

<a class="navbar-brand" href="index.php">
MY WEB
</a>

<button class="navbar-toggler bg-light"
data-bs-toggle="collapse"
data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="index.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="portofolio.php">Portofolio</a>
</li>

<li class="nav-item">
<a class="nav-link" href="about.php">About</a>
</li>

<li class="nav-item">
<a class="nav-link active" href="#">Kontak</a>
</li>

</ul>

</div>
</div>
</nav>


<section class="kontak">

<div class="container">

<div class="card card-kontak">

<div class="row">

<div class="col-md-6">

<h1>Hubungi Saya</h1>

<p class="mt-4">
Silakan hubungi saya melalui form di bawah ini atau melalui media sosial.
</p>

<div class="mt-5">

<p><i class="fa-solid fa-phone"></i> +62433679768</p>

<p><i class="fa-solid fa-envelope"></i> Z1boy@gmail.com</p>

<p><i class="fa-solid fa-location-dot"></i> Nganjuk, Jawa Timur</p>

</div>

<div class="sosmed mt-4">

<a href="#">
<i class="fa-brands fa-whatsapp"></i>
</a>

<a href="#">
<i class="fa-brands fa-instagram"></i>
</a>

<a href="#">
<i class="fa-brands fa-facebook-f"></i>
</a>

<a href="#">
<i class="fa-brands fa-github"></i>
</a>

</div>

</div>

<div class="col-md-6">

<form>

<div class="mb-3">
<input type="text"
class="form-control"
placeholder="Nama Lengkap">
</div>

<div class="mb-3">
<input type="email"
class="form-control"
placeholder="Email">
</div>

<div class="mb-3">
<textarea rows="6"
class="form-control"
placeholder="Pesan"></textarea>
</div>

<button class="btn btn-light btn-kirim">
Kirim Pesan
</button>

</form>

</div>

</div>

</div>

</div>

</section>

<footer>

<h5>MY WEB</h5>

<p>
© 2026 All Rights Reserved
</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
```
