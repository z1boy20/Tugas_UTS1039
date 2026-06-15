<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Home</title>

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
overflow-x:hidden;
}

/* Navbar */
.navbar{
background:rgba(255,255,255,.1)!important;
backdrop-filter:blur(15px);
}

.navbar-brand{
font-size:32px;
font-weight:bold;
color:white !important;
}

.nav-link{
color:white !important;
margin-left:15px;
}

.btn-login{
background:white;
color:#0d6efd;
border-radius:15px;
padding:10px 25px;
font-weight:bold;
}

/* Hero */
.hero{
min-height:100vh;
display:flex;
align-items:center;
}

.hero h1{
font-size:70px;
font-weight:bold;
color:white;
}

.hero h1 span{
color:yellow;
}

.hero p{
color:white;
font-size:20px;
margin:25px 0;
}

.btn-custom{
padding:15px 35px;
border-radius:50px;
font-size:18px;
font-weight:bold;
transition:.4s;
}

.btn-custom:hover{
transform:translateY(-5px);
box-shadow:0 10px 25px rgba(0,0,0,.3);
}

.hero img{
animation:float 3s ease-in-out infinite;
}

@keyframes float{
0%{
transform:translateY(0);
}
50%{
transform:translateY(-20px);
}
100%{
transform:translateY(0);
}
}

/* Card */
.card-feature{
border:none;
border-radius:25px;
transition:.4s;
box-shadow:0 10px 30px rgba(0,0,0,.1);
}

.card-feature:hover{
transform:translateY(-10px);
}

.icon{
width:90px;
height:90px;
background:#0d6efd;
color:white;
border-radius:50%;
display:flex;
align-items:center;
justify-content:center;
font-size:35px;
margin:auto;
}

section{
padding:100px 0;
}

</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
<div class="container">

<a class="navbar-brand" href="#">MY WEB</a>

<button class="navbar-toggler bg-light"
type="button"
data-bs-toggle="collapse"
data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">
<li class="nav-item">
<a class="nav-link active" href="#">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="portofolio.php">Portofolio</a>
</li>

<li class="nav-item">
<a class="nav-link" href="about.php">About</a>
</li>

<li class="nav-item">
<a class="nav-link" href="kontak.php">Kontak</a>
</li>
</ul>

<a href="login.php" class="btn btn-light btn-login ms-3">
Login
</a>

</div>
</div>
</nav>


<!-- Hero -->
<section class="hero">
<div class="container">

<div class="row align-items-center">

<div class="col-md-6">

<h1>
Selamat Datang<br>
Wujudkan <span>Solusi</span>
</h1>

<p>
Selamat datang di website portofolio saya.
Berisi berbagai tugas dan project yang telah dibuat menggunakan HTML, CSS, Bootstrap dan PHP.
</p>

<a href="portofolio.php" class="btn btn-warning btn-custom">
Lihat Portofolio
</a>

</div>

<div class="col-md-6 text-center">

<img src="https://cdn-icons-png.flaticon.com/512/1055/1055687.png"
class="img-fluid"
width="450">

</div>

</div>

</div>
</section>


<!-- Fitur -->
<section class="bg-light">

<div class="container">

<h1 class="text-center fw-bold mb-5">
Mengapa Memilih Kami?
</h1>

<div class="row g-4">

<div class="col-md-4">

<div class="card card-feature p-4 text-center">

<div class="icon">
<i class="fa-solid fa-rocket"></i>
</div>

<h3 class="mt-4">
Cepat
</h3>

<p>
Proses cepat dan efisien untuk berbagai kebutuhan website.
</p>

</div>
</div>


<div class="col-md-4">

<div class="card card-feature p-4 text-center">

<div class="icon">
<i class="fa-solid fa-shield-halved"></i>
</div>

<h3 class="mt-4">
Aman
</h3>

<p>
Keamanan dan kualitas menjadi prioritas utama.
</p>

</div>
</div>


<div class="col-md-4">

<div class="card card-feature p-4 text-center">

<div class="icon">
<i class="fa-solid fa-code"></i>
</div>

<h3 class="mt-4">
Modern
</h3>

<p>
Tampilan elegan dan responsive untuk semua perangkat.
</p>

</div>
</div>

</div>

</div>

</section>


<!-- Footer -->
<footer class="bg-dark text-center text-white p-4">

<h5>MY WEB</h5>

<p>
© 2026 All Rights Reserved
</p>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>