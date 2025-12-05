<?php
$host = "localhost"; // Host database
$user = "root";      // Username MySQL default XAMPP
$pass = "";          // Password MySQL default XAMPP (kosong)
$db = "db_barang";   // Nama database yang dibuat

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>