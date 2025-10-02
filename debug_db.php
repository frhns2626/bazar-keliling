<?php
echo "Starting database debug...\n";

try {
    require 'koneksi.php';
    echo "Koneksi loaded\n";
    
    if ($koneksi) {
        echo "Koneksi: OK\n";
        
        // Test query
        $result = mysqli_query($koneksi, "SHOW TABLES");
        if ($result) {
            echo "Tables found:\n";
            while ($row = mysqli_fetch_array($result)) {
                echo "- " . $row[0] . "\n";
            }
        } else {
            echo "Error: " . mysqli_error($koneksi) . "\n";
        }
        
        // Test admin table
        $result = mysqli_query($koneksi, "DESCRIBE admin");
        if ($result) {
            echo "\nAdmin table structure:\n";
            while ($row = mysqli_fetch_assoc($result)) {
                echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
            }
        } else {
            echo "Error describing admin table: " . mysqli_error($koneksi) . "\n";
        }
        
    } else {
        echo "Koneksi: FAIL\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "Debug complete.\n";
?>
