<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['simpan'])){

    $id_bahan = $_POST['nama'];
    $jumlah = $_POST['jumlah'];
    $harga = $_POST['harga'];

    $total = $jumlah * $harga;

    $sql = "INSERT INTO pembelian
    (id_bahan,tanggal,jumlah,harga,total)
    VALUES
    ('$id_bahan',CURDATE(),'$jumlah','$harga','$total')";

    if(mysqli_query($conn,$sql)){

        mysqli_query($conn,"
        UPDATE bahan
        SET stok = stok + $jumlah
        WHERE id_bahan = '$id_bahan'
        ");

        echo "<script>
        alert('Pembelian berhasil');
        window.location='pembelian.php';
        </script>";

    }else{

        die("Error MySQL : ".mysqli_error($conn));

    }

}

$bahan = mysqli_query($conn,"SELECT * FROM bahan");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Tambah Pembelian</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container mt-5">

<div class="card p-4">

<h3>Tambah Pembelian</h3>

<form method="POST">

<div class="mb-3">

<label>Nama Bahan</label>

<select name="nama" class="form-control" required>

<?php while($b=mysqli_fetch_assoc($bahan)){ ?>

<option value="<?= $b['id_bahan']; ?>">

<?= $b['nama_bahan']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Jumlah</label>

<input
type="number"
name="jumlah"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Harga</label>

<input
type="number"
name="harga"
class="form-control"
required>

</div>

<button
type="submit"
name="simpan"
class="btn btn-success">

Simpan

</button>

<a
href="pembelian.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</body>
</html>