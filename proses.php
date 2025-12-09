<?php
include 'koneksi.php';

$cabang = $_POST['cabang'];
$dada   = $_POST['dada'];
$paha   = $_POST['paha'];
$nasi   = $_POST['nasi'];
$teknik = $_POST['teknik'];

// Harga satuan
$harga_dada = 15000;
$harga_paha = 12000;
$harga_nasi = 5000;

// Perhitungan
$total_dada = $dada * $harga_dada;
$total_paha = $paha * $harga_paha;
$total_nasi = $nasi * $harga_nasi;

// Biaya tambahan berdasarkan teknik goreng
$biaya_teknik = ($teknik == "Speed Fry") ? 5000 : 0;

// Total akhir
$total = $total_dada + $total_paha + $total_nasi + $biaya_teknik;

// Simpan ke database
$query = "INSERT INTO pesanan (cabang, dada, paha, nasi, teknik, total) VALUES ('$cabang', '$dada', '$paha', '$nasi', '$teknik', '$total')";
mysqli_query($koneksi, $query);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pemesanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            width: 50%;
            margin: auto;
        }

        .result {
            background: #f8f8f8;
            padding: 20px;
            border-radius: 10px;
            margin-top: 25px;
            border: 1px solid #ccc;
        }
    </style>
</head>
<body>

<h2>Detail Pesanan Anda</h2>

<div class="result">
    <p><b>Cabang:</b> <?= $cabang ?></p>
    <p><b>Jumlah Dada Ayam:</b> <?= $dada ?> (Rp<?= number_format($total_dada,0,",",".") ?>)</p>
    <p><b>Jumlah Paha Ayam:</b> <?= $paha ?> (Rp<?= number_format($total_paha,0,",",".") ?>)</p>
    <p><b>Jumlah Nasi:</b> <?= $nasi ?> (Rp<?= number_format($total_nasi,0,",",".") ?>)</p>
    <p><b>Teknik Penggorengan:</b> <?= $teknik ?> (Tambahan: Rp<?= number_format($biaya_teknik,0,",",".") ?>)</p>
    <hr>
    <p><b>Total Pembayaran:</b> <span style="color:green;">Rp<?= number_format($total,0,",",".") ?></span></p>
</div>

<a href="index.html"><button>Kembali ke Halaman Utama</button></a>

</body>
</html>
