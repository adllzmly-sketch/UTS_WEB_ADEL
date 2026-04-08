<?php
include "koneksi.php";

$id = $_GET['id'];

// hapus data
mysqli_query($conn,"DELETE FROM pengaduan WHERE id='$id'");

header("Location: index.php");