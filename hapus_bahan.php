<?php

include "config/koneksi.php";

$id=$_GET['id'];

mysqli_query($conn,"
DELETE FROM bahan
WHERE id_bahan='$id'
");

header("Location: stok.php");

?>