<?php

session_start();
include "../koneksi.php";
if(!isset($_SESSION['login'])) header("Location: ../login.php");

// filter
$status = isset($_GET['status']) ? $_GET['status'] : '';
$query = "SELECT * FROM pengaduan";
if($status != ''){
    $query .= " WHERE status='$status'";
}
$data = mysqli_query($conn,$query);

// notif
$notif = mysqli_query($conn,"SELECT * FROM pengaduan WHERE status='Diproses'");
$jumlah = mysqli_num_rows($notif);
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    background: linear-gradient(
        to bottom,
        #ff1a1a 0%,
        #b30000 70%,
        #ff1a1a 100%
    );
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
	
	padding-top: 70px;
	

}

custom-navbar {
    background: rgba(255, 26, 26, 0.3);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

.navbar {
    box-shadow: 0 2px 6px rgba(0,0,0,0.3);
}


.card {
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 8px 20px rgba(0,0,0,0.4);
}

.btn-success {
    background: linear-gradient(45deg, #28a745, #145c2c);
    border: none;
}

.btn-danger {
    background: linear-gradient(45deg, #ff1a1a, #800000);
    border: none;
}

.card.border-merah {
    border: 4px solid #dee2e6  !important;
    box-shadow: 0 4px 15px rgba(179, 0, 0, 0.3);
}

.card.border-merah {
    justify-content: space-between !important;
    align-items: center !important;
    text-align: left !important;
}

.text-diproses {
    color: #ffc107;
    font-weight: bold;
}

.text-selesai {
    color: #28a745;
    font-weight: bold;
}
.link-semua {
    color: #dee2e6;
}

.link-semua:hover {
    color: #ffffff;
}

.link-diproses {
    color: #0056b3 !important;
}

.link-diproses:hover {
    color: #0056b3 !important;
    text-shadow: 0 0 8px rgba(30,144,255,1);
}

.link-selesai {
    color: #00ff7f;
}

.link-selesai:hover {
    color: #00ff7f;
    text-shadow: 0 0 8px rgba(0,255,127,1);
}

.btn:focus,
.btn:active {
    box-shadow: none !important;
    outline: none !important;
}

.table-custom {
    border: 4px solid #dee2e6 !important;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}
.table-custom {
    border-collapse: separate !important;
}

.table-custom td,
.table-custom th {
    border: 1px solid #b30000 !important;
}
.table-custom th {
    background: rgba(0,0,0,0.05);
}

.table-custom th {
    text-align: center;
    color: #b30000;
    background: rgba(0,0,0,0.3);
    font-weight: bold;
}
.table-custom td {
    text-align: center;
}

.judul-pengaduan {
    color: #b30000;
    text-shadow: 0 0 6px rgba(255,215,0,0.7);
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
.table-custom td {
    vertical-align: middle;
}
.navbar {
    height: 56px;
    display: flex;
    align-items: center;
}

.btn-no {
    background: #b30000 !important;
    color: white !important;
    border: none !important;
}
.popup {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    
    width: 320px; /* biar melebar */
    padding: 20px;
    border-radius: 12px;
    
    text-align: center;
    font-weight: bold;
    
    box-shadow: 0 0 20px rgba(0,0,0,0.4);
    z-index: 9999;
}

/* warna sukses */
.popup.success {
    background: #28a745;
    color: white;
}

/* warna gagal */
.popup.error {
    background: #dc3545;
    color: white;
}
</style>



<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<nav class="navbar navbar-expand-lg navbar-dark fixed-top custom-navbar">
  <div class="container position-relative">

    <!-- TEKS TENGAH (FIX BENERAN DI TENGAH) -->
    <a class="navbar-brand fw-bold position-absolute start-50 translate-middle-x" href="#">
        Dashboard Admin
    </a>

    <!-- KANAN -->
    <div class="ms-auto position-relative">
        <a href="#" class="btn btn-danger btn-sm" onclick="toggleLogout()">
            Logout <i class="fa-solid fa-right-from-bracket"></i>
        </a>

        <div id="confirmLogout" style="
            display:none;
            position:absolute;
            right:0;
            top:40px;
            background:white;
            padding:10px;
            border-radius:8px;
            box-shadow:0 4px 10px rgba(0,0,0,0.3);
            z-index:999;
            width:180px;
        ">
            <span style="color:black;">Yakin ingin keluar?</span><br>
            <a href="../logout.php" class="btn btn-success btn-sm mt-2 w-100">Yes</a>
            <button onclick="toggleLogout()" class="btn btn-no btn-sm mt-1 w-100">
				No
			</button>
        </div>
    </div>

</div>
</nav>

<?php if(isset($_SESSION['notif'])){ ?>
<div id="popupNotif" class="popup <?= $_SESSION['notif']=='Login berhasil' ? 'success' : 'error' ?>">
    <?= $_SESSION['notif']; ?>
</div>
<?php unset($_SESSION['notif']); } ?>

	<div class="text-center text-white mt-4">
	<h2>
    <i class="fa-solid fa-chart-column"></i> 
      Data Pengaduan   
    <i class="fa-solid fa-chart-column"></i>
</h2>
		<p>Berikut Adalah Daftar Laporan Warga Desa Kahiyangan Yang Telah Masuk Ke Dalam Sistem</p>
	</div>


<div class="container mt-4">


<div class="card p-3 mb-3 border-merah">
    <div class="d-flex justify-content-between align-items-center w-100">
        <span class="judul-pengaduan">
    📌 Pengaduan Belum Diproses : <?= $jumlah ?> laporan
</span>
        </div>
</div>

<a href="?" class="link-semua">Semua</a> |
<a href="?status=Diproses" class="link-diproses">Diproses</a> |
<a href="?status=Selesai" class="link-selesai">Selesai</a>

<table class="table table-bordered table-hover bg-white table-custom"><tr>
<th>Nama</th>
<th>Laporan Pengaduan</th>
<th>Bukti</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php while($d = mysqli_fetch_assoc($data)){ ?>
<tr id="<?= $d['id'] ?>">
<td><?= $d['nama'] ?></td>
<td style="max-width:300px; white-space:normal; word-wrap:break-word;">
    <?= $d['isi'] ?>
</td>
<td>
<?php if($d['bukti']){ ?>
<img src="../bukti/<?= $d['bukti'] ?>" width="90">
<?php } ?>
</td>
<td>
    <span class="<?= $d['status']=='Selesai' ? 'text-selesai' : 'text-diproses' ?>">
    <?= $d['status'] ?>
</span>
</td>
<td>
    <a href="update_status.php?id=<?= $d['id'] ?>#<?= $d['id'] ?>" 
	class="btn btn-success btn-sm">
       Konfirmasi
    </a>
</td>
</tr>
<?php } ?>

</table>

</div>

<script>
function toggleLogout() {
    var x = document.getElementById("confirmLogout");
    x.style.display = (x.style.display === "block") ? "none" : "block";
}

function toggleLogout() {
    var x = document.getElementById("confirmLogout");
    x.style.display = (x.style.display === "block") ? "none" : "block";
}

function closePopup(){
    document.getElementById("popupNotif").style.display = "none";
}

// auto hilang
setTimeout(function(){
    var p = document.getElementById("popupNotif");
    if(p) p.style.display = "none";
}, 1000);

// simpan posisi scroll sebelum klik
document.querySelectorAll("a.btn-success").forEach(btn => {
    btn.addEventListener("click", function() {
        sessionStorage.setItem("scrollPos", window.scrollY);
    });
});

// balikin posisi scroll setelah reload
window.onload = function() {
    var scrollPos = sessionStorage.getItem("scrollPos");
    if(scrollPos){
        window.scrollTo(0, scrollPos);
        sessionStorage.removeItem("scrollPos");
    }
}
</script>