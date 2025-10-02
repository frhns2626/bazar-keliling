<?php
/**
 * Test Database Fix
 * Script untuk test dan fix database
 */

require_once 'koneksi.php';

echo "<h1>🔧 Test Database Fix</h1>";
echo "<p>Testing dan memperbaiki database...</p>";

// Function untuk menjalankan query
function runQuery($koneksi, $query, $description) {
    echo "<p>🔄 $description...</p>";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<p>✅ $description berhasil!</p>";
        return true;
    } else {
        $error = mysqli_error($koneksi);
        if (strpos($error, 'Duplicate column name') !== false || 
            strpos($error, 'already exists') !== false) {
            echo "<p>⚠️ $description sudah ada</p>";
            return true;
        } else {
            echo "<p>❌ Error: " . $error . "</p>";
            return false;
        }
    }
}

// Test koneksi
echo "<h2>🔌 Test Koneksi Database</h2>";
if ($koneksi) {
    echo "<p>✅ Koneksi database berhasil!</p>";
} else {
    echo "<p>❌ Koneksi database gagal!</p>";
    exit;
}

// Test tabel admin
echo "<h2>👤 Test Tabel Admin</h2>";
$result = mysqli_query($koneksi, "DESCRIBE admin");
if ($result) {
    echo "<p>✅ Tabel admin ada</p>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>❌ Tabel admin tidak ada!</p>";
}

// Tambah field jika belum ada
echo "<h2>➕ Menambah Field</h2>";
runQuery($koneksi, "ALTER TABLE admin ADD COLUMN nama VARCHAR(255) DEFAULT NULL", "Menambah field nama");
runQuery($koneksi, "ALTER TABLE admin ADD COLUMN email VARCHAR(255) DEFAULT NULL", "Menambah field email");
runQuery($koneksi, "ALTER TABLE admin ADD COLUMN telepon VARCHAR(20) DEFAULT NULL", "Menambah field telepon");
runQuery($koneksi, "ALTER TABLE admin ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP", "Menambah field created_at");
runQuery($koneksi, "ALTER TABLE admin ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP", "Menambah field updated_at");

// Buat tabel activity_logs
echo "<h2>📋 Membuat Tabel Activity Logs</h2>";
runQuery($koneksi, "CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    action VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)", "Membuat tabel activity_logs");

// Update data admin
echo "<h2>🔄 Update Data Admin</h2>";
runQuery($koneksi, "UPDATE admin SET nama = 'Administrator', email = 'admin@bazarkeliling.com', telepon = '081234567890' WHERE username = 'admin'", "Update data admin");

// Insert sample data
echo "<h2>📝 Insert Sample Data</h2>";
runQuery($koneksi, "INSERT INTO activity_logs (username, action, description, ip_address, user_agent) VALUES ('admin', 'LOGIN', 'User login ke sistem', '127.0.0.1', 'Mozilla/5.0')", "Insert sample activity");

// Verifikasi final
echo "<h2>✅ Verifikasi Final</h2>";
$result = mysqli_query($koneksi, "SELECT * FROM admin WHERE username = 'admin'");
if ($result && $result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    echo "<p>✅ Data admin:</p>";
    echo "<ul>";
    echo "<li>Username: " . $admin['username'] . "</li>";
    echo "<li>Nama: " . ($admin['nama'] ?? 'NULL') . "</li>";
    echo "<li>Email: " . ($admin['email'] ?? 'NULL') . "</li>";
    echo "<li>Telepon: " . ($admin['telepon'] ?? 'NULL') . "</li>";
    echo "</ul>";
} else {
    echo "<p>❌ Data admin tidak ditemukan!</p>";
}

echo "<h2>🎉 Database Fix Selesai!</h2>";
echo "<p><a href='profil/profil.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Test Profil</a></p>";
echo "<p><a href='index.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Test Login</a></p>";

mysqli_close($koneksi);
?>
