<?php
// Contoh data bazar (nanti bisa ganti dari database)
$data_bazar = [
    [1, 'Bazar Murah', 'Kecamatan A', '2025-08-12'],
    [2, 'Bazar Sembako', 'Kecamatan B', '2025-08-13']
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Bazar Keliling</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Data Bazar Keliling</h2>

<!-- Tombol Export -->
<a href="export_excel.php" class="btn btn-success mb-3">Export Excel</a>
<a href="export_pdf.php" class="btn btn-danger mb-3">Export PDF</a>

<!-- Table Data -->
<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Bazar</th>
            <th>Lokasi</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($data_bazar as $row): ?>
        <tr>
            <td><?= $row[0] ?></td>
            <td><?= $row[1] ?></td>
            <td><?= $row[2] ?></td>
            <td><?= $row[3] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>