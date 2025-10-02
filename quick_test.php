<?php
require 'koneksi.php';
echo "Koneksi: " . ($koneksi ? "OK" : "FAIL") . "\n";

if ($koneksi) {
    $result = mysqli_query($koneksi, "DESCRIBE admin");
    if ($result) {
        echo "Tabel admin ada\n";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
        }
    } else {
        echo "Tabel admin tidak ada\n";
    }
}
?>
