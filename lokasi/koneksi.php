<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "db-bazarkeliling";
$port = 3307; // Default MySQL port

// Try to connect with error handling
$koneksi = mysqli_connect($host, $user, $pass, $db, $port);

if(!$koneksi){
    echo "Koneksi gagal: " . mysqli_connect_error() . "<br>";
    echo "Error Code: " . mysqli_connect_errno() . "<br>";
    echo "Pastikan MySQL server sudah berjalan di Laragon!<br>";
    echo "Coba jalankan Laragon dan pastikan MySQL service aktif.";
    die();
}

// Set charset to UTF-8
mysqli_set_charset($koneksi, "utf8");
?>