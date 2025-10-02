<?php
/**
 * Data Dummy Generator untuk Sistem Bazar Keliling
 * Script untuk mengisi database dengan data dummy
 */

require_once 'config/koneksi.php';

echo "<h1>🚀 Data Dummy Generator - Bazar Keliling</h1>";
echo "<p>Mengisi database dengan data dummy...</p>";

// Clear existing data first
echo "<h2>🗑️ Membersihkan data lama...</h2>";
$clearQueries = [
    "DELETE FROM report_files" => "Menghapus report files",
    "DELETE FROM report_email_logs" => "Menghapus email logs", 
    "DELETE FROM scheduled_reports" => "Menghapus scheduled reports",
    "DELETE FROM jadwal" => "Menghapus jadwal",
    "DELETE FROM komoditas" => "Menghapus komoditas",
    "DELETE FROM lokasi" => "Menghapus lokasi",
    "DELETE FROM admin" => "Menghapus admin"
];

foreach ($clearQueries as $query => $description) {
    runQuery($koneksi, $query, $description);
}

// Function untuk menjalankan query
function runQuery($koneksi, $query, $description) {
    echo "<p>🔄 $description...</p>";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<p>✅ $description berhasil!</p>";
        return true;
    } else {
        $error = mysqli_error($koneksi);
        if (strpos($error, 'Duplicate entry') !== false) {
            echo "<p>⚠️ $description sudah ada (duplicate entry)</p>";
            return true; // Consider duplicate as success
        } else {
            echo "<p>❌ Error: " . $error . "</p>";
            return false;
        }
    }
}

// Function untuk menghitung jumlah data
function countData($koneksi, $table) {
    $result = mysqli_query($koneksi, "SELECT COUNT(*) as count FROM $table");
    $row = mysqli_fetch_assoc($result);
    return $row['count'];
}

echo "<h2>📊 Mengisi Data Dummy...</h2>";

// 1. Data Lokasi (20 data)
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

foreach ($lokasiData as $lokasi) {
    $query = "INSERT INTO lokasi (nama_lokasi, alamat) VALUES ('" . mysqli_real_escape_string($koneksi, $lokasi[0]) . "', '" . mysqli_real_escape_string($koneksi, $lokasi[1]) . "')";
    runQuery($koneksi, $query, "Menambah lokasi: " . $lokasi[0]);
}

// 2. Data Komoditas (20 data)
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

foreach ($komoditasData as $komoditas) {
    $query = "INSERT INTO komoditas (nama_komoditas, harga) VALUES ('" . mysqli_real_escape_string($koneksi, $komoditas[0]) . "', " . $komoditas[1] . ")";
    runQuery($koneksi, $query, "Menambah komoditas: " . $komoditas[0]);
}

// 3. Data Jadwal (20 data) - Setiap lokasi hanya 1 jadwal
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

foreach ($jadwalData as $jadwal) {
    $query = "INSERT INTO jadwal (tanggal, jam_mulai, jam_selesai, lokasi_id) VALUES ('" . $jadwal[0] . "', '" . $jadwal[1] . "', '" . $jadwal[2] . "', " . $jadwal[3] . ")";
    runQuery($koneksi, $query, "Menambah jadwal: " . $jadwal[0]);
}

// 4. Data Admin (1 data)
$query = "INSERT INTO admin (username, password) VALUES ('admin', 'admin123')";
runQuery($koneksi, $query, "Menambah admin");

// 5. Data Scheduled Reports (5 data)
$scheduledReportsData = [
    ['Laporan Harian Otomatis', 'daily_summary', 'daily', 'admin@bazarkeliling.com', 1],
    ['Laporan Mingguan Performa', 'weekly_summary', 'weekly', 'admin@bazarkeliling.com,manager@bazarkeliling.com', 1],
    ['Analisis Komoditas Bulanan', 'commodity_analysis', 'monthly', 'admin@bazarkeliling.com', 1],
    ['Performa Lokasi Mingguan', 'location_performance', 'weekly', 'admin@bazarkeliling.com', 1],
    ['Overview Jadwal Harian', 'schedule_overview', 'daily', 'admin@bazarkeliling.com', 0]
];

