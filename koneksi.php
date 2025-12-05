<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "db_barang"; // Pastikan nama database ini sudah Anda buat

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    // Jika koneksi gagal, tampilkan pesan
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>