<?php
/**
 * Debug Script untuk Tabel Komoditas
 * Script untuk mengecek dan memperbaiki masalah pada tabel komoditas
 */

require_once 'config/koneksi.php';

echo "<h1>🔍 Debug Tabel Komoditas</h1>";

// 1. Cek struktur tabel komoditas
echo "<h2>📋 Struktur Tabel Komoditas</h2>";
$result = mysqli_query($koneksi, "DESCRIBE komoditas");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "<td>" . $row['Default'] . "</td>";
    echo "<td>" . $row['Extra'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// 2. Cek constraints yang ada
echo "<h2>🔗 Constraints pada Tabel Komoditas</h2>";
$result = mysqli_query($koneksi, "
    SELECT 
        CONSTRAINT_NAME,
        CONSTRAINT_TYPE,
        COLUMN_NAME
    FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
    WHERE TABLE_NAME = 'komoditas' 
    AND TABLE_SCHEMA = DATABASE()
");

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Constraint Name</th><th>Type</th><th>Column</th></tr>";
while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row['CONSTRAINT_NAME'] . "</td>";
    echo "<td>" . $row['CONSTRAINT_TYPE'] . "</td>";
    echo "<td>" . $row['COLUMN_NAME'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// 3. Cek data komoditas dengan lokasi
echo "<h2>📊 Sample Data Komoditas dengan Lokasi</h2>";
$result = mysqli_query($koneksi, "
    SELECT 
        k.id,
        k.nama_komoditas,
        k.harga,
        k.nama_lokasi_id,
        l.nama_lokasi
    FROM komoditas k
    LEFT JOIN lokasi l ON k.nama_lokasi_id = l.id
    LIMIT 10
");

if($result) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Nama Komoditas</th><th>Harga</th><th>Lokasi ID</th><th>Nama Lokasi</th></tr>";
    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['nama_komoditas'] . "</td>";
        echo "<td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>";
        echo "<td>" . ($row['nama_lokasi_id'] ?? 'NULL') . "</td>";
        echo "<td>" . ($row['nama_lokasi'] ?? 'Tidak ada lokasi') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>❌ Error: " . mysqli_error($koneksi) . "</p>";
}

// 4. Test insert untuk debugging
echo "<h2>🧪 Test Insert (Dry Run)</h2>";
echo "<p>Mencoba query yang mungkin menyebabkan error...</p>";

$test_query = "INSERT INTO komoditas (nama_komoditas, harga, nama_lokasi_id) VALUES ('Test Debug', 1000, 1)";
echo "<p><strong>Query:</strong> $test_query</p>";

if(mysqli_query($koneksi, $test_query)) {
    echo "<p>✅ Test insert berhasil!</p>";
    // Hapus data test
    mysqli_query($koneksi, "DELETE FROM komoditas WHERE nama_komoditas = 'Test Debug'");
    echo "<p>🗑️ Data test dihapus.</p>";
} else {
    echo "<p>❌ Test insert gagal: " . mysqli_error($koneksi) . "</p>";
}

// 5. Saran perbaikan
echo "<h2>💡 Saran Perbaikan</h2>";
echo "<ol>";
echo "<li>Jika ada constraint UNIQUE pada nama_lokasi_id, hapus dengan: <code>ALTER TABLE komoditas DROP INDEX nama_lokasi_id;</code></li>";
echo "<li>Pastikan kolom nama_lokasi_id ada dengan: <code>ALTER TABLE komoditas ADD COLUMN nama_lokasi_id INT DEFAULT NULL;</code></li>";
echo "<li>Tambahkan foreign key dengan: <code>ALTER TABLE komoditas ADD CONSTRAINT fk_komoditas_lokasi FOREIGN KEY (nama_lokasi_id) REFERENCES lokasi(id) ON DELETE SET NULL;</code></li>";
echo "</ol>";

mysqli_close($koneksi);
?>

<style>
table { border-collapse: collapse; margin: 10px 0; }
th { background-color: #f0f0f0; }
code { background-color: #f5f5f5; padding: 2px 4px; border-radius: 3px; }
</style>