foreach ($scheduledReportsData as $report) {
    $query = "INSERT INTO scheduled_reports (name, report_type, schedule_type, email_recipients, is_active) VALUES ('" . mysqli_real_escape_string($koneksi, $report[0]) . "', '" . $report[1] . "', '" . $report[2] . "', '" . mysqli_real_escape_string($koneksi, $report[3]) . "', " . $report[4] . ")";
    runQuery($koneksi, $query, "Menambah scheduled report: " . $report[0]);
}

// 6. Data Report Email Logs (10 data)
$emailLogsData = [
    [1, 'admin@bazarkeliling.com', 'reports/daily_summary_2024-01-15.pdf', '2024-01-15 08:00:00'],
    [1, 'admin@bazarkeliling.com', 'reports/daily_summary_2024-01-16.pdf', '2024-01-16 08:00:00'],
    [2, 'admin@bazarkeliling.com,manager@bazarkeliling.com', 'reports/weekly_summary_2024-01-15.pdf', '2024-01-15 09:00:00'],
    [3, 'admin@bazarkeliling.com', 'reports/commodity_analysis_2024-01-15.pdf', '2024-01-15 10:00:00'],
    [4, 'admin@bazarkeliling.com', 'reports/location_performance_2024-01-15.pdf', '2024-01-15 11:00:00'],
    [1, 'admin@bazarkeliling.com', 'reports/daily_summary_2024-01-17.pdf', '2024-01-17 08:00:00'],
    [2, 'admin@bazarkeliling.com,manager@bazarkeliling.com', 'reports/weekly_summary_2024-01-22.pdf', '2024-01-22 09:00:00'],
    [3, 'admin@bazarkeliling.com', 'reports/commodity_analysis_2024-01-22.pdf', '2024-01-22 10:00:00'],
    [4, 'admin@bazarkeliling.com', 'reports/location_performance_2024-01-22.pdf', '2024-01-22 11:00:00'],
    [1, 'admin@bazarkeliling.com', 'reports/daily_summary_2024-01-24.pdf', '2024-01-24 08:00:00']
];

foreach ($emailLogsData as $log) {
    $query = "INSERT INTO report_email_logs (report_id, recipients, file_path, sent_at) VALUES (" . $log[0] . ", '" . mysqli_real_escape_string($koneksi, $log[1]) . "', '" . mysqli_real_escape_string($koneksi, $log[2]) . "', '" . $log[3] . "')";
    runQuery($koneksi, $query, "Menambah email log: " . $log[2]);
}

// 7. Data Report Files (20 data)
$reportFilesData = [
    [1, 'daily_summary_2024-01-15.pdf', 'reports/daily_summary_2024-01-15.pdf', 1024000, 'pdf', '2024-01-15 08:00:00'],
    [1, 'daily_summary_2024-01-15.xlsx', 'reports/daily_summary_2024-01-15.xlsx', 512000, 'excel', '2024-01-15 08:00:00'],
    [1, 'daily_summary_2024-01-15.csv', 'reports/daily_summary_2024-01-15.csv', 256000, 'csv', '2024-01-15 08:00:00'],
    [1, 'daily_summary_2024-01-15.json', 'reports/daily_summary_2024-01-15.json', 128000, 'json', '2024-01-15 08:00:00'],
    [2, 'weekly_summary_2024-01-15.pdf', 'reports/weekly_summary_2024-01-15.pdf', 2048000, 'pdf', '2024-01-15 09:00:00'],
    [2, 'weekly_summary_2024-01-15.xlsx', 'reports/weekly_summary_2024-01-15.xlsx', 1024000, 'excel', '2024-01-15 09:00:00'],
    [2, 'weekly_summary_2024-01-15.csv', 'reports/weekly_summary_2024-01-15.csv', 512000, 'csv', '2024-01-15 09:00:00'],
    [2, 'weekly_summary_2024-01-15.json', 'reports/weekly_summary_2024-01-15.json', 256000, 'json', '2024-01-15 09:00:00'],
    [3, 'commodity_analysis_2024-01-15.pdf', 'reports/commodity_analysis_2024-01-15.pdf', 1536000, 'pdf', '2024-01-15 10:00:00'],
    [3, 'commodity_analysis_2024-01-15.xlsx', 'reports/commodity_analysis_2024-01-15.xlsx', 768000, 'excel', '2024-01-15 10:00:00'],
    [3, 'commodity_analysis_2024-01-15.csv', 'reports/commodity_analysis_2024-01-15.csv', 384000, 'csv', '2024-01-15 10:00:00'],
    [3, 'commodity_analysis_2024-01-15.json', 'reports/commodity_analysis_2024-01-15.json', 192000, 'json', '2024-01-15 10:00:00'],
    [4, 'location_performance_2024-01-15.pdf', 'reports/location_performance_2024-01-15.pdf', 1280000, 'pdf', '2024-01-15 11:00:00'],
    [4, 'location_performance_2024-01-15.xlsx', 'reports/location_performance_2024-01-15.xlsx', 640000, 'excel', '2024-01-15 11:00:00'],
    [4, 'location_performance_2024-01-15.csv', 'reports/location_performance_2024-01-15.csv', 320000, 'csv', '2024-01-15 11:00:00'],
    [4, 'location_performance_2024-01-15.json', 'reports/location_performance_2024-01-15.json', 160000, 'json', '2024-01-15 11:00:00'],
    [5, 'schedule_overview_2024-01-15.pdf', 'reports/schedule_overview_2024-01-15.pdf', 896000, 'pdf', '2024-01-15 12:00:00'],
    [5, 'schedule_overview_2024-01-15.xlsx', 'reports/schedule_overview_2024-01-15.xlsx', 448000, 'excel', '2024-01-15 12:00:00'],
    [5, 'schedule_overview_2024-01-15.csv', 'reports/schedule_overview_2024-01-15.csv', 224000, 'csv', '2024-01-15 12:00:00'],
    [5, 'schedule_overview_2024-01-15.json', 'reports/schedule_overview_2024-01-15.json', 112000, 'json', '2024-01-15 12:00:00']
];

