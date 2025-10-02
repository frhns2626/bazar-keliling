<?php
session_start();
if (!isset($_SESSION['login'])) header("location:index.php");
include 'config/koneksi.php';
$id = intval($_GET['id']);
$data = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM jadwal WHERE id='$id'"));
if(!$data){ header("location:jadwal.php"); exit; }
if(isset($_POST['update'])){
    $lokasi = intval($_POST['lokasi_id']);
    $tanggal_mulai = mysqli_real_escape_string($koneksi,$_POST['tanggal_mulai']);
    $tanggal_selesai = mysqli_real_escape_string($koneksi,$_POST['tanggal_selesai']);
    $jam_mulai = mysqli_real_escape_string($koneksi,$_POST['jam_mulai']);
    $jam_selesai = mysqli_real_escape_string($koneksi,$_POST['jam_selesai']);
    
    // Validasi tanggal
    if(strtotime($tanggal_selesai) < strtotime($tanggal_mulai)) {
        echo "<script>alert('Tanggal selesai tidak boleh lebih kecil dari tanggal mulai!'); history.back();</script>";
        exit;
    }
    
    mysqli_query($koneksi,"UPDATE jadwal SET lokasi_id='$lokasi', tanggal_mulai='$tanggal_mulai', tanggal_selesai='$tanggal_selesai', jam_mulai='$jam_mulai', jam_selesai='$jam_selesai' WHERE id='$id'");
    header("location:jadwal.php"); exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Edit Jadwal</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body><div class="container mt-4"><a href="jadwal.php" class="btn btn-secondary mb-3">← Kembali</a>
<h3>Edit Jadwal</h3>
<form method="post">
  <div class="mb-3"><label class="form-label">Lokasi</label>
    <select class="form-select" name="lokasi_id" required>
      <?php $sq=mysqli_query($koneksi,"SELECT * FROM lokasi ORDER BY nama_lokasi ASC"); while($l=mysqli_fetch_assoc($sq)){
        $sel = ($l['id']==$data['lokasi_id'])? 'selected':'';
        echo "<option value='{$l['id']}' $sel>{$l['nama_lokasi']}</option>";
      } ?>
    </select>
  </div>
  <div class="mb-3"><label class="form-label">Tanggal Mulai</label><input class="form-control" type="date" name="tanggal_mulai" value="<?= $data['tanggal_mulai'] ?>" required></div>
  <div class="mb-3"><label class="form-label">Tanggal Selesai</label><input class="form-control" type="date" name="tanggal_selesai" value="<?= $data['tanggal_selesai'] ?>" required></div>
  <div class="mb-3"><label class="form-label">Jam Mulai</label><input class="form-control" type="time" name="jam_mulai" value="<?= $data['jam_mulai'] ?>" required></div>
  <div class="mb-3"><label class="form-label">Jam Selesai</label><input class="form-control" type="time" name="jam_selesai" value="<?= $data['jam_selesai'] ?>" required></div>
  <button class="btn btn-primary" name="update" type="submit">Update</button>
</form></div></body></html>