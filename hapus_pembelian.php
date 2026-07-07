<?php

include "config/koneksi.php";

$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM pembelian WHERE id_pembelian='$id'");

header("Location: pembelian.php");

?>