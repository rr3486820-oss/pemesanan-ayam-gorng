<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "ayam_goreng";

$koneksi = mysqli_connect($host, $user, $password, $database);

// Cek koneksi
if (mysqli_connect_errno()) {
    echo "Koneksi database gagal : " . mysqli_connect_error();
}
?>
