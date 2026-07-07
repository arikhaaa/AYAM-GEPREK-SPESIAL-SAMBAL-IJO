<?php
include "koneksi.php";

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $satuan = $_POST['satuan'];
    $stok = $_POST['stok'];
    $beli = $_POST['beli'];
    $jual = $_POST['jual'];

    $sql = "INSERT INTO barang
    (nama_barang, kategori, satuan, stok, harga_beli, harga_jual)
    VALUES
    ('$nama', '$kategori', '$satuan', '$stok', '$beli', '$jual')";

    if(mysqli_query($conn, $sql)){
        echo "<script>
                alert('Data berhasil disimpan');
                window.location='stok.php';
              </script>";
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>