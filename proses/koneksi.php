<?php 
$hostname = "localhost";
$username = "root";
$password = "";
$database = "tugas_3";


//var ini yang buat nyambungin ke db, dan bawa parameter yg di atas ke koneksi ini
$koneksi = new mysqli($hostname, $username, $password, $database); 

if($koneksi->connect_error){
    die("gagal ".$koneksi->connect_error);
}

?>