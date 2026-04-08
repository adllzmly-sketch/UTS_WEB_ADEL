<?php 
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Cek Status</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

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

/* navbar */
.navbar {
    box-shadow: 0 2px 6px rgba(0,0,0,0.3);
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

/* card */
.card {
    border-radius: 15px;
    background: #ffffff;
    border: 5px solid #dee2e6; /* 🔥 pinggiran abu */
    box-shadow: 0 0 15px rgba(255,255,255,0.3);
}

/* button */
.btn-danger {
    background: linear-gradient(45deg, #ff1a1a, #800000);
    border: none;
    box-shadow: 0 0 10px white; /* 🔥 shadow putih */
}

.btn-danger:hover {
    opacity: 0.9;
}

/* input */
input.form-control {
    border: 2px solid #b30000 !important;
}
input.form-control:focus {
    border-color: #ff1a1a !important;
    box-shadow: 0 0 8px rgba(255, 26, 26, 0.7) !important;
}

/* judul */
h2, p {
    color: white;
}
.card {
    padding-top: 30px;
    padding-bottom: 30px;
}
.col-md-8 {
    padding-right: 20px;
}
</style>

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top custom-navbar">
  <div class="container justify-content-center">
    <a class="navbar-brand fw-bold" href="#">
        Status Laporan Pengaduan
    </a>
  </div>
</nav>

<!-- HEADER -->
<div class="text-center mt-4">
    <h2>🔍 Cek Status Pengaduan 🔍</h2>
    <p>Pantau Status Laporan Pengaduan Anda di Sini</p>
</div>

<!-- FORM -->
<div class="container mt-5" style="max-width:900px;">
    <div class="card p-4">

        <form method="GET">
            <input type="text" name="kode" class="form-control mb-3 text-center" placeholder="Masukkan kode pengaduan">
            <button class="btn btn-danger w-100">Cek</button>
        </form>

    </div>

<?php
if(isset($_GET['kode'])){
    $kode = $_GET['kode'];
    $data = mysqli_query($conn,"SELECT * FROM pengaduan WHERE kode='$kode'");

    if(mysqli_num_rows($data) == 0){
        echo "<div class='alert alert-danger mt-3'>Kode tidak ditemukan</div>";
    }

    while($d = mysqli_fetch_assoc($data)){
?>

    <div class="card p-3 mt-3">
    <div class="row align-items-center">
        
        <!-- KIRI -->
        <div class="col-md-8">
            <b><?= $d['nama'] ? $d['nama'] : 'Anonim' ?></b><br><br>
            <?= $d['isi'] ?><br><br>

            Status :
			<span class="badge px-4 py-2 bg-<?= $d['status']=='Selesai'?'success':'warning' ?>">
				<?= $d['status'] ?>
			</span>
        </div>

        <!-- KANAN -->
        <div class="col-md-4 text-center">
            <?php if($d['bukti']){ ?>
                <img src="bukti/<?= $d['bukti'] ?>" width="120" class="rounded shadow">
            <?php } ?>
        </div>

    </div>
</div>

<?php 
    }
}
?>

<!-- BUTTON BALIK -->
<div class="text-center mt-4 mb-5">
    <a href="laporan.php" class="btn btn-danger px-5">⬅ Kembali</a>
</div>

</div>

</body>
</html>