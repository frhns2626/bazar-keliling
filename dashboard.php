<?php
include 'includes/auth_headers.php';
include 'config/koneksi.php';

// Check authentication and set headers
checkAuthAndRedirect();
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Bazar Keliling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/custom.css" rel="stylesheet">
  </head>
  <body class="page-container">
    <?php include 'includes/navbar.php'; ?>

    <!-- Main Content -->
    <div class="container-fluid py-4 page-transition">
      <!-- Welcome Section -->
      <div class="row mb-4">
        <div class="col-12">
          <div class="card-enhanced slide-in-left hover-lift">
            <div class="card-header-enhanced">
              <h4 class="mb-0">
                <i class="fas fa-home me-2"></i>
                Selamat Datang di Dashboard Bazar Keliling
              </h4>
            </div>
            <div class="card-body-modern">
              <p class="mb-0 text-muted">
                <i class="fas fa-info-circle me-2"></i>
                Kelola data lokasi, komoditas, jadwal, dan laporan bazar keliling dengan mudah melalui sistem manajemen ini.
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Statistics Cards -->
      <div class="row mb-4">
        <?php
        $c1 = mysqli_fetch_array(mysqli_query($koneksi,"SELECT COUNT(*) as cnt FROM lokasi"))['cnt'];
        $c2 = mysqli_fetch_array(mysqli_query($koneksi,"SELECT COUNT(*) as cnt FROM komoditas"))['cnt'];
        $c3 = mysqli_fetch_array(mysqli_query($koneksi,"SELECT COUNT(*) as cnt FROM jadwal"))['cnt'];
        ?>
        
        <div class="col-lg-4 col-md-6 mb-3">
          <div class="stats-card-enhanced slide-in-left hover-lift">
            <div class="stats-icon-enhanced">
              <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="stats-number-enhanced"><?= $c1 ?></div>
            <div class="stats-label-enhanced">Total Lokasi</div>
          </div>
        </div>
        
        <div class="col-lg-4 col-md-6 mb-3">
          <div class="stats-card-enhanced scale-in hover-lift">
            <div class="stats-icon-enhanced">
              <i class="fas fa-shopping-basket"></i>
            </div>
            <div class="stats-number-enhanced"><?= $c2 ?></div>
            <div class="stats-label-enhanced">Total Komoditas</div>
          </div>
        </div>
        
        <div class="col-lg-4 col-md-6 mb-3">
          <div class="stats-card-enhanced slide-in-right hover-lift">
            <div class="stats-icon-enhanced">
              <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="stats-number-enhanced"><?= $c3 ?></div>
            <div class="stats-label-enhanced">Total Jadwal</div>
          </div>
        </div>
      </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/auth-protection.js"></script>
  </body>
</html>