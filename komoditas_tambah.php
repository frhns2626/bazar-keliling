<?php
session_start();
if (!isset($_SESSION['login'])) header("location:index.php");
include 'config/koneksi.php';
if(isset($_POST['simpan'])){
    $nama = mysqli_real_escape_string($koneksi,$_POST['nama_komoditas']);
    $harga = floatval($_POST['harga']);
    mysqli_query($koneksi,"INSERT INTO komoditas (nama_komoditas,harga) VALUES ('$nama','$harga')");
    header("location:komoditas.php"); exit;
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Tambah Komoditas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body><div class="container mt-4">
<a href="komoditas.php" class="btn btn-secondary mb-3">← Kembali</a>
<h3>Tambah Komoditas</h3>
<form method="post">
  <div class="mb-3"><label class="form-label">Nama Komoditas</label><input class="form-control" name="nama_komoditas" required></div>
  <div class="mb-3"><label class="form-label">Harga (Rp)</label><input class="form-control" name="harga" type="number" step="0.01" required></div>
  <button class="btn btn-primary" name="simpan" type="submit">Simpan</button>
</form></div></body></html>