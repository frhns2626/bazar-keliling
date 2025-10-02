<?php
echo "Testing database connection...\n";

$host = "localhost";
$user = "root";
$pass = "";
$db = "db-bazarkeliling";

echo "Host: $host\n";
echo "User: $user\n";
echo "Database: $db\n";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    echo "Connection failed: " . mysqli_connect_error() . "\n";
    
    // Try to connect without database first
    $koneksi = mysqli_connect($host, $user, $pass);
    if ($koneksi) {
        echo "Connected to MySQL server\n";
        
        // Create database if it doesn't exist
        $createDb = "CREATE DATABASE IF NOT EXISTS `$db`";
        if (mysqli_query($koneksi, $createDb)) {
            echo "Database '$db' created or already exists\n";
            
            // Select database
            if (mysqli_select_db($koneksi, $db)) {
                echo "Database '$db' selected\n";
                
                // Create admin table
                $createAdmin = "CREATE TABLE IF NOT EXISTS admin (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    username VARCHAR(50) NOT NULL UNIQUE,
                    password VARCHAR(255) NOT NULL,
                    nama VARCHAR(255) DEFAULT NULL,
                    email VARCHAR(255) DEFAULT NULL,
                    telepon VARCHAR(20) DEFAULT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                )";
                
                if (mysqli_query($koneksi, $createAdmin)) {
                    echo "Admin table created or already exists\n";
                    
                    // Insert admin user
                    $insertAdmin = "INSERT INTO admin (username, password, nama, email, telepon) 
                                   VALUES ('admin', 'admin123', 'Administrator', 'admin@bazarkeliling.com', '081234567890')
                                   ON DUPLICATE KEY UPDATE 
                                   nama = VALUES(nama),
                                   email = VALUES(email),
                                   telepon = VALUES(telepon)";
                    
                    if (mysqli_query($koneksi, $insertAdmin)) {
                        echo "Admin user created or updated\n";
                    } else {
                        echo "Error inserting admin: " . mysqli_error($koneksi) . "\n";
                    }
                } else {
                    echo "Error creating admin table: " . mysqli_error($koneksi) . "\n";
                }
                
                // Create activity_logs table
                $createActivityLogs = "CREATE TABLE IF NOT EXISTS activity_logs (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    username VARCHAR(100) NOT NULL,
                    action VARCHAR(50) NOT NULL,
                    description TEXT NOT NULL,
                    ip_address VARCHAR(45) NOT NULL,
                    user_agent TEXT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )";
                
                if (mysqli_query($koneksi, $createActivityLogs)) {
                    echo "Activity logs table created or already exists\n";
                } else {
                    echo "Error creating activity logs table: " . mysqli_error($koneksi) . "\n";
                }
                
            } else {
                echo "Error selecting database: " . mysqli_error($koneksi) . "\n";
            }
        } else {
            echo "Error creating database: " . mysqli_error($koneksi) . "\n";
        }
        
        mysqli_close($koneksi);
    } else {
        echo "Failed to connect to MySQL server: " . mysqli_connect_error() . "\n";
    }
} else {
    echo "Connected successfully to database '$db'\n";
    mysqli_close($koneksi);
}

echo "Database setup complete!\n";
?>
