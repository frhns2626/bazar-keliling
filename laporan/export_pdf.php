<?php
require 'vendor/autoload.php';
$mpdf = new \Mpdf\Mpdf();

// Data bazar (bisa dari database)
$data = [
    [1, 'Bazar Murah', 'Kecamatan A', '2025-08-12'],
    [2, 'Bazar Sembako', 'Kecamatan B', '2025-08-13']
];

// Buat HTML table
$html = '<h2>Data Bazar Keliling</h2>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
<tr>
    <th>No</th>
    <th>Nama Bazar</th>
    <th>Lokasi</th>
    <th>Tanggal</th>
</tr>';

foreach ($data as $row) {
    $html .= "<tr>
        <td>{$row[0]}</td>
        <td>{$row[1]}</td>
        <td>{$row[2]}</td>
        <td>{$row[3]}</td>
    </tr>";
}

$html .= '</table>';

// Export PDF
$mpdf->WriteHTML($html);
$mpdf->Output('Data_Bazar.pdf', 'D');