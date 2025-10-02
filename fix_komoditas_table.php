<?php
/**
 * Auto Fix Script untuk Tabel Komoditas
 * Script untuk memperbaiki masalah foreign key pada tabel komoditas
 */

require_once 'config/koneksi.php';

echo "<h1>🔧 Auto Fix Tabel Komoditas</h1>";

// Function untuk menjalankan query dengan error handling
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

// Step 1: Cek apakah kolom nama_lokasi_id sudah ada
echo "<h2>Step 1: Cek Kolom nama_lokasi_id</h2>";
$result = mysqli_query($koneksi, "
    SELECT COLUMN_NAME 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_NAME = 'komoditas' 
    AND COLUMN_NAME = 'nama_lokasi_id'
    AND TABLE_SCHEMA = DATABASE()
");

$column_exists = mysqli_num_rows($result) > 0;

if($column_exists) {
    echo "<p>✅ Kolom nama_lokasi_id sudah ada.</p>";
} else {
    echo "<p>⚠️ Kolom nama_lokasi_id belum ada. Menambahkan...</p>";
    runQuery($koneksi, "ALTER TABLE komoditas ADD COLUMN nama_lokasi_id INT DEFAULT NULL AFTER harga", "Menambahkan kolom nama_lokasi_id");
}

// Step 2: Hapus constraint UNIQUE jika ada
echo "<h2>Step 2: Hapus Constraint UNIQUE yang Salah</h2>";
$result = mysqli_query($koneksi, "SHOW INDEX FROM komoditas WHERE Column_name = 'nama_lokasi_id' AND Non_unique = 0");

if(mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $index_name = $row['Key_name'];
        if($index_name != 'PRIMARY') {
            echo "<p>⚠️ Ditemukan UNIQUE constraint: $index_name. Menghapus...</p>";
            runQuery($koneksi, "ALTER TABLE komoditas DROP INDEX $index_name", "Menghapus UNIQUE constraint $index_name");
        }
    }
} else {
    echo "<p>✅ Tidak ada UNIQUE constraint yang salah pada nama_lokasi_id.</p>";
}

// Step 3: Cek apakah foreign key sudah ada
echo "<h2>Step 3: Cek Foreign Key Constraint</h2>";
$result = mysqli_query($koneksi, "
    SELECT CONSTRAINT_NAME
    FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
    WHERE TABLE_NAME = 'komoditas' 
    AND COLUMN_NAME = 'nama_lokasi_id'
    AND REFERENCED_TABLE_NAME = 'lokasi'
    AND TABLE_SCHEMA = DATABASE()
");

$fk_exists = mysqli_num_rows($result) > 0;

if($fk_exists) {
    echo "<p>✅ Foreign key constraint sudah ada.</p>";
} else {
    echo "<p>⚠️ Foreign key constraint belum ada. Menambahkan...</p>";
    runQuery($koneksi, "ALTER TABLE komoditas ADD CONSTRAINT fk_komoditas_lokasi FOREIGN KEY (nama_lokasi_id) REFERENCES lokasi(id) ON DELETE SET NULL", "Menambahkan foreign key constraint");
}

// Step 4: Test insert
echo "<h2>Step 4: Test Insert</h2>";
$test_query = "INSERT INTO komoditas (nama_komoditas, harga, nama_lokasi_id) VALUES ('Test Auto Fix', 1000, 1)";

if(mysqli_query($koneksi, $test_query)) {
    echo "<p>✅ Test insert berhasil!</p>";
    // Hapus data test
    mysqli_query($koneksi, "DELETE FROM komoditas WHERE nama_komoditas = 'Test Auto Fix'");
    echo "<p>🗑️ Data test dihapus.</p>";
} else {
    echo "<p>❌ Test insert masih gagal: " . mysqli_error($koneksi) . "</p>";
}

// Step 5: Tampilkan struktur final
echo "<h2>Step 5: Struktur Tabel Final</h2>";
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

echo "<h2>🎉 Perbaikan Selesai!</h2>";
echo "<p>Silakan coba tambah komoditas baru di form.</p>";
echo "<p><a href='komoditas/komoditas_tambah.php'>🔗 Tambah Komoditas</a></p>";

mysqli_close($koneksi);
?>

<style>
table { border-collapse: collapse; margin: 10px 0; }
th { background-color: #f0f0f0; }
h2 { color: #333; border-bottom: 2px solid #ddd; padding-bottom: 5px; }
</style>
