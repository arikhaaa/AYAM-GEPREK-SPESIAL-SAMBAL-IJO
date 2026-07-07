<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$penjualan=mysqli_query($conn,"
SELECT *
FROM penjualan
ORDER BY id_penjualan DESC
");

$pembelian=mysqli_query($conn,"
SELECT
p.*,
b.nama_bahan
FROM pembelian p
JOIN bahan b
ON p.id_bahan=b.id_bahan
ORDER BY p.tanggal DESC
");

$total_penjualan=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT IFNULL(SUM(total),0) as total
FROM penjualan
"));

$total_pembelian=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT IFNULL(SUM(total),0) as total
FROM pembelian
"));

$laba=$total_penjualan['total']-$total_pembelian['total'];
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Laporan ERP</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="sidebar">

<h3><b>AYAM GEPREK SPESIAL SAMBAL IJO</b></h3>

<a href="dashboard.php">Dashboard</a>

<a href="menu.php">Menu</a>

<a href="penjualan.php">Penjualan</a>

<a href="stok.php">Stok</a>

<a href="pembelian.php">Pembelian</a>

<a href="laporan.php">Laporan</a>

<a href="logout.php">Logout</a>

</div>

<div class="content">

<h2 class="mb-4">

Laporan

</h2>

<div class="row">

<div class="col-md-4">

<div class="card p-3">

<h5>Total Penjualan</h5>

<h3 class="text-success">

Rp <?= number_format($total_penjualan['total']); ?>

</h3>

</div>

</div>

<div class="col-md-4">

<div class="card p-3">

<h5>Total Pembelian</h5>

<h3 class="text-danger">

Rp <?= number_format($total_pembelian['total']); ?>

</h3>

</div>

</div>

<div class="col-md-4">

<div class="card p-3">

<h5>Keuntungan</h5>

<h3 class="text-primary">

Rp <?= number_format($laba); ?>

</h3>

</div>

</div>

</div>

<br>

<div class="card">

<div class="card-header bg-success text-white">

Riwayat Penjualan

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>

<th>No</th>

<th>Nama_menu</th>

<th>Tanggal</th>

<th>Total</th>

</tr>

<?php
$no=1;
while($p=mysqli_fetch_assoc($penjualan)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $p['nama_menu']; ?></td>

<td><?= $p['tanggal']; ?></td>

<td>Rp <?= number_format($p['total']); ?></td>

</tr>

<?php } ?>

</table>

</div>

</div>

<br>

<div class="card">

<div class="card-header bg-primary text-white">

Riwayat Pembelian

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>

<th>No</th>

<th>Tanggal</th>

<th>Nama Bahan</th>

<th>Jumlah</th>

<th>Total</th>

</tr>

<?php
$no=1;
while($b=mysqli_fetch_assoc($pembelian)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $b['tanggal']; ?></td>

<td><?= $b['nama_bahan']; ?></td>

<td><?= $b['jumlah']; ?></td>

<td>

Rp <?= number_format($b['total']); ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</body>

</html>