<?php
session_start();
if (!isset($_SESSION['login'])) header("location:index.php");
include 'config/koneksi.php';
if(isset($_POST['simpan'])){
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_lokasi']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    mysqli_query($koneksi, "INSERT INTO lokasi (nama_lokasi, alamat) VALUES ('$nama','$alamat')");
    header("location:lokasi.php"); exit;
}
?>
<!doctype html>
<html lang="id">
  <head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Tambah Lokasi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
  <body><div class="container mt-4">
  <a href="lokasi.php" class="btn btn-secondary mb-3">← Kembali</a>
  <h3>Tambah Lokasi</h3>
  <form method="post">
    <div class="mb-3">
      <label class="form-label">Nama Lokasi</label>
      <input class="form-control" name="nama_lokasi" required>
      <div class="form-text">Contoh: Lapangan Simpang Lima, Alun-Alun Johar, Pasar Karangayu</div>
    </div>
    <div class="mb-3">
      <label class="form-label">Alamat</label>
      <textarea class="form-control" name="alamat" required></textarea>
    </div>
    <button class="btn btn-primary" name="simpan" type="submit">Simpan</button>
  </form>
  </div></body></html>