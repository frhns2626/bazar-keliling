<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Data bazar (bisa dari database)
$data = [
    [1, 'Bazar Murah', 'Kecamatan A', '2025-08-12'],
    [2, 'Bazar Sembako', 'Kecamatan B', '2025-08-13']
];

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Judul kolom
$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'Nama Bazar');
$sheet->setCellValue('C1', 'Lokasi');
$sheet->setCellValue('D1', 'Tanggal');

// Isi data
$row = 2;
foreach ($data as $item) {
    $sheet->setCellValue("A$row", $item[0]);
    $sheet->setCellValue("B$row", $item[1]);
    $sheet->setCellValue("C$row", $item[2]);
    $sheet->setCellValue("D$row", $item[3]);
    $row++;
}

// Download file
$writer = new Xlsx($spreadsheet);
$filename = "Data_Bazar.xlsx";
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
$writer->save("php://output");
exit;