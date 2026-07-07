<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM menu WHERE id_menu='$id'");
$row=mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

$nama=$_POST['nama'];
$kategori=$_POST['kategori'];
$harga=$_POST['harga'];
$stok=$_POST['stok'];

mysqli_query($conn,"
UPDATE menu SET
nama_menu='$nama',
kategori='$kategori',
harga='$harga',
stok='$stok'
WHERE id_menu='$id'
");

echo "<script>

alert('Data berhasil diubah');

window.location='menu.php';

</script>";

}
?>

<!DOCTYPE html>

<html>

<head>

<title>Edit Menu</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card">

<div class="card-header bg-warning">

<h4>Edit Menu</h4>

</div>

<div class="card-body">

<form method="POST">

<label>Nama Menu</label>

<input
type="text"
name="nama"
class="form-control"
value="<?= $row['nama_menu']; ?>"
required>

<br>

<label>Kategori</label>

<select
name="kategori"
class="form-control">

<option <?= $row['kategori']=="Makanan"?"selected":""; ?>>

Makanan

</option>

<option <?= $row['kategori']=="Minuman"?"selected":""; ?>>

Minuman

</option>

</select>

<br>

<label>Harga</label>

<input
type="number"
name="harga"
class="form-control"
value="<?= $row['harga']; ?>"
required>

<br>

<label>Stok</label>

<input
type="number"
name="stok"
class="form-control"
value="<?= $row['stok']; ?>"
required>

<br>

<button
name="update"
class="btn btn-warning">

Update

</button>

<a
href="menu.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</body>

</html>