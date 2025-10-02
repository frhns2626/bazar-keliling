<?php
session_start();
if (!isset($_SESSION['login'])) header("location:index.php");
include 'config/koneksi.php';
if(isset($_POST['simpan'])){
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
    
    mysqli_query($koneksi,"INSERT INTO jadwal (lokasi_id, tanggal_mulai, tanggal_selesai, jam_mulai, jam_selesai) VALUES ('$lokasi','$tanggal_mulai','$tanggal_selesai','$jam_mulai','$jam_selesai')");
    header("location:jadwal.php"); exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Tambah Jadwal</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body><div class="container mt-4"><a href="jadwal.php" class="btn btn-secondary mb-3">← Kembali</a>
<h3>Tambah Jadwal</h3>
<form method="post">
  <div class="mb-3"><label class="form-label">Lokasi</label>
    <select class="form-select" name="lokasi_id" required>
      <option value="">-- Pilih Lokasi --</option>
      <?php $sq=mysqli_query($koneksi,"SELECT * FROM lokasi ORDER BY nama_lokasi ASC"); while($l=mysqli_fetch_assoc($sq)){ ?>
        <option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['nama_lokasi']) ?></option>
      <?php } ?>
    </select>
  </div>
  <div class="mb-3"><label class="form-label">Tanggal Mulai</label><input class="form-control" type="date" name="tanggal_mulai" required></div>
  <div class="mb-3"><label class="form-label">Tanggal Selesai</label><input class="form-control" type="date" name="tanggal_selesai" required></div>
  <div class="mb-3"><label class="form-label">Jam Mulai</label><input class="form-control" type="time" name="jam_mulai" required></div>
  <div class="mb-3"><label class="form-label">Jam Selesai</label><input class="form-control" type="time" name="jam_selesai" required></div>
  <button class="btn btn-primary" name="simpan" type="submit">Simpan</button>
</form></div></body></html>