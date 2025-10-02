<?php
/**
 * Clear Dummy Data Script
 * Script untuk menghapus semua data dummy dari database
 */

require_once 'config/koneksi.php';

echo "<h1>🗑️ Clear Dummy Data - Bazar Keliling</h1>";
echo "<p>Menghapus semua data dummy dari database...</p>";

// Function untuk menjalankan query
function runQuery($koneksi, $query, $description) {
    echo "<p>🔄 $description...</p>";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<p>✅ $description berhasil!</p>";
        return true;
    } else {
        echo "<p>❌ Error: " . mysqli_error($koneksi) . "</p>";
        return false;
    }
}

// Function untuk menghitung jumlah data
function countData($koneksi, $table) {
    $result = mysqli_query($koneksi, "SELECT COUNT(*) as count FROM $table");
    $row = mysqli_fetch_assoc($result);
    return $row['count'];
}

echo "<h2>⚠️ Peringatan!</h2>";
echo "<p>Script ini akan menghapus <strong>SEMUA DATA</strong> dari database!</p>";
echo "<p>Pastikan Anda sudah backup data penting sebelum melanjutkan.</p>";

// Konfirmasi
if (!isset($_GET['confirm'])) {
    echo "<p><a href='?confirm=yes' style='background-color: #dc3545; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>⚠️ YA, HAPUS SEMUA DATA</a></p>";
    echo "<p><a href='index.php' style='background-color: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>❌ BATAL</a></p>";
    exit;
}

if ($_GET['confirm'] !== 'yes') {
    echo "<p>❌ Konfirmasi tidak valid. <a href='index.php'>Kembali ke halaman utama</a></p>";
    exit;
}

echo "<h2>🗑️ Menghapus Data Dummy...</h2>";

// Hapus data dalam urutan yang benar (foreign key constraints)
$deleteQueries = [
    "DELETE FROM report_files" => "Menghapus report files",
    "DELETE FROM report_email_logs" => "Menghapus email logs",
    "DELETE FROM scheduled_reports" => "Menghapus scheduled reports",
    "DELETE FROM jadwal" => "Menghapus jadwal",
    "DELETE FROM komoditas" => "Menghapus komoditas", // Hapus komoditas dulu karena ada FK ke lokasi
    "DELETE FROM lokasi" => "Menghapus lokasi",
    "DELETE FROM admin" => "Menghapus admin"
];

foreach ($deleteQueries as $query => $description) {
    runQuery($koneksi, $query, $description);
}

echo "<h2>📊 Ringkasan Penghapusan Data</h2>";

// Tampilkan ringkasan data setelah penghapusan
$tables = ['lokasi', 'komoditas', 'jadwal', 'admin', 'scheduled_reports', 'report_email_logs', 'report_files'];

echo "<table border='1' cellpadding='10' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background-color: #f2f2f2;'><th>Tabel</th><th>Jumlah Data</th></tr>";

foreach ($tables as $table) {
    $count = countData($koneksi, $table);
    echo "<tr><td>" . ucwords(str_replace('_', ' ', $table)) . "</td><td style='text-align: center;'>" . $count . "</td></tr>";
}

echo "</table>";

echo "<h2>🎉 Data Dummy Berhasil Dihapus!</h2>";
echo "<p>Semua data dummy telah dihapus dari database.</p>";
echo "<p>Database sekarang kosong dan siap untuk data baru.</p>";

echo "<h3>🔗 Link untuk Testing:</h3>";
echo "<ul>";
echo "<li><a href='lokasi/lokasi.php'>📍 Data Lokasi (Kosong)</a></li>";
echo "<li><a href='komoditas/komoditas.php'>🛒 Data Komoditas (Kosong)</a></li>";
echo "<li><a href='jadwal/jadwal.php'>📅 Data Jadwal (Kosong)</a></li>";
echo "<li><a href='laporan/laporan.php'>📊 Data Laporan (Kosong)</a></li>";
echo "<li><a href='scheduled_reports/scheduled_reports.php'>⏰ Scheduled Reports (Kosong)</a></li>";
echo "</ul>";

echo "<h3>🔄 Generate Data Dummy Baru:</h3>";
echo "<p><a href='generate_dummy_data.php' style='background-color: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🚀 Generate Data Dummy Baru</a></p>";

mysqli_close($koneksi);
?>
