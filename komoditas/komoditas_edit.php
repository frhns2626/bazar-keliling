<?php
session_start();
if (!isset($_SESSION['login'])) header("location:../index.php");
include '../config/koneksi.php';
$id = intval($_GET['id']);
$data = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM komoditas WHERE id='$id'"));
if(!$data){ header("location:komoditas.php"); exit; }

// Get lokasi data for dropdown - lokasi yang belum dipakai + lokasi saat ini
$lokasiQuery = mysqli_query($koneksi, "
    SELECT l.id, l.nama_lokasi 
    FROM lokasi l 
    LEFT JOIN komoditas k ON l.id = k.nama_lokasi_id 
    WHERE k.nama_lokasi_id IS NULL 
       OR l.id = " . intval($data['nama_lokasi_id'] ?? 0) . "
    ORDER BY l.nama_lokasi ASC
");

if(isset($_POST['update'])){
    $nama = mysqli_real_escape_string($koneksi,$_POST['nama_komoditas']);
    $harga = floatval($_POST['harga']);
    $lokasi_id = !empty($_POST['nama_lokasi_id']) ? intval($_POST['nama_lokasi_id']) : NULL;
    
    if($lokasi_id) {
        mysqli_query($koneksi,"UPDATE komoditas SET nama_komoditas='$nama', harga='$harga', nama_lokasi_id='$lokasi_id' WHERE id='$id'");
    } else {
        mysqli_query($koneksi,"UPDATE komoditas SET nama_komoditas='$nama', harga='$harga', nama_lokasi_id=NULL WHERE id='$id'");
    }
    header("location:komoditas.php"); exit;
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Komoditas - Bazar Keliling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/custom.css" rel="stylesheet">
  </head>
  <body class="page-container">
    <?php include '../includes/navbar.php'; ?>

    <!-- Main Content -->
    <div class="container-fluid py-4 page-transition">
      <!-- Header Section -->
      <div class="row mb-4">
        <div class="col-12">
          <div class="d-flex justify-content-start align-items-center slide-in-left">
            <div>
              <h2 class="mb-0 gradient-text">
                <i class="fas fa-edit me-2"></i>
                Edit Komoditas
              </h2>
              <p class="text-muted mb-0">Ubah data komoditas bazar keliling</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Card -->
      <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">
          <div class="card-enhanced slide-in-right hover-lift">
            <div class="card-header-enhanced">
              <h5 class="mb-0">
                <i class="fas fa-shopping-basket me-2"></i>
                Form Edit Komoditas
              </h5>
            </div>
            <div class="card-body-modern">
              <form method="post" class="form-enhanced">
                <div class="form-group-modern mb-4">
                  <label class="form-label-modern">
                    <i class="fas fa-tag me-2"></i>
                    Nama Komoditas
                  </label>
                  <input class="form-control-modern" name="nama_komoditas" 
                         value="<?= htmlspecialchars($data['nama_komoditas']) ?>" 
                         placeholder="Masukkan nama komoditas" required>
                </div>
                
                <div class="form-group-modern mb-4">
                  <label class="form-label-modern">
                    <i class="fas fa-money-bill-wave me-2"></i>
                    Harga (Rp)
                  </label>
                  <input class="form-control-modern" name="harga" type="number" step="0.01" 
                         value="<?= $data['harga'] ?>" 
                         placeholder="Masukkan harga komoditas" required>
                </div>
                
                <div class="form-group-modern mb-4">
                  <label class="form-label-modern">
                    <i class="fas fa-map-marker-alt me-2"></i>
                    Lokasi
                  </label>
                  <select class="form-control-modern" name="nama_lokasi_id">
                    <option value="">-- Pilih Lokasi (Opsional) --</option>
                    <?php while($lokasi = mysqli_fetch_assoc($lokasiQuery)): ?>
                      <option value="<?= $lokasi['id'] ?>" <?= ($data['nama_lokasi_id'] == $lokasi['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($lokasi['nama_lokasi']) ?>
                      </option>
                    <?php endwhile; ?>
                  </select>
                  <div class="form-text">Pilih lokasi dimana komoditas ini tersedia. Hanya lokasi yang belum memiliki komoditas yang ditampilkan.</div>
                </div>
                
                <div class="d-flex gap-3 justify-content-end">
                  <a href="komoditas.php" class="btn btn-outline-secondary btn-enhanced hover-lift">
                    <i class="fas fa-times me-2"></i>Batal
                  </a>
                  <button class="btn btn-primary-enhanced btn-enhanced hover-lift scale-in" name="update" type="submit">
                    <i class="fas fa-save me-2"></i>Update Komoditas
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>