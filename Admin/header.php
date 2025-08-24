<?php
session_start();
// cek dulu apakah tidak ada catatan login user
if (!isset($_SESSION["user"] ) ) {
    // jika tidak ada, maka lemparkan ke halaman login
    header("location:index.php");
    exit();// exit untuk menghentikan eksekusi 
}

include "../koneksi.php";
?>
<html>
    <head>
        <link rel="stylesheet" href="style-admin.css">
    </head>
    <body>
    <header>
            <h1> Beranda Admin</h1>
    </header>
<nav>
    <a href="beranda.php">Beranda</a>
    <a href="produk.php">Produk</a>
    <hr>
    <a href="logout.php">Logout</a>
</nav>