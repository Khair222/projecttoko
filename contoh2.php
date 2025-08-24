<?php
//include "contoh1.php";

$jumlah_kerupuk = 17;
$jumlah_anak = 4;
$hasil_bagi = floor($jumlah_kerupuk/$jumlah_anak);
$sisa_bagi = $jumlah_kerupuk% $jumlah_anak;
echo "setiap anak mendapatkan $hasil_bagi kerupuk, <br>
sisa kerupuk adalah $sisa_bagi kerupuk";
