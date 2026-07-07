<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['simpan'])){

    $nama=$_POST['nama'];
    $kategori=$_POST['kategori'];
    $harga=$_POST['harga'];
    $stok=$_POST['stok'];
    

  $sql = "INSERT INTO menu(nama_menu,kategori,harga,stok)
VALUES('$nama','$kategori','$harga','$stok')";

if(mysqli_query($conn, $sql)){
    echo "<script>
    alert('Menu berhasil ditambahkan');
    window.location='menu.php';
    </script>";
}else{
    die("Error MySQL: " . mysqli_error($conn));
}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Menu</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card">

<div class="card-header bg-success text-white">

Tambah Menu

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Nama Menu</label>

<input
type="text"
name="nama"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Kategori</label>

<select
name="kategori"
class="form-control">

<option>Makanan</option>

<option>Minuman</option>

</select>

</div>

<div class="mb-3">

<label>Harga</label>

<input
type="number"
name="harga"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Stok</label>

<input
type="number"
name="stok"
class="form-control"
required>

</div>

<button
class="btn btn-success"
name="simpan">

Simpan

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