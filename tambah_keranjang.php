<?php
session_start();
include "config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM menu WHERE id_menu='$id'");
$row = mysqli_fetch_assoc($data);

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

$found = false;

foreach($_SESSION['cart'] as &$item){
    if($item['id_menu']==$id){
        $item['qty']++;
        $found = true;
        break;
    }
}

if(!$found){

$_SESSION['cart'][]=[
'id_menu'=>$row['id_menu'],
'nama'=>$row['nama_menu'],
'harga'=>$row['harga'],
'qty'=>1
];

}

header("Location: penjualan.php");
?>