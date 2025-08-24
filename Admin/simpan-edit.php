<?php
//print_r($_REQUEST);
session_start();
include "../koneksi.php";

$id = $_REQUEST["idproduk"];
$nama = $_REQUEST["nama_produk"];
$harga = $_REQUEST["harga"];
$deskripsi = $_REQUEST["deskripsi"];

$sql = "UPDATE produk SET 
        nama = '$nama', 
        harga = '$harga', 
        deskripsi = '$deskripsi'
        WHERE ID = $id";

$hasil = mysqli_query($koneksi, $sql);
if($hasil){
    $_SESSION["pesan"] = "Data produk berhasil disimpan";
} else {
   $_SESSION["pesan"] = "Gagal produk berhasil disimpan"; 
}

header("Location: produk.php");