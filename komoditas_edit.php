<?php
session_start();
if (!isset($_SESSION['login'])) header("location:index.php");
include 'config/koneksi.php';
$id = intval($_GET['id']);
$data = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM komoditas WHERE id='$id'"));
if(!$data){ header("location:komoditas.php"); exit; }
if(isset($_POST['update'])){
    $nama = mysqli_real_escape_string($koneksi,$_POST['nama_komoditas']);
    $harga = floatval($_POST['harga']);
    mysqli_query($koneksi,"UPDATE komoditas SET nama_komoditas='$nama', harga='$harga' WHERE id='$id'");
    header("location:komoditas.php"); exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Edit Komoditas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body><div class="container mt-4">
<a href="komoditas.php" class="btn btn-secondary mb-3">← Kembali</a>
<h3>Edit Komoditas</h3>
<form method="post">
  <div class="mb-3"><label class="form-label">Nama Komoditas</label><input class="form-control" name="nama_komoditas" value="<?= htmlspecialchars($data['nama_komoditas']) ?>" required></div>
  <div class="mb-3"><label class="form-label">Harga (Rp)</label><input class="form-control" name="harga" type="number" step="0.01" value="<?= $data['harga'] ?>" required></div>
  <button class="btn btn-primary" name="update" type="submit">Update</button>
</form></div></body></html>