<?php


// variabel koneksi
$host = "localhost";
$user = "root";
$pass =  "";
$db = "php_mini_perpus";

// membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// cek koneksi
if(!$koneksi){
    die("koneksi database gagal:" . mysqli_connect_error());
} 
         // -----koneksi berhasil karena saat config/db.php ga muncul error atau halaman kosong-----
?>