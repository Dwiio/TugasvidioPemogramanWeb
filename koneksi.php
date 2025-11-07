<?php 

$host = "localhost";
$user = "root";
$pass = "";
$db = "nwind";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die ("koneksi database gagal: " . mysqli_connect_error());
} else {
    echo "Koneksi berhasil!";
}

?>