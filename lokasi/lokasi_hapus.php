<?php
session_start();
if (!isset($_SESSION['login'])) header("location:index.php");
include '../config/koneksi.php';

$id = $_GET['id'];

// Ambil data lokasi untuk konfirmasi
$lokasi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM lokasi WHERE id='$id'"));

if (!$lokasi) {
    echo "<script>alert('Data lokasi tidak ditemukan!'); window.location='lokasi.php';</script>";
    exit;
}

// Cek apakah ada jadwal yang menggunakan lokasi ini
$jadwalCount = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as count FROM jadwal WHERE lokasi_id='$id'"));
$jadwalCount = $jadwalCount['count'];

// Ambil data jadwal yang akan terhapus
$jadwalData = [];
if ($jadwalCount > 0) {
    $jadwalQuery = "SELECT tanggal_mulai, tanggal_selesai, jam_mulai, jam_selesai FROM jadwal WHERE lokasi_id='$id' ORDER BY tanggal_mulai";
    $jadwalResult = mysqli_query($koneksi, $jadwalQuery);
    while ($row = mysqli_fetch_assoc($jadwalResult)) {
        $jadwalData[] = $row;
    }
}

// Proses hapus jika konfirmasi
if (isset($_POST['confirm_delete'])) {
    $query = "DELETE FROM lokasi WHERE id='$id'";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data lokasi berhasil dihapus!'); window.location='lokasi.php';</script>";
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
    <title>Hapus Lokasi - Bazar Keliling</title>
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
                <div class="d-flex justify-content-between align-items-center slide-in-left">
                    <div>
                        <h2 class="mb-0 gradient-text">
                            <i class="fas fa-trash me-2"></i>
                            Hapus Lokasi
                        </h2>
                        <p class="text-muted mb-0">Konfirmasi penghapusan data lokasi</p>
                    </div>
                    <a href="lokasi.php" class="btn btn-secondary btn-lg hover-lift scale-in">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Confirmation Card -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card-enhanced slide-in-right hover-lift">
                    <div class="card-body-modern p-4">
                        <div class="text-center mb-4">
                            <div class="alert-icon mb-3">
                                <i class="fas fa-exclamation-triangle text-warning" style="font-size: 4rem;"></i>
                            </div>
                            <h4 class="fw-semibold text-warning">Konfirmasi Penghapusan</h4>
                            <p class="text-muted">Apakah Anda yakin ingin menghapus data lokasi berikut?</p>
                        </div>

                        <!-- Data Preview -->
                        <div class="card border-warning mb-4">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0">
                                    <i class="fas fa-map-marker-alt me-2"></i>
                                    Detail Lokasi
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold text-primary">
                                            <i class="fas fa-map-marker-alt me-2"></i>Nama Lokasi
                                        </label>
                                        <div class="form-control-plaintext bg-light p-2 rounded">
                                            <?php echo htmlspecialchars($lokasi['nama_lokasi']); ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold text-success">
                                            <i class="fas fa-location-dot me-2"></i>Alamat
                                        </label>
                                        <div class="form-control-plaintext bg-light p-2 rounded">
                                            <?php echo htmlspecialchars($lokasi['alamat']); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php if ($jadwalCount > 0): ?>
                        <!-- Jadwal yang akan terhapus -->
                        <div class="card border-danger mb-4">
                            <div class="card-header bg-danger text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-calendar-times me-2"></i>
                                    Jadwal yang Akan Terhapus (<?php echo $jadwalCount; ?> jadwal)
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-warning mb-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Perhatian!</strong> Lokasi ini memiliki <?php echo $jadwalCount; ?> jadwal yang akan ikut terhapus karena menggunakan CASCADE DELETE.
                                </div>
                                
                                <?php if (count($jadwalData) > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-sm table-striped">
                                        <thead>
                                            <tr>
                                                <th>Tanggal Mulai</th>
                                                <th>Tanggal Selesai</th>
                                                <th>Jam Mulai</th>
                                                <th>Jam Selesai</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($jadwalData as $jadwal): ?>
                                            <tr>
                                                <td><?php echo date('d/m/Y', strtotime($jadwal['tanggal_mulai'])); ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($jadwal['tanggal_selesai'])); ?></td>
                                                <td><?php echo date('H:i', strtotime($jadwal['jam_mulai'])); ?></td>
                                                <td><?php echo date('H:i', strtotime($jadwal['jam_selesai'])); ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Warning Message -->
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Peringatan!</strong> Tindakan ini tidak dapat dibatalkan. 
                            Data lokasi<?php echo $jadwalCount > 0 ? ' dan ' . $jadwalCount . ' jadwal terkait' : ''; ?> akan dihapus secara permanen dari database.
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 justify-content-center">
                            <form method="POST" class="d-inline">
                                <button type="submit" name="confirm_delete" class="btn btn-danger btn-lg hover-lift">
                                    <i class="fas fa-trash me-2"></i>Ya, Hapus Data
                                </button>
                            </form>
                            <a href="lokasi.php" class="btn btn-outline-secondary btn-lg hover-lift">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>