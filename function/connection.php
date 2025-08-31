<?php 
$host="localhost";
$name="root";
$password="";
$database="mahasiswa";

$connection = mysqli_connect($host,$name,$password,$database);

if (mysqli_connect_error()){
    echo "Koneksi Database Gagal : " . mysqli_connect_error();
}
?>