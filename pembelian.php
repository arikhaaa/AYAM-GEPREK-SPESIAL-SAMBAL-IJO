<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$query=mysqli_query($conn,"
SELECT
p.id_pembelian,
p.tanggal,
b.nama_bahan,
b.satuan,
p.jumlah,
p.harga,
p.total
FROM pembelian p
JOIN bahan b
ON p.id_bahan=b.id_bahan
ORDER BY p.id_pembelian DESC
");

$no=1;
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Data Pembelian</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="sidebar">

<h3><b>AYAM GEPREK SPESIAL SAMBAL IJO</b></h3>

<a href="dashboard.php">
<i class="fas fa-home"></i>
Dashboard
</a>

<a href="menu.php">
<i class="fas fa-utensils"></i>
Menu
</a>

<a href="penjualan.php">
<i class="fas fa-cash-register"></i>
Penjualan
</a>

<a href="stok.php">
<i class="fas fa-box"></i>
Stok
</a>

<a href="pembelian.php">
<i class="fas fa-shopping-cart"></i>
Pembelian
</a>

<a href="laporan.php">
<i class="fas fa-chart-bar"></i>
Laporan
</a>

<a href="logout.php">
<i class="fas fa-sign-out-alt"></i>
Logout
</a>

</div>

<div class="content">

<div class="d-flex justify-content-between mb-3">

<h2>Data Pembelian</h2>

<a href="tambah_pembelian.php"
class="btn btn-success">

<i class="fas fa-plus"></i>

Tambah Pembelian

</a>

</div>

<div class="card">

<div class="card-body">

<table class="table table-bordered table-striped">

<thead class="table-success">

<tr>

<th>No</th>

<th>Tanggal</th>

<th>Nama Bahan</th>

<th>Jumlah</th>

<th>Satuan</th>

<th>Harga</th>

<th>Total</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($query)){ ?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['tanggal']; ?></td>

<td><?= $row['nama_bahan']; ?></td>

<td><?= $row['jumlah']; ?></td>

<td><?= $row['satuan']; ?></td>

<td>Rp <?= number_format($row['harga']); ?></td>

<td>Rp <?= number_format($row['total']); ?></td>

<td>

<a href="hapus_pembelian.php?id=<?= $row['id_pembelian']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus data ini?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>

</html>