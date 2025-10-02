<?php
/**
 * Fix Database Schema
 * Script sederhana untuk memperbaiki database schema
 */

require_once 'koneksi.php';

echo "<h1>🔧 Fix Database Schema</h1>";
echo "<p>Memperbaiki database schema untuk profil user...</p>";

// Function untuk menjalankan query dengan error handling
function runQuery($koneksi, $query, $description) {
    echo "<p>🔄 $description...</p>";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<p>✅ $description berhasil!</p>";
        return true;
    } else {
        $error = mysqli_error($koneksi);
        if (strpos($error, 'Duplicate column name') !== false || 
            strpos($error, 'already exists') !== false) {
            echo "<p>⚠️ $description sudah ada (column exists)</p>";
            return true; // Consider duplicate as success
        } else {
            echo "<p>❌ Error: " . $error . "</p>";
            return false;
        }
    }
}

echo "<h2>📊 Update Database Schema...</h2>";

// 1. Update tabel admin untuk menambahkan field profil
$queries = [
    "ALTER TABLE admin ADD COLUMN nama VARCHAR(255) DEFAULT NULL" => "Menambah field nama",
    "ALTER TABLE admin ADD COLUMN email VARCHAR(255) DEFAULT NULL" => "Menambah field email", 
    "ALTER TABLE admin ADD COLUMN telepon VARCHAR(20) DEFAULT NULL" => "Menambah field telepon",
    "ALTER TABLE admin ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP" => "Menambah field created_at",
    "ALTER TABLE admin ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP" => "Menambah field updated_at"
];

foreach ($queries as $query => $description) {
    runQuery($koneksi, $query, $description);
}

// 2. Buat tabel activity_logs
$createActivityLogs = "CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    action VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_action (action),
    INDEX idx_created_at (created_at)
)";

runQuery($koneksi, $createActivityLogs, "Membuat tabel activity_logs");

// 3. Update data admin dengan informasi profil
$updateAdmin = "UPDATE admin SET 
    nama = 'Administrator',
    email = 'admin@bazarkeliling.com',
    telepon = '081234567890'
WHERE username = 'admin'";

runQuery($koneksi, $updateAdmin, "Update data admin dengan informasi profil");

// 4. Insert sample activity logs
$sampleActivities = [
    "INSERT INTO activity_logs (username, action, description, ip_address, user_agent) VALUES ('admin', 'LOGIN', 'User login ke sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36')",
    "INSERT INTO activity_logs (username, action, description, ip_address, user_agent) VALUES ('admin', 'VIEW_PROFILE', 'Melihat halaman profil', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36')",
    "INSERT INTO activity_logs (username, action, description, ip_address, user_agent) VALUES ('admin', 'UPDATE_PROFILE', 'Mengupdate profil user', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36')",
    "INSERT INTO activity_logs (username, action, description, ip_address, user_agent) VALUES ('admin', 'CHANGE_PASSWORD', 'Mengubah password', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36')",
    "INSERT INTO activity_logs (username, action, description, ip_address, user_agent) VALUES ('admin', 'EXPORT_DATA', 'Export data user', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36')"
];

foreach ($sampleActivities as $query) {
    runQuery($koneksi, $query, "Insert sample activity log");
}

echo "<h2>📊 Verifikasi Update</h2>";

// Verifikasi update
$verificationQueries = [
    "SELECT 'Admin Table' as table_name, COUNT(*) as total_records FROM admin" => "Admin Table",
    "SELECT 'Activity Logs' as table_name, COUNT(*) as total_records FROM activity_logs" => "Activity Logs"
];

echo "<table border='1' cellpadding='10' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background-color: #f2f2f2;'><th>Tabel</th><th>Jumlah Data</th></tr>";

foreach ($verificationQueries as $query => $tableName) {
    $result = mysqli_query($koneksi, $query);
    if ($result) {
        $row = $result->fetch_assoc();
        echo "<tr><td>" . $tableName . "</td><td style='text-align: center;'>" . $row['total_records'] . "</td></tr>";
    }
}

echo "</table>";

echo "<h2>🎉 Database Schema Fixed!</h2>";
echo "<p>Database schema telah berhasil diperbaiki untuk mendukung sistem profil user.</p>";

echo "<h3>🔗 Link untuk Testing:</h3>";
echo "<ul>";
echo "<li><a href='profil/profil.php'>👤 Halaman Profil</a></li>";
echo "<li><a href='profil/activity_log.php'>📋 Activity Log</a></li>";
echo "<li><a href='index.php'>🔐 Login (dengan password hashing)</a></li>";
echo "</ul>";

echo "<h3>🔑 Login Credentials:</h3>";
echo "<p><strong>Username:</strong> admin</p>";
echo "<p><strong>Password:</strong> admin123</p>";

mysqli_close($koneksi);
?>
