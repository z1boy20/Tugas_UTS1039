<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>About Me</title>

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
    font-size:32px;
    font-weight:bold;
}

.nav-link{
    color:white !important;
    margin-left:15px;
}

/* About */
.about{
    padding:120px 0;
}

.card-about{
    background:rgba(255,255,255,.15);
    backdrop-filter:blur(20px);
    border:none;
    border-radius:30px;
    padding:50px;
    box-shadow:0 15px 40px rgba(0,0,0,.2);
    color:white;
}

.profile{
    width:250px;
    height:250px;
    object-fit:cover;
    border-radius:50%;
    border:8px solid white;
    box-shadow:0 10px 30px rgba(0,0,0,.3);
}

h1{
    font-size:55px;
    font-weight:bold;
}

.biodata p{
    margin-bottom:10px;
    font-size:18px;
}

.sosmed a{
    width:55px;
    height:55px;
    background:white;
    color:#0d6efd;
    border-radius:50%;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    font-size:25px;
    margin-right:10px;
    transition:.4s;
}

.sosmed a:hover{
    transform:translateY(-8px);
}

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
<a class="nav-link active" href="#">About</a>
</li>

<li class="nav-item">
<a class="nav-link" href="kontak.php">Kontak</a>
</li>

</ul>

</div>
</div>
</nav>


<section class="about">

<div class="container">

<div class="card card-about">

<div class="row align-items-center">

<div class="col-md-4 text-center">

<img src="img/Gambar_3.jpeg" class="profile">

<h3 class="mt-4">
M. Aziz Al Fauzi
</h3>

<p>
Mahasiswa Sistem Informasi
</p>

</div>

<div class="col-md-8">

<h1>Tentang Saya</h1>

<p class="mt-4">
Halo, saya M. Aziz Al Fauzi. Saya merupakan mahasiswa yang memiliki minat di bidang teknologi dan pengembangan website. Saya sedang mempelajari HTML, CSS, Bootstrap, PHP dan MySQL untuk membuat website yang modern dan responsif.
</p>

<hr>

<h3 class="mb-4">
Biodata
</h3>

<div class="biodata">

<p><b>Nama :</b> M. Aziz Al Fauzi</p>

<p><b>Jenis Kelamin :</b> Laki-laki</p>

<p><b>Umur :</b> 20 Tahun</p>

<p><b>Status :</b> Mahasiswa</p>

<p><b>Jurusan :</b> Sistem Informasi</p>

<p><b>Alamat :</b> Nganjuk, Jawa Timur</p>

</div>

<hr>

<h3 class="mb-4">
Media Sosial
</h3>

<div class="sosmed">

<a href="#">
<i class="fa-brands fa-facebook-f"></i>
</a>

<a href="#">
<i class="fa-brands fa-instagram"></i>
</a>

<a href="#">
<i class="fa-brands fa-whatsapp"></i>
</a>

<a href="#">
<i class="fa-brands fa-github"></i>
</a>

</div>

<div class="mt-5">

<a href="kontak.php"
class="btn btn-light rounded-pill px-4 py-2">
Hubungi Saya
</a>

</div>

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
