<?php

include "../koneksi.php";

$sql = "SELECT * FROM produk
        ORDER BY ID DESC ";
$hasil = mysqli_query($koneksi, $sql);

$data = array(); // sediakan array kosong

while($baris = mysqli_fetch_assoc($hasil)){
    // setiap baris langsung masukan ke dalam array $data
    $data[] = $baris;
}

echo json_encode($data);