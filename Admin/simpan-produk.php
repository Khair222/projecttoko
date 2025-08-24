<?php
include "../koneksi.php";
//print_r($_POST);

//print_r($_FILES);

$nama_produk = $_POST['nama_produk'];
$harga = $_POST['harga'];
$deskripsi = $_POST['deskripsi'];

$gambar = $_FILES['gambar_produk'];
$nama_gambar = $gambar['name'];

// insert cara 2
$sql = "
INSERT INTO produk(nama, harga, deskripsi, gambar)
VALUES ('$nama_produk', '$harga', '$deskripsi', '$nama_gambar')";

// insert cara 4
$aql = " 
INSERT INTO produk
SET nama = '$nama_produk',
harga = '$harga',
deskripsi = '$deskripsi', 
gambar = '$nama_gambar' ";



// memindahkan gambar upload dari tmp ke folder image
move_uploaded_file(
    $gambar['tmp_name'], // lokasifile temporary
    "../image/$nama_gambar" // lokkasi baru diluar admin
);

// hasil query
$hasil = mysqli_query($koneksi, $sql);

// jika berhasil
if ($hasil) {
    // lemparkan kedalam produk
    header("Location: produk.php");
} else{
    echo "gagal menyimpan data produk :" . mysqli_error($koneksi);
}