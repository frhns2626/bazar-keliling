<?php
session_start();
if (!isset($_SESSION['login'])) header("location:index.php");
include 'config/koneksi.php';
$id = intval($_GET['id']);
$data = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM lokasi WHERE id='$id'"));
if(!$data){ header("location:lokasi.php"); exit; }
if(isset($_POST['update'])){
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_lokasi']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    mysqli_query($koneksi, "UPDATE lokasi SET nama_lokasi='$nama', alamat='$alamat' WHERE id='$id'");
    header("location:lokasi.php"); exit;
}
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Edit Lokasi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body><div class="container mt-4">
<a href="lokasi.php" class="btn btn-secondary mb-3">← Kembali</a>
<h3>Edit Lokasi</h3>
<form method="post">
  <div class="mb-3">
    <label class="form-label">Nama Lokasi</label>
    <input class="form-control" name="nama_lokasi" value="<?= htmlspecialchars($data['nama_lokasi']) ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Alamat</label>
    <textarea class="form-control" name="alamat" required><?= htmlspecialchars($data['alamat']) ?></textarea>
  </div>
  <button class="btn btn-primary" name="update" type="submit">Update</button>
</form>
</div></body></html>