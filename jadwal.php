<?php
session_start();
if (!isset($_SESSION['login'])) header("location:index.php");
include 'config/koneksi.php';
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Jadwal</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body><div class="container mt-4">
<a href="dashboard.php" class="btn btn-secondary mb-3">← Kembali</a>
<div class="d-flex justify-content-between align-items-center mb-2">
  <h3>Jadwal Bazar</h3>
  <a href="jadwal_tambah.php" class="btn btn-primary">+ Tambah Jadwal</a>
</div>
<table class="table table-bordered">
<thead><tr><th>No</th><th>Lokasi</th><th>Tanggal Mulai</th><th>Tanggal Selesai</th><th>Aksi</th></tr></thead>
<tbody>
<?php $no=1;
$q = mysqli_query($koneksi, "SELECT jadwal.id, lokasi.nama_lokasi, jadwal.tanggal_mulai, jadwal.tanggal_selesai FROM jadwal JOIN lokasi ON jadwal.lokasi_id=lokasi.id ORDER BY jadwal.tanggal_mulai ASC");
while($r=mysqli_fetch_assoc($q)){ ?>
<tr>
  <td><?= $no++ ?></td>
  <td><?= htmlspecialchars($r['nama_lokasi']) ?></td>
  <td><?= date('d-m-Y', strtotime($r['tanggal_mulai'])) ?></td>
  <td><?= date('d-m-Y', strtotime($r['tanggal_selesai'])) ?></td>
  <td>
    <a class="btn btn-sm btn-warning" href="jadwal_edit.php?id=<?= $r['id'] ?>">Edit</a>
    <a class="btn btn-sm btn-danger" href="jadwal_hapus.php?id=<?= $r['id'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
  </td>
</tr>
<?php } ?>
</tbody></table></div></body></html>