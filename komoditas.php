<?php
// Panggil koneksi
include __DIR__ . 'config/koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Komoditas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

    <a href="../index.php" class="btn btn-secondary mb-3">← Kembali</a>
    <h2>Data Komoditas</h2>
    <a href="komoditas_tambah.php" class="btn btn-primary mb-3">+ Tambah Komoditas</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Komoditas</th>
                <th>Satuan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $query = mysqli_query($koneksi, "SELECT * FROM komoditas ORDER BY id DESC");
            if (mysqli_num_rows($query) > 0) {
                while ($row = mysqli_fetch_assoc($query)) {
                    echo "<tr>
                        <td>$no</td>
                        <td>" . (isset($row['nama']) ? $row['nama'] : '') . "</td>
                        <td>" . (isset($row['satuan']) ? $row['satuan'] : '') . "</td>
                        <td>
                            <a href='komoditas_edit.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                            <a href='komoditas_hapus.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin hapus data?\")'>Hapus</a>
                        </td>
                    </tr>";
                    $no++;
                }
            } else {
                echo "<tr><td colspan='4' class='text-center'>Data tidak tersedia</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>
