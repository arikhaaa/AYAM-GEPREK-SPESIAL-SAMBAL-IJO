<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

// Total Penjualan
$total_penjualan = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT IFNULL(SUM(total),0) AS total
FROM penjualan
"));

// Jumlah Transaksi
$jumlah_transaksi = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM penjualan
"));

// Total Pembelian
$total_pembelian = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT IFNULL(SUM(total),0) AS total
FROM pembelian
"));

// Keuntungan
$laba = $total_penjualan['total'] - $total_pembelian['total'];

// Stok Rendah (stok <= 10)
$stok_rendah = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM bahan
WHERE stok <= 10
"));
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard ERP</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="sidebar">

<h3><b>AYAM GEPREK SPESIAL SAMBAL IJO</b></h3>

<a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>

<a href="menu.php"><i class="fas fa-utensils"></i> Menu</a>

<a href="penjualan.php"><i class="fas fa-cash-register"></i> Penjualan</a>

<a href="stok.php"><i class="fas fa-box"></i> Stok</a>

<a href="pembelian.php"><i class="fas fa-shopping-cart"></i> Pembelian</a>

<a href="laporan.php"><i class="fas fa-chart-bar"></i> Laporan</a>

<a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>

</div>

<div class="content">

<h2>Dashboard</h2>

<p>
Selamat Datang,
<b><?= $_SESSION['nama']; ?></b>
(<?= $_SESSION['level']; ?>)
</p>

<div class="row">

<div class="col-md-3">
<div class="card p-3 shadow">
<h6>Total Penjualan</h6>
<h3 class="text-success">
Rp <?= number_format($total_penjualan['total']); ?>
</h3>
</div>
</div>

<div class="col-md-3">
<div class="card p-3 shadow">
<h6>Jumlah Transaksi</h6>
<h3 class="text-primary">
<?= $jumlah_transaksi['total']; ?>
</h3>
</div>
</div>

<div class="col-md-3">
<div class="card p-3 shadow">
<h6>Keuntungan</h6>
<h3 class="text-warning">
Rp <?= number_format($laba); ?>
</h3>
</div>
</div>

<div class="col-md-3">
<div class="card p-3 shadow">
<h6>Stok Rendah</h6>
<h3 class="text-danger">
<?= $stok_rendah['total']; ?>
</h3>
</div>
</div>

</div>

<br>

<div class="card p-3">

<h5>Ringkasan Keuangan</h5>

<table class="table table-bordered">

<tr>
<th>Total Penjualan</th>
<td>Rp <?= number_format($total_penjualan['total']); ?></td>
</tr>

<tr>
<th>Total Pembelian</th>
<td>Rp <?= number_format($total_pembelian['total']); ?></td>
</tr>

<tr>
<th>Keuntungan</th>
<td>
<b class="text-success">
Rp <?= number_format($laba); ?>
</b>
</td>
</tr>

</table>

</div>

<br>

<div class="card p-3">

<h5>Grafik Penjualan</h5>

<img src="https://quickchart.io/chart?c={type:'bar',data:{labels:['Penjualan','Pembelian','Laba'],datasets:[{label:'ERP',data:[<?= $total_penjualan['total']; ?>,<?= $total_pembelian['total']; ?>,<?= $laba; ?>]}]}}" width="100%">

</div>

</div>

<script>
setTimeout(function(){
    location.reload();
},30000);
</script>

</body>

</html>