<?php

$a = "budi";

// tahap 1, buka koneksi ke mysql
$koneksi = mysqli_connect("localhost", // dimana alamat server myaql
            "root", //user account mysql
            "", // password mysql
            );

//tahap 2, pilih database yang akan digunakan
mysqli_select_db($koneksi, "toko"); // nama database yang akan digunakan

// tahap 3, buat query untuk menampilkan data
$query = "SELECT * FROM admin
        WHERE username = '$a'"; // query untuk menampilkan data dari tabel produk
            
// tahap 4, eksekusi query
$hasil = mysqli_query($koneksi, $query);

// tahap 5, konversi resource dari mysql ke bentuk array asosiatif
$data = mysqli_fetch_assoc($hasil);

// jumalah baris yang ditemukan = mysqli_num_rows($hasil)
if ( mysqli_num_rows($hasil)==0){
    echo "tidak ada data yang ditemukan";
}
else 
if(mysqli_num_rows($hasil)==1){
    echo "ada data yang ditemukan.<br>";
    echo "username : $data[username] <br>";
}