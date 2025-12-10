<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "db_ppdb";

// Pastikan variabel ini namanya $koneksi (bukan $conn)
$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>