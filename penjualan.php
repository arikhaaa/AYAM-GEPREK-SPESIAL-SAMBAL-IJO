<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$menu = mysqli_query($conn,"SELECT * FROM menu ORDER BY nama_menu ASC");

$total = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Penjualan</title>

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

<h2 class="mb-4">
<i class="fas fa-cash-register"></i> Penjualan
</h2>

<div class="row">

<div class="col-md-7">

<div class="card p-3">

<h5>Daftar Menu</h5>

<table class="table table-bordered table-hover">

<thead class="table-success">

<tr>

<th>Nama Menu</th>

<th>Harga</th>

<th>Stok</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($menu)){ ?>

<tr>

<td><?= $row['nama_menu']; ?></td>

<td>Rp <?= number_format($row['harga']); ?></td>

<td><?= $row['stok']; ?></td>

<td>

<?php if($row['stok'] > 0){ ?>

<a href="tambah_keranjang.php?id=<?= $row['id_menu']; ?>" class="btn btn-success btn-sm">

Tambah

</a>

<?php }else{ ?>

<button class="btn btn-secondary btn-sm" disabled>

Habis

</button>

<?php } ?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<div class="col-md-5">

<div class="card p-3">

<h5>Keranjang</h5>

<table class="table table-bordered">

<tr>

<th>Menu</th>

<th>Qty</th>

<th>Subtotal</th>

<th></th>

</tr>

<?php

if(isset($_SESSION['cart']) && count($_SESSION['cart'])>0){

foreach($_SESSION['cart'] as $index=>$cart){

$subtotal = $cart['qty'] * $cart['harga'];

$total += $subtotal;

?>

<tr>

<td><?= $cart['nama']; ?></td>

<td><?= $cart['qty']; ?></td>

<td>Rp <?= number_format($subtotal); ?></td>

<td>

<a href="hapus_keranjang.php?id=<?= $index; ?>" class="btn btn-danger btn-sm">

<i class="fas fa-trash"></i>

</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="4" class="text-center">

Keranjang masih kosong

</td>

</tr>

<?php } ?>

</table>

<hr>

<h4 class="text-end">

Total :

Rp <?= number_format($total); ?>

</h4>

<a href="bayar.php" class="btn btn-success w-100">

<i class="fas fa-money-bill-wave"></i>

BAYAR

</a>

</div>

</div>

</div>

</div>

</body>

</html>