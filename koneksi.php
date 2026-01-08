<?php
//Konfigurasi Koneksi
$host = "localhost";
$user = "root";
$pass = "ridosql123";
$db = "sewa-laptop";

//Membuat Koneksi
$conn = mysqli_connect($host,$user,$pass,$db);

//Cek Koneksi Berhasil atau Tidak

if(!$conn){
    die("koneksi gagal". mysqli_connect_error());
}
?>