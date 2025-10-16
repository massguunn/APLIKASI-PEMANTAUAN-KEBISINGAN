<?php
// konfigurasi koneksi database
$host = "localhost";
$user = "root"; // user default XAMPP
$pass = "";
$db   = "db_noise"; // pastikan nama database sesuai di phpMyAdmin

// buat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
