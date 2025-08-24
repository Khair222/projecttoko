<?php


//buka akses ke memori session
session_start();
ini_set('display_errors',1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$u = $_REQUEST["username"];
$p = $_REQUEST["password"];

include "../koneksi.php"; 

//quary 
$quary = "SELECT * FROM admin
WHERE username = '$u' 
AND password = md5('$p')";

$hasil = mysqli_query($koneksi, $quary);

//=========================================================//
//jika data ditemukan(1baris data)
if(mysqli_num_rows($hasil) ==1 ){
    //jika data ditemukan maka masuk ke halaman admin
    //simpan data user ke session
    $_SESSION["user"] = $u;
    // lemparkan ke halaman beranda
    header("location: beranda.php");
}

// selain dari itu berarti jumlah barisnya 0
else{
    $_SESSION["pesan"] = 
                "username atau password salah!";

    // lemparkan ke halaman login
    header("location: index.php");
}