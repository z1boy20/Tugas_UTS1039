<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Portofolio</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>

body{
background:linear-gradient(135deg,#0d6efd,#4facfe,#00f2fe);
font-family:'Segoe UI',sans-serif;
}

/* Navbar */
.navbar{
background:rgba(255,255,255,.1)!important;
backdrop-filter:blur(15px);
}

.navbar-brand{
font-size:30px;
font-weight:bold;
color:white !important;
}

.nav-link{
color:white !important;
}

/* Judul */
.judul{
padding-top:120px;
text-align:center;
color:white;
}

.judul h1{
font-size:60px;
font-weight:bold;
}

.judul p{
font-size:20px;
}

/* Card */
.card-portfolio{
    border: none;
    border-radius: 25px;
    overflow: hidden;
    transition: .4s;
    box-shadow: 0 15px 30px rgba(0,0,0,.15);
    height: 100%; /* tinggi card sama */
}

.card-portfolio img{
    width: 100%;
    height: 250px; /* tinggi gambar sama */
    object-fit: cover;
}

.card-body{
    height: 240px; /* tinggi isi card sama */
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    text-align: center;
}

.btn-detail{
    border-radius: 50px;
    width: 170px;
    margin: auto;
}

/* Footer */
footer{
margin-top:100px;
background:#111;
color:white;
padding:30px;
text-align:center;
}

</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">

<a class="navbar-brand" href="home.php">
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
<a class="nav-link" href="home.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link active" href="#">Portofolio</a>
</li>

<li class="nav-item">
<a class="nav-link" href="about.php">About</a>
</li>

<li class="nav-item">
<a class="nav-link" href="kontak.php">Kontak</a>
</li>

</ul>

</div>

</div>
</nav>


<!-- Judul -->
<div class="container judul">
<h1>My Portfolio</h1>
<p>Project dan tugas yang pernah saya kerjakan</p>
</div>


<!-- Card -->
<div class="container mt-5">

<div class="row g-4">

<!-- Card 1 -->
<div class="col-md-6 col-lg-3">

    <div class="card card-portfolio">

        <img src="img/Gmr1.png" class="card-img-top">

        <div class="card-body text-center">

           <h3>Dasar HTML</h3>

<p>
Dasar HTML dan struktur halaman web sederhana menggunakan tag heading, paragraf, gambar, dan link.
</p>

            <a href="prak1_Ziboy.html" class="btn btn-primary btn-detail">
                <i class="fa-solid fa-eye"></i>
                Lihat Tugas
            </a>

        </div>

    </div>

</div>

<!-- Card 2 -->
<div class="col-md-6 col-lg-3">
    <div class="card card-portfolio">
        <img src="img/gmr2.png" class="card-img-top">

        <div class="card-body text-center">
            <h3>CSS</h3>

            

<p>
Membuat tabel, list, hyperlink, serta mengatur tampilan halaman web menggunakan HTML.
</p>
            
            <a href="Modul_2" class="btn btn-success btn-detail">
                <i class="fa-solid fa-eye"></i> 
                Lihat Tugas
            </a>
        </div>
    </div>
</div>

<!-- Card 3 -->
<div class="col-md-6 col-lg-3">
    <div class="card card-portfolio">
        <img src="img/gmr3.png" class="card-img-top">
        <div class="card-body text-center">
            <h3>Dasar PHP</h3>

            <p>Mengatur warna, font, background, dan layout website menggunakan CSS agar tampilan lebih menarik.</p>
            <a href="Modul_3" class="btn btn-danger btn-detail">
                <i class="fa-solid fa-eye"></i> 
                Lihat Tugas
            </a>
        </div>
    </div>
</div>

<!-- Card 4 -->
<div class="col-md-6 col-lg-3">
    <div class="card card-portfolio">
        <img src="img/gmr4.png" class="card-img-top">
        <div class="card-body text-center">

            <h3>Perulangan</h3>

            <p>Mempelajari variabel, operator, percabangan, dan perulangan dalam bahasa pemrograman PHP.</p>
            <a href="Modul_5" class="btn btn-warning btn-detail">
                <i class="fa-solid fa-eye"></i> 
                Lihat Tugas
            </a>
        </div>
    </div>
</div>

</div>

</div>


<footer>

<h4>MY WEB</h4>

<p>
© 2026 All Rights Reserved
</p>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>