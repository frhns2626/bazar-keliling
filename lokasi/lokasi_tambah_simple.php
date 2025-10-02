<?php
session_start();
if (!isset($_SESSION['login'])) header("location:index.php");
include 'koneksi.php';

// Proses form jika ada data yang dikirim
if ($_POST) {
    $nama_lokasi = mysqli_real_escape_string($koneksi, $_POST['nama_lokasi']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $latitude = mysqli_real_escape_string($koneksi, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($koneksi, $_POST['longitude']);
    
    $query = "INSERT INTO lokasi (nama_lokasi, alamat, latitude, longitude) VALUES ('$nama_lokasi', '$alamat', '$latitude', '$longitude')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data lokasi berhasil ditambahkan!'); window.location='lokasi.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Lokasi - Bazar Keliling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/custom.css" rel="stylesheet">
    <link href="custom.css" rel="stylesheet">
</head>
<body class="page-container">
    <?php include '../includes/navbar.php'; ?>

    <!-- Main Content -->
    <div class="container-fluid py-4 page-transition">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center slide-in-left">
                    <div>
                        <h2 class="mb-0 gradient-text">
                            <i class="fas fa-plus me-2"></i>
                            Tambah Lokasi Baru
                        </h2>
                        <p class="text-muted mb-0">Tambahkan lokasi bazar keliling baru</p>
                    </div>
                    <a href="lokasi.php" class="btn btn-secondary btn-lg hover-lift scale-in">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card-enhanced slide-in-right hover-lift">
                    <div class="card-body-modern p-4">
                        <form method="POST" id="lokasiForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nama_lokasi" class="form-label fw-semibold">
                                        <i class="fas fa-map-marker-alt me-2 text-primary"></i>Nama Lokasi
                                    </label>
                                    <input type="text" class="form-control form-control-modern" id="nama_lokasi" name="nama_lokasi" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="alamat" class="form-label fw-semibold">
                                        <i class="fas fa-location-dot me-2 text-success"></i>Alamat
                                    </label>
                                    <textarea class="form-control form-control-modern" id="alamat" name="alamat" rows="3" required></textarea>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="latitude" class="form-label fw-semibold">
                                        <i class="fas fa-globe me-2 text-info"></i>Latitude
                                    </label>
                                    <input type="number" step="any" class="form-control form-control-modern" id="latitude" name="latitude" placeholder="-6.2088" required>
                                    <small class="text-muted">Contoh: -6.2088 untuk Jakarta</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="longitude" class="form-label fw-semibold">
                                        <i class="fas fa-globe me-2 text-info"></i>Longitude
                                    </label>
                                    <input type="number" step="any" class="form-control form-control-modern" id="longitude" name="longitude" placeholder="106.8456" required>
                                    <small class="text-muted">Contoh: 106.8456 untuk Jakarta</small>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary-enhanced btn-lg hover-lift">
                                    <i class="fas fa-save me-2"></i>Simpan Lokasi
                                </button>
                                <a href="lokasi.php" class="btn btn-outline-secondary btn-lg hover-lift">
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
                            Cara Mendapatkan Koordinat
                        </h5>
                        <div class="alert alert-info">
                            <i class="fas fa-lightbulb me-2"></i>
                            <strong>Cara mendapatkan koordinat:</strong>
                            <ol class="mb-0 mt-2">
                                <li>Buka <a href="https://maps.google.com" target="_blank">Google Maps</a></li>
                                <li>Cari lokasi yang diinginkan</li>
                                <li>Klik kanan pada lokasi</li>
                                <li>Pilih koordinat yang muncul</li>
                                <li>Copy dan paste ke form ini</li>
                            </ol>
                        </div>
                        
                        <div class="alert alert-success">
                            <i class="fas fa-map-marked-alt me-2"></i>
                            <strong>Contoh Koordinat:</strong><br>
                            <strong>Jakarta:</strong> -6.2088, 106.8456<br>
                            <strong>Surabaya:</strong> -7.2575, 112.7521<br>
                            <strong>Bandung:</strong> -6.9175, 107.6191
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
