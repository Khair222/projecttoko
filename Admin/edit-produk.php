<?php
session_start();
$id = $_GET["idproduk"];
include "../koneksi.php";

// ambil data produk berdesarkan id
$sql = "SELECT * FROM produk WHERE ID = $id";
$hasil = mysqli_query($koneksi, $sql);
$baris = mysqli_fetch_array($hasil);
if(!$baris){
    die("produk tidak ditemukan.");
}
?>
<html>
    <head>
        <link rel="stylesheet" href="style-admin.css">
    </head>
<body>
    <h2>Edit Produk</h2>
    <Form action="simpan-edit.php" method="post">

    <input type ="hidden" name="idproduk"
    value="<?= $baris["ID"] ?>">
    
    <label>Nama Produk</label>
    <input type="text" name="nama_produk" 
    value="<?=$baris["nama"]?>"required>

    <label>Harga</label>
    <input type="number" name="harga" 
    value="<?=$baris["harga"]?>"required>

    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="2" required><?=
    $baris["deskripsi"]?></textarea>

    <input type="submit" value="Simpan">
    </Form>
</body>
</html>
