<?php
session_start();
if (!isset($_SESSION['login'])) header("location:../index.php");
include '../config/koneksi.php';
$id = intval($_GET['id']);
$data = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT jadwal.*, lokasi.nama_lokasi FROM jadwal JOIN lokasi ON jadwal.lokasi_id = lokasi.id WHERE jadwal.id='$id'"));
if(!$data){ header("location:jadwal.php"); exit; }
if(isset($_POST['update'])){
    $lokasi_id = intval($_POST['lokasi_id']);
    $tanggal_mulai = mysqli_real_escape_string($koneksi,$_POST['tanggal_mulai']);
    $tanggal_selesai = mysqli_real_escape_string($koneksi,$_POST['tanggal_selesai']);
    $jam_mulai = mysqli_real_escape_string($koneksi,$_POST['jam_mulai']);
    $jam_selesai = mysqli_real_escape_string($koneksi,$_POST['jam_selesai']);
    
    // Validasi tanggal selesai tidak boleh lebih kecil dari tanggal mulai
    if(strtotime($tanggal_selesai) < strtotime($tanggal_mulai)) {
        echo "<script>alert('Tanggal selesai tidak boleh lebih kecil dari tanggal mulai!');</script>";
    } else {
        $query = "UPDATE jadwal SET lokasi_id='$lokasi_id', tanggal_mulai='$tanggal_mulai', tanggal_selesai='$tanggal_selesai', jam_mulai='$jam_mulai', jam_selesai='$jam_selesai' WHERE id='$id'";
        
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Jadwal berhasil diperbarui!'); window.location='jadwal.php';</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($koneksi) . "');</script>";
        }
    }
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Jadwal - Bazar Keliling</title>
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
                Edit Jadwal
              </h2>
              <p class="text-muted mb-0">Ubah data jadwal bazar keliling</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Card -->
      <div class="row">
        <div class="col-lg-8">
          <div class="card-enhanced slide-in-right hover-lift">
            <div class="card-body-modern p-4">
              <form method="post" class="form-enhanced">
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label for="lokasi_id" class="form-label fw-semibold">
                      <i class="fas fa-map-marker-alt me-2 text-primary"></i>Lokasi
                    </label>
                    <select class="form-control form-control-modern" id="lokasi_id" name="lokasi_id" required>
                      <?php 
                      // Ambil semua lokasi untuk edit (termasuk yang sedang dipilih)
                      $sq=mysqli_query($koneksi,"SELECT * FROM lokasi ORDER BY nama_lokasi ASC"); 
                      while($l=mysqli_fetch_assoc($sq)){
                        $sel = ($l['id']==$data['lokasi_id'])? 'selected':'';
                        echo "<option value='{$l['id']}' $sel>".htmlspecialchars($l['nama_lokasi'])."</option>";
                      } 
                      ?>
                    </select>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="tanggal_mulai" class="form-label fw-semibold">
                      <i class="fas fa-calendar me-2 text-success"></i>Tanggal Mulai
                    </label>
                    <input type="date" class="form-control form-control-modern" id="tanggal_mulai" name="tanggal_mulai" value="<?= $data['tanggal_mulai'] ?>" required>
                  </div>
                </div>
                
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label for="tanggal_selesai" class="form-label fw-semibold">
                      <i class="fas fa-calendar me-2 text-success"></i>Tanggal Selesai
                    </label>
                    <input type="date" class="form-control form-control-modern" id="tanggal_selesai" name="tanggal_selesai" value="<?= $data['tanggal_selesai'] ?>" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <!-- Spacer untuk layout yang seimbang -->
                  </div>
                </div>
                
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label for="jam_mulai" class="form-label fw-semibold">
                      <i class="fas fa-clock me-2 text-info"></i>Jam Mulai
                    </label>
                    <input type="time" class="form-control form-control-modern" id="jam_mulai" name="jam_mulai" value="<?= $data['jam_mulai'] ?>" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="jam_selesai" class="form-label fw-semibold">
                      <i class="fas fa-clock me-2 text-warning"></i>Jam Selesai
                    </label>
                    <input type="time" class="form-control form-control-modern" id="jam_selesai" name="jam_selesai" value="<?= $data['jam_selesai'] ?>" required>
                  </div>
                </div>

                <div class="d-flex gap-2">
                  <button type="submit" name="update" class="btn btn-primary-enhanced btn-lg hover-lift">
                    <i class="fas fa-save me-2"></i>Update Jadwal
                  </button>
                  <a href="jadwal.php" class="btn btn-outline-secondary btn-lg hover-lift">
                    <i class="fas fa-times me-2"></i>Batal
                  </a>
                </div>
              </form>
            </div>
          </div>
        </div>
        
        <div class="col-lg-4">
          <div class="card-enhanced slide-in-left hover-lift">
            <div class="card-body-modern p-4">
              <h5 class="fw-semibold mb-3">
                <i class="fas fa-info-circle me-2 text-info"></i>
                Informasi
              </h5>
              <div class="alert alert-info">
                <i class="fas fa-lightbulb me-2"></i>
                <strong>Cara menggunakan:</strong>
                <ol class="mb-0 mt-2">
                  <li>Edit lokasi bazar</li>
                  <li>Edit tanggal mulai</li>
                  <li>Edit tanggal selesai</li>
                  <li>Edit jam mulai dan selesai</li>
                  <li>Klik "Update Jadwal"</li>
                </ol>
              </div>
              
              <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                <strong>Tips:</strong><br>
                • Pastikan tanggal selesai tidak lebih kecil dari tanggal mulai<br>
                • Pastikan jam selesai lebih besar dari jam mulai<br>
                • Pilih lokasi yang sudah tersedia<br>
                • Tanggal tidak boleh di masa lalu
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tanggalMulai = document.getElementById('tanggal_mulai');
            const tanggalSelesai = document.getElementById('tanggal_selesai');
            const jamMulai = document.getElementById('jam_mulai');
            const jamSelesai = document.getElementById('jam_selesai');
            
            // Set minimum date to today
            const today = new Date().toISOString().split('T')[0];
            tanggalMulai.min = today;
            tanggalSelesai.min = today;
            
            // Validate tanggal selesai when tanggal mulai changes
            tanggalMulai.addEventListener('change', function() {
                tanggalSelesai.min = this.value;
                if (tanggalSelesai.value && tanggalSelesai.value < this.value) {
                    tanggalSelesai.value = this.value;
                }
            });
            
            // Validate tanggal selesai
            tanggalSelesai.addEventListener('change', function() {
                if (tanggalMulai.value && this.value < tanggalMulai.value) {
                    alert('Tanggal selesai tidak boleh lebih kecil dari tanggal mulai!');
                    this.value = tanggalMulai.value;
                }
            });
            
            // Validate jam selesai
            jamSelesai.addEventListener('change', function() {
                if (jamMulai.value && this.value <= jamMulai.value) {
                    alert('Jam selesai harus lebih besar dari jam mulai!');
                    this.focus();
                }
            });
            
            // Form validation before submit
            document.querySelector('form').addEventListener('submit', function(e) {
                if (tanggalSelesai.value < tanggalMulai.value) {
                    e.preventDefault();
                    alert('Tanggal selesai tidak boleh lebih kecil dari tanggal mulai!');
                    return false;
                }
                
                if (jamSelesai.value <= jamMulai.value) {
                    e.preventDefault();
                    alert('Jam selesai harus lebih besar dari jam mulai!');
                    return false;
                }
            });
        });
    </script>
  </body>
</html>