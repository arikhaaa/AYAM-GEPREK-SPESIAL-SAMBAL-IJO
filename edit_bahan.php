<?php

session_start();
include "config/koneksi.php";

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM bahan WHERE id_bahan='$id'");
$row=mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

mysqli_query($conn,"
UPDATE bahan SET
nama_bahan='$_POST[nama]',
satuan='$_POST[satuan]',
stok='$_POST[stok]',
stok_minimum='$_POST[minimum]'
WHERE id_bahan='$id'
");

echo "<script>
alert('Berhasil diupdate');
window.location='stok.php';
</script>";

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Bahan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card p-4">

<h3>Edit Bahan</h3>

<form method="POST">

<label>Nama</label>

<input
type="text"
name="nama"
class="form-control"
value="<?= $row['nama_bahan'];?>">

<br>

<label>Satuan</label>

<input
type="text"
name="satuan"
class="form-control"
value="<?= $row['satuan'];?>">

<br>

<label>Stok</label>

<input
type="number"
name="stok"
class="form-control"
value="<?= $row['stok'];?>">

<br>

<label>Minimum</label>

<input
type="number"
name="minimum"
class="form-control"
value="<?= $row['stok_minimum'];?>">

<br>

<button
name="update"
class="btn btn-warning">

Update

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