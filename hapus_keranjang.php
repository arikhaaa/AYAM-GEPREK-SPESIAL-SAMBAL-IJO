<?php
session_start();

$index=$_GET['id'];

unset($_SESSION['cart'][$index]);

$_SESSION['cart']=array_values($_SESSION['cart']);

header("Location: penjualan.php");
?>