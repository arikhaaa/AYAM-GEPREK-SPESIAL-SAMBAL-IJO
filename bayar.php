<?php
session_start();
include "config/koneksi.php";

if(empty($_SESSION['cart'])){
    header("Location: penjualan.php");
    exit;
}

foreach($_SESSION['cart'] as $cart){

    $tanggal=date("Y-m-d");

    $jumlah=$cart['qty'];

    $harga=$cart['harga'];

    $subtotal=$jumlah*$harga;

    mysqli_query($conn,"
    INSERT INTO penjualan
    (
        tanggal,
        nama_menu,
        jumlah,
        harga,
        total
    )
    VALUES
    (
        '$tanggal',
        '{$cart['nama']}',
        '$jumlah',
        '$harga',
        '$subtotal'
    )
    ");

    mysqli_query($conn,"
    UPDATE menu
    SET stok=stok-$jumlah
    WHERE id_menu='{$cart['id_menu']}'
    ");

}

unset($_SESSION['cart']);

echo "<script>

alert('Transaksi berhasil');

window.location='penjualan.php';

</script>";
?>