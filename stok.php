<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$data=mysqli_query($conn,"SELECT * FROM bahan ORDER BY nama_bahan ASC");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Stok Bahan</title>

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

<div class="d-flex justify-content-between mb-3">

<h2>Stok Bahan</h2>

<a href="tambah_bahan.php" class="btn btn-success">

<i class="fas fa-plus"></i>

Tambah Bahan

</a>

</div>

<div class="card p-3">

<table class="table table-bordered table-hover">

<thead class="table-success">

<tr>

<th>No</th>

<th>Nama Bahan</th>

<th>Satuan</th>

<th>Stok</th>

<th>Minimal</th>

<th>Status</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($row=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama_bahan']; ?></td>

<td><?= $row['satuan']; ?></td>

<td><?= $row['stok']; ?></td>

<td><?= $row['stok_minimum']; ?></td>

<td>

<?php

if($row['stok'] <= $row['stok_minimum']){

echo "<span class='badge bg-danger'>Stok Rendah</span>";

}else{

echo "<span class='badge bg-success'>Aman</span>";

}

?>

</td>

<td>

<a href="edit_bahan.php?id=<?= $row['id_bahan']; ?>" class="btn btn-warning btn-sm">

Edit

</a>

<a href="hapus_bahan.php?id=<?= $row['id_bahan']; ?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Hapus bahan ini?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>

</html>