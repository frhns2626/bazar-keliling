<?php
/**
 * Preview Data Dummy
 * Script untuk melihat preview data dummy sebelum diinsert ke database
 */

echo "<h1>👀 Preview Data Dummy - Bazar Keliling</h1>";
echo "<p>Berikut adalah preview data dummy yang akan diinsert ke database:</p>";

// Data Lokasi
$lokasiData = [
    ['Pasar Senen', 'Jl. Senen Raya No. 1, Jakarta Pusat'],
    ['Pasar Tanah Abang', 'Jl. Tanah Abang I No. 1, Jakarta Pusat'],
    ['Pasar Glodok', 'Jl. Pancoran Raya No. 1, Jakarta Barat'],
    ['Pasar Mangga Dua', 'Jl. Mangga Dua Raya No. 1, Jakarta Utara'],
    ['Pasar Cipulir', 'Jl. Cipulir Raya No. 1, Jakarta Selatan'],
    ['Pasar Tebet', 'Jl. Tebet Raya No. 1, Jakarta Selatan'],
    ['Pasar Kebayoran', 'Jl. Kebayoran Lama No. 1, Jakarta Selatan'],
    ['Pasar Blok M', 'Jl. Blok M Raya No. 1, Jakarta Selatan'],
    ['Pasar Kemang', 'Jl. Kemang Raya No. 1, Jakarta Selatan'],
    ['Pasar Pondok Indah', 'Jl. Pondok Indah Raya No. 1, Jakarta Selatan'],
    ['Pasar Cilandak', 'Jl. Cilandak Raya No. 1, Jakarta Selatan'],
    ['Pasar Lebak Bulus', 'Jl. Lebak Bulus Raya No. 1, Jakarta Selatan'],
    ['Pasar Cipete', 'Jl. Cipete Raya No. 1, Jakarta Selatan'],
    ['Pasar Fatmawati', 'Jl. Fatmawati Raya No. 1, Jakarta Selatan'],
    ['Pasar Pondok Labu', 'Jl. Pondok Labu Raya No. 1, Jakarta Selatan'],
    ['Pasar Ciputat', 'Jl. Ciputat Raya No. 1, Tangerang Selatan'],
    ['Pasar Serpong', 'Jl. Serpong Raya No. 1, Tangerang Selatan'],
    ['Pasar BSD', 'Jl. BSD Raya No. 1, Tangerang Selatan'],
    ['Pasar Alam Sutera', 'Jl. Alam Sutera Raya No. 1, Tangerang Selatan'],
    ['Pasar Gading Serpong', 'Jl. Gading Serpong Raya No. 1, Tangerang Selatan']
];

// Data Komoditas
$komoditasData = [
    ['Beras Premium', 15000],
    ['Beras Medium', 12000],
    ['Beras Murah', 10000],
    ['Gula Pasir', 15000],
    ['Minyak Goreng', 18000],
    ['Telur Ayam', 25000],
    ['Daging Sapi', 120000],
    ['Daging Ayam', 35000],
    ['Ikan Segar', 45000],
    ['Sayuran Segar', 8000],
    ['Buah-buahan', 15000],
    ['Susu UHT', 12000],
    ['Roti Tawar', 8000],
    ['Mie Instan', 3000],
    ['Kecap Manis', 5000],
    ['Sambal Botol', 4000],
    ['Kerupuk', 2000],
    ['Snack Ringan', 5000],
    ['Minuman Kemasan', 3000],
    ['Air Mineral', 2000]
];

// Data Jadwal
$jadwalData = [
    ['2024-01-15', '08:00:00', '16:00:00', 1],
    ['2024-01-16', '09:00:00', '17:00:00', 2],
    ['2024-01-17', '08:30:00', '16:30:00', 3],
    ['2024-01-18', '09:30:00', '17:30:00', 4],
    ['2024-01-19', '08:00:00', '16:00:00', 5],
    ['2024-01-20', '09:00:00', '17:00:00', 6],
    ['2024-01-21', '08:30:00', '16:30:00', 7],
    ['2024-01-22', '09:30:00', '17:30:00', 8],
    ['2024-01-23', '08:00:00', '16:00:00', 9],
    ['2024-01-24', '09:00:00', '17:00:00', 10],
    ['2024-01-25', '08:30:00', '16:30:00', 11],
    ['2024-01-26', '09:30:00', '17:30:00', 12],
    ['2024-01-27', '08:00:00', '16:00:00', 13],
    ['2024-01-28', '09:00:00', '17:00:00', 14],
    ['2024-01-29', '08:30:00', '16:30:00', 15],
    ['2024-01-30', '09:30:00', '17:30:00', 16],
    ['2024-01-31', '08:00:00', '16:00:00', 17],
    ['2024-02-01', '09:00:00', '17:00:00', 18],
    ['2024-02-02', '08:30:00', '16:30:00', 19],
    ['2024-02-03', '09:30:00', '17:30:00', 20]
];

