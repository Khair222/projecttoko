<?php

session_start();

$id = $_GET["idproduk"] ;// ambil id produk dari url
include "../koneksi.php";
// ambil nama gambar dulu 
$sql = "SELECT * FROM produk WHERE ID = $id";
$hasil = mysqli_query($koneksi, $sql);
$baris = mysqli_fetch_assoc($hasil);
$gambar = $baris["gambar"];


$sql = "DELETE FROM produk WHERE ID = $id";

$hasil = mysqli_query($koneksi, $sql);
if ($hasil) {
    unlink("../image/$gambar");
    $_SESSION["pesan"] = "produk berhasil dihapus.";
}
else {
    $_SESSION["pesan"] = "produk gagal dihapus.";
    }
header("location: produk.php");