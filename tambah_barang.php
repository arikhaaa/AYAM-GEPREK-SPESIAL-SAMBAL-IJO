<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <div class="sidebar">
        <h3>AYAM GEPREK SPECIAL SAMBAL IJO</h3>

        <a href="dashboard.php">Dashboard</a>
        <a href="penjualan.php">Penjualan</a>
        <a href="stok.php">Stok Bahan</a>
        <a href="pembelian.php">Pembelian</a>
        <a href="laporan.php">Laporan</a>
        <a href="login.php">Logout</a>
    </div>

    <div class="main">

        <h1>Tambah Barang</h1>

        <form action="simpan_barang.php" method="POST">

            <label>Nama Barang</label><br>
            <input type="text" name="nama" required><br><br>

            <label>Kategori</label><br>
            <input type="text" name="kategori" required><br><br>

            <label>Satuan</label><br>
            <input type="text" name="satuan" required><br><br>

            <label>Stok</label><br>
            <input type="number" name="stok" required><br><br>

            <label>Harga Beli</label><br>
            <input type="number" name="beli" required><br><br>

            <label>Harga Jual</label><br>
            <input type="number" name="jual" required><br><br>

            <button type="submit" name="simpan">Simpan</button>
            <a href="stok.php">
                <button type="button">Kembali</button>
            </a>

        </form>

    </div>

</div>

</body>
</html>