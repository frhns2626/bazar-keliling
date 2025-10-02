<?php
// Template Navbar untuk semua halaman
$current_page = basename($_SERVER['PHP_SELF'], '.php');
$current_dir = basename(dirname($_SERVER['PHP_SELF']));

// Cache busting untuk mencegah cache lama
$cache_version = '?v=' . time();
?>
<!-- Dropdown Fix CSS -->
<link href="<?= ($current_dir == 'lokasi' || $current_dir == 'komoditas' || $current_dir == 'jadwal' || $current_dir == 'laporan' || $current_dir == 'profil') ? '../assets/css/dropdown-fix.css' : 'assets/css/dropdown-fix.css' ?>" rel="stylesheet">

<!-- Enhanced Modern Navbar -->
<nav class="navbar navbar-expand-lg navbar-enhanced">
  <div class="container-fluid">
    <a class="navbar-brand navbar-brand-enhanced" href="<?= ($current_dir == 'lokasi' || $current_dir == 'komoditas' || $current_dir == 'jadwal' || $current_dir == 'laporan') ? '../dashboard.php' : 'dashboard.php' ?>">
      <i class="fas fa-store"></i>
      Bazar Keliling
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link nav-link-enhanced <?= ($current_page == 'dashboard') ? 'active' : '' ?>" href="<?= ($current_dir == 'lokasi' || $current_dir == 'komoditas' || $current_dir == 'jadwal' || $current_dir == 'laporan') ? '../dashboard.php' : 'dashboard.php' ?>">
            <i class="fas fa-home me-1"></i>Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-link-enhanced <?= ($current_dir == 'lokasi') ? 'active' : '' ?>" href="<?= ($current_dir == 'lokasi') ? 'lokasi.php' : (($current_dir == 'komoditas' || $current_dir == 'jadwal' || $current_dir == 'laporan') ? '../lokasi/lokasi.php' : 'lokasi/lokasi.php') ?>">
            <i class="fas fa-map-marker-alt me-1"></i>Lokasi
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-link-enhanced <?= ($current_dir == 'komoditas') ? 'active' : '' ?>" href="<?= ($current_dir == 'komoditas') ? 'komoditas.php' : (($current_dir == 'lokasi' || $current_dir == 'jadwal' || $current_dir == 'laporan') ? '../komoditas/komoditas.php' : 'komoditas/komoditas.php') ?>">
            <i class="fas fa-shopping-basket me-1"></i>Komoditas
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-link-enhanced <?= ($current_dir == 'jadwal') ? 'active' : '' ?>" href="<?= ($current_dir == 'jadwal') ? 'jadwal.php' : (($current_dir == 'lokasi' || $current_dir == 'komoditas' || $current_dir == 'laporan') ? '../jadwal/jadwal.php' : 'jadwal/jadwal.php') ?>">
            <i class="fas fa-calendar-alt me-1"></i>Jadwal
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-link-enhanced <?= ($current_dir == 'laporan') ? 'active' : '' ?>" href="<?= ($current_dir == 'laporan') ? 'laporan.php' : (($current_dir == 'lokasi' || $current_dir == 'komoditas' || $current_dir == 'jadwal') ? '../laporan/laporan.php' : 'laporan/laporan.php') ?>">
            <i class="fas fa-chart-bar me-1"></i>Laporan
          </a>
        </li>
      </ul>
      <ul class="navbar-nav">
        <li class="nav-item dropdown">
          <a class="nav-link nav-link-enhanced dropdown-toggle" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown">
            <i class="fas fa-user me-1"></i>Profil
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="<?= ($current_dir == 'lokasi' || $current_dir == 'komoditas' || $current_dir == 'jadwal' || $current_dir == 'laporan' || $current_dir == 'profil') ? '../profil/profil.php' : 'profil/profil.php' ?>">
              <i class="fas fa-user me-2"></i>Profil Saya
            </a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="<?= ($current_dir == 'lokasi' || $current_dir == 'komoditas' || $current_dir == 'jadwal' || $current_dir == 'laporan' || $current_dir == 'profil') ? '../logout.php' : 'logout.php' ?>" onclick="return confirm('Yakin ingin logout?')">
              <i class="fas fa-sign-out-alt me-2"></i>Logout
            </a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>
