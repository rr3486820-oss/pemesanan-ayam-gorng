<?php
include 'koneksi.php';
$query = mysqli_query($koneksi, "SELECT * FROM pesanan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pesanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            width: 80%;
            margin: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        a {
            text-decoration: none;
            color: #4CAF50;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h2>Daftar Pesanan Ayam Goreng</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Cabang</th>
        <th>Dada Ayam</th>
        <th>Paha Ayam</th>
        <th>Nasi</th>
        <th>Teknik</th>
        <th>Total</th>
        <th>Aksi</th>
    </tr>
    <?php while ($p = mysqli_fetch_assoc($query)) { ?>
    <tr>
        <td><?php echo $p['id']; ?></td>
        <td><?php echo $p['cabang']; ?></td>
        <td><?php echo $p['dada']; ?></td>
        <td><?php echo $p['paha']; ?></td>
        <td><?php echo $p['nasi']; ?></td>
        <td><?php echo $p['teknik']; ?></td>
        <td>Rp<?php echo number_format($p['total'], 0, ',', '.'); ?></td>
        <td><a href="delete.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus pesanan ini?')">Hapus</a></td>
    </tr>
    <?php } ?>
</table>

<p><a href="index.html">Kembali ke Halaman Utama</a></p>

</body>
</html>
