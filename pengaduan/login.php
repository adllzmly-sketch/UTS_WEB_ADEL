<?php
session_start();

?>
<!-- FONT AWESOME -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    background: linear-gradient(to bottom, #ff1a1a, #b30000, #ff1a1a);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Poppins', sans-serif;
	
	overflow: hidden; /* INI KUNCINYA 🔥 */

}

/* WRAPPER (GARIS MERAH) */
.login-wrapper {
    padding: 3px;
    border-radius: 18px;
    background: #b30000; /* GARIS MERAH */
}

/* CARD */
.login-box {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(15px);
    padding: 55px 45px; 
    border-radius: 15px;
    width: 420px;
    text-align: center;
    box-shadow: 0 0 70px rgba(255,255,255,0.4);
	border: 2px solid #dee2e6; /* abu */

}

.input-group input {
    width: 100%;
    padding: 12px 12px 12px 38px;
    border: 2px solid #b30000; /* MERAH 🔥 */
    border-radius: 8px;
    outline: none;
}
/* TITLE */
.login-title {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-bottom: 25px;
}

.login-title i {
	font-size: 26px;
    color: #ffffff;
    text-shadow: 0 0 10px rgba(255,255,255,0.6);
}

.login-title h2 {
    color: #fff;
    margin: 0;
}

/* INPUT */
.input-group {
    position: relative;
    margin: 15px 0;
}

.input-group i {
    position: absolute;
    top: 50%;
    left: 12px;
    transform: translateY(-50%);
    color: #b30000;
}

.input-group input {
    width: 100%;
    padding: 12px 12px 12px 38px;
    border: none;
    border-radius: 8px;
    outline: none;
}

/* BUTTON */
.login-box button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(45deg, #ff1a1a, #800000);
    color: white;
    font-weight: bold;
}
.bg-text {
    position: absolute; /* balik ke semula */
    top: 80px; /* posisi atas, ga ganggu login */
    left: 50%;
    transform: translateX(-50%);
    font-size: 40px;
    font-weight: bold;
    color: rgba(255,255,255,0.8);
}
.login-box button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(45deg, #ff1a1a, #800000);
    color: white;
    font-weight: bold;
    transition: 0.3s;
}

/* HOVER EFFECT 🔥 */
.login-box button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 20px rgba(255,255,255,0.8);
}

.popup {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    
    width: 300px;
    padding: 20px;
    border-radius: 12px;
    
    text-align: center;
    font-weight: bold;
    
    box-shadow: 0 0 20px rgba(0,0,0,0.4);
    z-index: 9999;
}

/* sukses */
.popup.success {
    background: #28a745;
    color: white;
}

/* gagal */
.popup.error {
    background: #dc3545;
    color: white;
}

.bg-text {
    position: absolute;
    top: 70px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 36px;
    font-weight: bold;
    color: rgba(255,255,255,0.9);
    text-align: center;
}

.sub-text {
    font-size: 16px;
    font-weight: normal;
    margin-top: 5px;
    color: rgba(255,255,255,0.7);
}
</style>

<?php if(isset($_SESSION['notif'])){ ?>
<div id="popupNotif" class="popup <?= $_SESSION['notif']=='Login berhasil' ? 'success' : 'error' ?>">
    <?= $_SESSION['notif']; ?>
</div>
<?php unset($_SESSION['notif']); } ?>


<div class="bg-text">
    HALO ADMIN !!
    <div class="sub-text">
        Siap Kelola Laporan Hari Ini?
    </div>
</div>
<!-- WRAPPER + CARD -->
<div class="login-wrapper">
    <div class="login-box">

        <div class="login-title">
            <i class="fa-solid fa-user-gear"></i>
            <h2>Login Admin</h2>
        </div>

        <form method="POST" action="proses_login.php" autocomplete="off">

            <div class="input-group">
                <i class="fa-solid fa-user"></i>
                <input type="text" name="username" placeholder="Username" autocomplete="off" required>
				
            </div>

            <div class="input-group">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" placeholder="Password" autocomplete="new-password" required>
            </div>

            <button type="submit">Login</button>

        </form>

    </div>
</div>

<script>
setTimeout(function(){
    var p = document.getElementById("popupNotif");
    if(p) p.style.display = "none";
}, 1000);
</script>