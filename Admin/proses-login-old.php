<?php
//melihat dulu isi reques dari from langsung pindah
print_r($_REQUEST);

/* hasilnya akan seperti ini array

Array
(
    [username] => khai-zzzzz
    [password] => khair
    [remember] => 1
)
*/

// tangkap data dari form sati persatu
$username = $_REQUEST['username'];
$password = $_REQUEST['password'];

// karena belum ada database kita buat data dummy
// admin = "admin", password = "123"
$admin = "admin";
$password_admin = "123";

if($username == $admin && // simbol logika and --> harus keduanys true
 $password == $password_admin){

// lempar ke halaman beranda 
header("location: beranda.php");
}
else {
    // lempar ke halaman login dengan pesan erorr
    header("location: index.php?error=1");
}