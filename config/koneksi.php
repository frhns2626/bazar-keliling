<?php
// Konfigurasi Database
$host = "localhost";
$user = "root";
$pass = "";
$db = "db-bazarkeliling";
$port = 3307;

// Membuat koneksi ke database
$koneksi = mysqli_connect($host, $user, $pass, $db, $port);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset UTF-8
mysqli_set_charset($koneksi, "utf8");
?>