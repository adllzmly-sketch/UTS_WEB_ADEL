<?php 
session_start();
include "koneksi.php";

?>

<!-- CSS -->
<style>
body {
    background: linear-gradient(
        to bottom,
        #ff1a1a 0%,
        #b30000 70%,
        #ff1a1a 100%
    );
    min-height: 100vh;
	
	padding-top: 70px;
}

.navbar {
    box-shadow: 0 2px 6px rgba(0,0,0,0.3);
}

textarea {
    resize: none;
}

custom-navbar {
    background: rgba(255, 26, 26, 0.3);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

.card {
    border-radius: 15px;
    background: #ffffff;
    border: 7px solid #dee2e6;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    transition: 0.3s;
}

.card {
    border: 5px solid #dee2e6 !important;
    box-shadow: 0 0 15px rgba(255,255,255,0.3);
}


.btn-danger {
    background: linear-gradient(45deg, #ff1a1a, #800000);
    border: none;
}

.btn-danger:hover {
    opacity: 0.9;
}

h4 {
    color: #ffffff;
    font-weight: bold;
}

h5 {
    color: #b30000;
    font-weight: bold;
}

input.form-control,
textarea.form-control {
    border: 2px solid #b30000 !important;
}

input.form-control:focus,
textarea.form-control:focus {
    border-color: #ff1a1a !important;
    box-shadow: 0 0 8px rgba(255, 26, 26, 0.7) !important;
}
.navbar-brand {
    color: #b30000 !important;
}
.custom-navbar {
    background: radial-gradient(
        ellipse at center,
        rgba(255, 255, 255, 0.8) 0%,
        rgba(255, 255, 255, 0.5) 20%,
        rgba(255, 26, 26, 0.3) 50%,
        rgba(255, 26, 26, 0.15) 80%,
        rgba(255, 26, 26, 0.05) 100%
    );
    backdrop-filter: blur(20px);
}

.card-step {
    transition: 0.3s;
    border: 2px solid #dee2e6; /* pinggiran merah */
}

.card-step:hover {
    transform: scale(1.05);
    box-shadow: 0 0 20px rgba(255, 255, 255, 0.8);
}

.card-step {
    position: relative;
}

/* ambil dari parent col */
.col-md-4:nth-child(1) .card-step::before {
    content: "📝";
}

.col-md-4:nth-child(2) .card-step::before {
    content: "🔑";
}

.col-md-4:nth-child(3) .card-step::before {
    content: "🔍";
}

/* style stikernya */
.card-step::before {
    position: absolute;
    top: -10px;
    right: -10px;
    background: white;
    border-radius: 50%;
    padding: 5px 8px;
    font-size: 17px;
}

.fitur-card {
    position: relative;
}

/* beda tiap card */
.icon1::before {
    content: "⚡";
}
.icon2::before {
    content: "🔒";
}
.icon3::before {
    content: "📊";
}

/* posisi kiri */
.fitur-card::before {
    position: absolute;
    top: -10px;
    left: -10px;
    background: white;
    border-radius: 50%;
    padding: 5px 8px;
    font-size: 17px;
}

.btn-danger {
    border: 5px solid #dee2e6 !important;
}
html, body {
    height: 100%;
    overflow: hidden;
}
</style>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<nav class="navbar navbar-expand-lg navbar-dark fixed-top custom-navbar">
  <div class="container justify-content-center">
    <a class="navbar-brand fw-bold" href="#">
        Layanan Pengaduan Masyarakat
    </a>
  </div>
</nav>
	<div class="text-center text-white mt-4">
		<h2>Selamat Datang di Layanan Pengaduan</h2>
		<p>Sampaikan Keluhan Anda Dengan Mudah dan Efisien</p>
	</div>
	
<!-- FITUR -->
<div class="container mt-5">
    <div class="row text-center text-white fitur-row">

        <div class="col-md-4">
		<div class="card p-3 text-dark fitur-card icon1">
                <h5>Cepat</h5>
                <p>Laporan diproses dengan cepat</p>
            </div>
        </div>

        <div class="col-md-4">
		<div class="card p-3 text-dark fitur-card icon2">
                <h5>Aman</h5>
                <p>Data anda terjaga dengan baik</p>
            </div>
        </div>

        <div class="col-md-4">
		<div class="card p-3 text-dark fitur-card icon3">
                <h5>Transparan</h5>
                <p>Status bisa dicek kapan saja</p>
            </div>
        </div>

    </div>
</div>

<!-- CARA PAKAI (VERSI KEREN) -->
<div class="container mt-5 text-white">
    <h4 class="text-center mb-4">Cara Penggunaan :</h4>

    <div class="row text-center">

    <div class="col-md-4">
    <div class="card p-3 text-dark card-step">
        <h2 style="color:#b30000;">1</h2>
        <h5>Isi Laporan</h5>
        <p>Tulis keluhan anda dengan jelas</p>
    </div>
</div>

        <div class="col-md-4">
    <div class="card p-3 text-dark card-step">
        <h2 style="color:#b30000;">2</h2>
        <h5>Dapatkan Kode</h5>
        <p>Simpan kode laporan untuk cek status nanti</p>
    </div>
</div>

        <div class="col-md-4">
    <div class="card p-3 text-dark card-step">
        <h2 style="color:#b30000;">3</h2>
        <h5>Cek Status</h5>
        <p>Pantau perkembangan laporan anda kapan saja</p>
    </div>
</div>

    </div>
</div>

<div class="text-center mt-5 mb-5">
    <a href="laporan.php" class="btn btn-danger py-2" style="padding: 12px 100px;">
    <i class="fa-solid fa-pen"></i> Mulai Laporkan Pengaduan
</a>
</div>
}
?>