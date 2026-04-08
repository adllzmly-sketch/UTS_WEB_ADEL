<?php 
session_start();
include "koneksi.php";
?>

<?php if(isset($_SESSION['kode'])){ ?>
<div id="popupNotif" class="popup">
    Pengaduan berhasil dikirim!<br>
    Kode kamu: <b><?= $_SESSION['kode']; ?></b><br><br>
    <button onclick="closePopup()" class="btn btn-light btn-sm">OK</button>
</div>
<?php unset($_SESSION['kode']); } ?>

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

.custom-navbar {
    background: linear-gradient(45deg, #800000, #b30000);
}

.card {
    border-radius: 15px;
    background: #ffffff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.btn-danger {
    background: linear-gradient(45deg, #ff1a1a, #800000);
    border: none;
}

.btn-danger:hover {
    opacity: 0.9;
}

h4 {
    color: #b30000;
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
.card {
    border: 5px solid #dee2e6 !important;
    box-shadow: 0 0 15px rgba(255,255,255,0.4);
}
.btn {
    box-shadow: 0 0 10px rgba(255,255,255,0.8); /* glow putih */
    transition: 0.3s;
}

.btn:hover {
    box-shadow: 0 0 20px rgba(255,255,255,1); /* makin terang pas hover */
}

.popup {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    
    background: #b30000;
    color: white;

    padding: 20px 30px;
    border-radius: 12px;
    text-align: center;
    font-weight: bold;

    box-shadow: 0 0 20px rgba(0,0,0,0.4);
    z-index: 9999;
}

.popup button {
    border: none;
    padding: 6px 15px;
    border-radius: 6px;
    font-weight: bold;
}
</style>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<nav class="navbar navbar-expand-lg navbar-dark fixed-top custom-navbar">
  <div class="container justify-content-center">
    <a class="navbar-brand fw-bold" href="#">
        Pengaduan Masyarakat Desa Kahiyangan
    </a>
  </div>
</nav>
	<div class="text-center text-white mt-4">
		<h2>💬 Layanan Pengaduan Masyarakat 💬</h2>
		<p class="mb-1">Laporkan Keluhan Anda Sekarang</p>
		<p class="mt-0">Kami Siap Menampung dan Menindaklanjuti Laporan Anda</p>
	</div>

<div class="container mt-5">

<div class="card shadow p-4">
    <h4 class="mb-3 text-center">📝 Form Pengaduan</h4>

    <form method="POST" enctype="multipart/form-data" autocomplete="off">
        <input type="text" name="nama" class="form-control mb-2" placeholder="Nama" autocomplete="off">
        
        <textarea name="isi" class="form-control mb-2" placeholder="Isi pengaduan" required style="resize: none;"></textarea>
        
        <input type="file" name="bukti" class="form-control mb-2">
        
        <button name="kirim" class="btn btn-danger">Kirim</button>
    </form>
</div>

<?php
if(isset($_POST['kirim'])){
    $nama = $_POST['nama'];
    $isi = $_POST['isi'];
    $file = $_FILES['bukti']['name'];

    move_uploaded_file($_FILES['bukti']['tmp_name'], "bukti/".$file);

    $kode = uniqid();

    mysqli_query($conn,"INSERT INTO pengaduan 
    (nama, isi, bukti, status, tanggal, kode)
    VALUES
    ('$nama','$isi','$file','Diproses',NOW(),'$kode')");

    // simpan ke session
    $_SESSION['kode'] = $kode;

    // redirect (biar ga double insert)
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}
?>
    


<div class="d-flex justify-content-between mt-4">
    <!-- kiri -->
    <a href="index.php" class="btn btn-danger">
        ⬅ Kembali
    </a>

    <!-- kanan -->
    <a href="cek_status.php" class="btn btn-danger">
        🔍 Cek Status
    </a>
</div>
</div> <!-- container ditutup di sini -->

<script>
function closePopup(){
    document.getElementById("popupNotif").style.display = "none";
}
</script>