foreach ($reportFilesData as $file) {
    $query = "INSERT INTO report_files (report_id, file_name, file_path, file_size, file_format, generated_at) VALUES (" . $file[0] . ", '" . mysqli_real_escape_string($koneksi, $file[1]) . "', '" . mysqli_real_escape_string($koneksi, $file[2]) . "', " . $file[3] . ", '" . $file[4] . "', '" . $file[5] . "')";
    runQuery($koneksi, $query, "Menambah report file: " . $file[1]);
}

echo "<h2>📊 Ringkasan Data Dummy</h2>";

// Tampilkan ringkasan data
$tables = ['lokasi', 'komoditas', 'jadwal', 'admin', 'scheduled_reports', 'report_email_logs', 'report_files'];

echo "<table border='1' cellpadding='10' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background-color: #f2f2f2;'><th>Tabel</th><th>Jumlah Data</th></tr>";

foreach ($tables as $table) {
    $count = countData($koneksi, $table);
    echo "<tr><td>" . ucwords(str_replace('_', ' ', $table)) . "</td><td style='text-align: center;'>" . $count . "</td></tr>";
}

echo "</table>";

echo "<h2>🎉 Data Dummy Berhasil Diisi!</h2>";
echo "<p>Total data yang berhasil diisi:</p>";
echo "<ul>";
echo "<li>✅ 20 Lokasi (Pasar-pasar di Jakarta dan Tangerang)</li>";
echo "<li>✅ 20 Komoditas (Berbagai jenis barang kebutuhan)</li>";
echo "<li>✅ 20 Jadwal (Jadwal bazar dari Jan-Feb 2024)</li>";
echo "<li>✅ 1 Admin (Username: admin, Password: admin123)</li>";
echo "<li>✅ 5 Scheduled Reports (Berbagai jenis laporan otomatis)</li>";
echo "<li>✅ 10 Email Logs (Riwayat pengiriman email)</li>";
echo "<li>✅ 20 Report Files (File laporan dalam berbagai format)</li>";
echo "</ul>";

echo "<h3>🔗 Link untuk Testing:</h3>";
echo "<ul>";
echo "<li><a href='lokasi/lokasi.php'>📍 Data Lokasi</a></li>";
echo "<li><a href='komoditas/komoditas.php'>🛒 Data Komoditas</a></li>";
echo "<li><a href='jadwal/jadwal.php'>📅 Data Jadwal</a></li>";
echo "<li><a href='laporan/laporan.php'>📊 Data Laporan</a></li>";
echo "<li><a href='scheduled_reports/scheduled_reports.php'>⏰ Scheduled Reports</a></li>";
echo "</ul>";

echo "<h3>🔑 Login Credentials:</h3>";
echo "<p><strong>Username:</strong> admin</p>";
echo "<p><strong>Password:</strong> admin123</p>";

mysqli_close($koneksi);
?>
