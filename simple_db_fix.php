<?php
/**
 * Simple Database Fix
 * Script sederhana untuk memperbaiki database
 */

require_once 'koneksi.php';

echo "<h1>🔧 Simple Database Fix</h1>";
echo "<p>Memperbaiki database schema...</p>";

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

// 1. Tambah field satu per satu
runQuery($koneksi, "ALTER TABLE admin ADD COLUMN nama VARCHAR(255) DEFAULT NULL", "Menambah field nama");
runQuery($koneksi, "ALTER TABLE admin ADD COLUMN email VARCHAR(255) DEFAULT NULL", "Menambah field email");
runQuery($koneksi, "ALTER TABLE admin ADD COLUMN telepon VARCHAR(20) DEFAULT NULL", "Menambah field telepon");
runQuery($koneksi, "ALTER TABLE admin ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP", "Menambah field created_at");
runQuery($koneksi, "ALTER TABLE admin ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP", "Menambah field updated_at");

// 2. Buat tabel activity_logs
runQuery($koneksi, "CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    action VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)", "Membuat tabel activity_logs");

// 3. Update data admin
runQuery($koneksi, "UPDATE admin SET nama = 'Administrator', email = 'admin@bazarkeliling.com', telepon = '081234567890' WHERE username = 'admin'", "Update data admin");

// 4. Insert sample data
runQuery($koneksi, "INSERT INTO activity_logs (username, action, description, ip_address, user_agent) VALUES ('admin', 'LOGIN', 'User login ke sistem', '127.0.0.1', 'Mozilla/5.0')", "Insert sample activity");

echo "<h2>🎉 Database Fixed!</h2>";
echo "<p><a href='profil/profil.php'>Test Profil</a> | <a href='index.php'>Test Login</a></p>";

mysqli_close($koneksi);
?>