// Data Scheduled Reports
$scheduledReportsData = [
    ['Laporan Harian Otomatis', 'daily_summary', 'daily', 'admin@bazarkeliling.com', 1],
    ['Laporan Mingguan Performa', 'weekly_summary', 'weekly', 'admin@bazarkeliling.com,manager@bazarkeliling.com', 1],
    ['Analisis Komoditas Bulanan', 'commodity_analysis', 'monthly', 'admin@bazarkeliling.com', 1],
    ['Performa Lokasi Mingguan', 'location_performance', 'weekly', 'admin@bazarkeliling.com', 1],
    ['Overview Jadwal Harian', 'schedule_overview', 'daily', 'admin@bazarkeliling.com', 0]
];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Data Dummy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .preview-table {
            margin-bottom: 30px;
        }
        .preview-table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        .preview-table td {
            vertical-align: middle;
        }
        .action-buttons {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }
        .action-buttons .btn {
            margin: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="action-buttons">
        <a href="generate_dummy_data.php" class="btn btn-success">
            <i class="fas fa-plus"></i> Generate Data
        </a>
        <a href="clear_dummy_data.php" class="btn btn-danger">
            <i class="fas fa-trash"></i> Clear Data
        </a>
        <a href="index.php" class="btn btn-secondary">
            <i class="fas fa-home"></i> Home
        </a>
    </div>

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <h2>📍 Data Lokasi (20 data)</h2>
                <div class="table-responsive">
                    <table class="table table-striped preview-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Lokasi</th>
                                <th>Alamat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lokasiData as $index => $lokasi): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($lokasi[0]) ?></td>
                                <td><?= htmlspecialchars($lokasi[1]) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <h2>🛒 Data Komoditas (20 data)</h2>
                <div class="table-responsive">
                    <table class="table table-striped preview-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Komoditas</th>
                                <th>Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($komoditasData as $index => $komoditas): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($komoditas[0]) ?></td>
                                <td>Rp <?= number_format($komoditas[1], 0, ',', '.') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <h2>📅 Data Jadwal (20 data)</h2>
                <div class="table-responsive">
                    <table class="table table-striped preview-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Jam Mulai</th>
                                <th>Jam Selesai</th>
                                <th>Lokasi ID</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jadwalData as $index => $jadwal): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= $jadwal[0] ?></td>
                                <td><?= $jadwal[1] ?></td>
                                <td><?= $jadwal[2] ?></td>
                                <td><?= $jadwal[3] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <h2>⏰ Data Scheduled Reports (5 data)</h2>
                <div class="table-responsive">
                    <table class="table table-striped preview-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Report</th>
                                <th>Jenis Report</th>
                                <th>Jadwal</th>
                                <th>Email</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($scheduledReportsData as $index => $report): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($report[0]) ?></td>
                                <td><?= htmlspecialchars($report[1]) ?></td>
                                <td><?= htmlspecialchars($report[2]) ?></td>
                                <td><?= htmlspecialchars($report[3]) ?></td>
                                <td>
                                    <span class="badge bg-<?= $report[4] ? 'success' : 'secondary' ?>">
                                        <?= $report[4] ? 'Aktif' : 'Nonaktif' ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <h2>📊 Ringkasan Data Dummy</h2>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">📈 Statistik Data</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-map-marker-alt text-primary me-2"></i>20 Lokasi</li>
                                    <li><i class="fas fa-shopping-basket text-success me-2"></i>20 Komoditas</li>
                                    <li><i class="fas fa-calendar-alt text-info me-2"></i>20 Jadwal</li>
                                    <li><i class="fas fa-user text-warning me-2"></i>1 Admin</li>
                                    <li><i class="fas fa-clock text-danger me-2"></i>5 Scheduled Reports</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">🔑 Login Credentials</h5>
                            </div>
                            <div class="card-body">
                                <p><strong>Username:</strong> admin</p>
                                <p><strong>Password:</strong> admin123</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="generate_dummy_data.php" class="btn btn-success btn-lg">
                        <i class="fas fa-plus me-2"></i>Generate Data Dummy
                    </a>
                    <a href="clear_dummy_data.php" class="btn btn-danger btn-lg">
                        <i class="fas fa-trash me-2"></i>Clear All Data
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
