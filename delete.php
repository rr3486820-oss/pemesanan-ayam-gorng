<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM pesanan WHERE id = $id";
    mysqli_query($koneksi, $query);
    header('Location: daftar_pesanan.php');
    exit;
}
?>
