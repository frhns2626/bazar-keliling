<?php
session_start();
if (!isset($_SESSION['login'])) header("location:index.php");
include 'config/koneksi.php';
$id = intval($_GET['id']);
mysqli_query($koneksi,"DELETE FROM jadwal WHERE lokasi_id='$id'");
mysqli_query($koneksi,"DELETE FROM lokasi WHERE id='$id'");
header("location:lokasi.php");
?>