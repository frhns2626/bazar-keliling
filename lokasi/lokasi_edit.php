<?php
session_start();
if (!isset($_SESSION['login'])) header("location:index.php");
include '../config/koneksi.php';

$id = $_GET['id'];
$lokasi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM lokasi WHERE id='$id'"));

if (!$lokasi) {
    echo "<script>alert('Data lokasi tidak ditemukan!'); window.location='lokasi.php';</script>";
    exit;
}

// Proses form jika ada data yang dikirim
if ($_POST) {
    $nama_lokasi = mysqli_real_escape_string($koneksi, $_POST['nama_lokasi']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    
    $query = "UPDATE lokasi SET nama_lokasi='$nama_lokasi', alamat='$alamat' WHERE id='$id'";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data lokasi berhasil diperbarui!'); window.location='lokasi.php';</script>";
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
    <title>Edit Lokasi - Bazar Keliling</title>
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
                <div class="d-flex justify-content-start align-items-center slide-in-left">
                    <div>
                        <h2 class="mb-0 gradient-text">
                            <i class="fas fa-edit me-2"></i>
                            Edit Lokasi
                        </h2>
                        <p class="text-muted mb-0">Edit data lokasi bazar keliling</p>
                    </div>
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
                                    <input type="text" class="form-control form-control-modern" id="nama_lokasi" name="nama_lokasi" value="<?php echo htmlspecialchars($lokasi['nama_lokasi']); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="alamat" class="form-label fw-semibold">
                                        <i class="fas fa-location-dot me-2 text-success"></i>Alamat
                                    </label>
                                    <textarea class="form-control form-control-modern" id="alamat" name="alamat" rows="3" required><?php echo htmlspecialchars($lokasi['alamat']); ?></textarea>
                                </div>
                            </div>
                            

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary-enhanced btn-lg hover-lift">
                                    <i class="fas fa-save me-2"></i>Update Lokasi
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
                            Informasi
                        </h5>
                        <div class="alert alert-info">
                            <i class="fas fa-lightbulb me-2"></i>
                            <strong>Cara menggunakan:</strong>
                            <ol class="mb-0 mt-2">
                                <li>Edit nama lokasi</li>
                                <li>Edit alamat lengkap</li>
                                <li>Klik "Update Lokasi"</li>
                            </ol>
                        </div>
                        
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Tips:</strong><br>
                            • Gunakan alamat yang jelas dan lengkap<br>
                            • Sertakan nama jalan, kelurahan, dan kota<br>
                            • Pastikan alamat mudah ditemukan
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
