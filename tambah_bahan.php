<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['simpan'])){

$nama=$_POST['nama'];
$satuan=$_POST['satuan'];
$stok=$_POST['stok'];
$minimum=$_POST['minimum'];

mysqli_query($conn,"
INSERT INTO bahan
(nama_bahan,satuan,stok,stok_minimum)
VALUES
('$nama','$satuan','$stok','$minimum')
");

echo "<script>
alert('Bahan berhasil ditambahkan');
window.location='stok.php';
</script>";

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Bahan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container mt-5">

<div class="card p-4">

<h3>Tambah Bahan</h3>

<form method="POST">

<label>Nama Bahan</label>

<input
type="text"
name="nama"
class="form-control"
required>

<br>

<label>Satuan</label>

<input
type="text"
name="satuan"
class="form-control"
required>

<br>

<label>Stok</label>

<input
type="number"
name="stok"
class="form-control"
required>

<br>

<label>Stok Minimum</label>

<input
type="number"
name="minimum"
class="form-control"
required>

<br>

<button
name="simpan"
class="btn btn-success">

Simpan

</button>

<a
href="stok.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</body>
</html>