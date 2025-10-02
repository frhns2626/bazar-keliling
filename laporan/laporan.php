<?php
session_start();
if (!isset($_SESSION['login'])) header("location:../index.php");

// Include all helpers
require_once '../includes/security.php';
require_once '../includes/database.php';
require_once '../includes/pagination.php';
require_once '../includes/search.php';
require_once '../includes/error_handler.php';

require_once '../config/koneksi.php';
require_once '../vendor/autoload.php';

use Mpdf\Mpdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Initialize helpers
$dbHelper = new DatabaseHelper($koneksi);
$pagination = new PaginationHelper($dbHelper, 10);
$search = new SearchHelper($dbHelper);

try {
    // Handle date filter
    $dateFilter = '';
    $dateParams = [];
    $dateTypes = '';
    
    if (!empty($_GET['tanggal_dari']) && !empty($_GET['tanggal_sampai'])) {
        $tanggal_dari = $_GET['tanggal_dari'];
        $tanggal_sampai = $_GET['tanggal_sampai'];
        $dateFilter = " AND j.tanggal_mulai >= ? AND j.tanggal_selesai <= ?";
        $dateParams = [$tanggal_dari, $tanggal_sampai];
        $dateTypes = 'ss';
    } elseif (!empty($_GET['filter_tanggal'])) {
        $filter = $_GET['filter_tanggal'];
        switch($filter) {
            case 'hari_ini':
                $dateFilter = " AND DATE(j.tanggal_mulai) = CURDATE()";
                break;
            case 'minggu_ini':
                $dateFilter = " AND YEARWEEK(j.tanggal_mulai, 1) = YEARWEEK(CURDATE(), 1)";
                break;
            case 'bulan_ini':
                $dateFilter = " AND MONTH(j.tanggal_mulai) = MONTH(CURDATE()) AND YEAR(j.tanggal_mulai) = YEAR(CURDATE())";
                break;
            case 'terbaru':
                // Default akan diurutkan berdasarkan tanggal terbaru
                break;
        }
    }
    
    // Get total count for pagination with date filter
    $countQuery = "SELECT COUNT(*) as count FROM jadwal j JOIN lokasi l ON j.lokasi_id = l.id WHERE 1=1" . $dateFilter;
    if (!empty($dateParams)) {
        $stmt = $koneksi->prepare($countQuery);
        if (!empty($dateTypes)) {
            $stmt->bind_param($dateTypes, ...$dateParams);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $totalRecords = $result->fetch_assoc()['count'];
    } else {
        $totalRecords = $dbHelper->getCount($countQuery);
    }
    $pagination->setTotalRecords($totalRecords);
    
    // Build search and filter
    $searchFields = ['l.nama_lokasi', 'l.alamat', 'j.tanggal_mulai', 'j.tanggal_selesai'];
    $whereData = $search->buildWhere($searchFields);
    
    // Build ORDER BY
    $allowedSortFields = ['j.tanggal_mulai', 'j.tanggal_selesai', 'j.jam_mulai', 'j.jam_selesai', 'l.nama_lokasi'];
    $orderBy = $search->buildOrderBy($allowedSortFields);
    if (empty($orderBy)) {
        // Default order by tanggal terbaru jika filter terbaru dipilih
        if (!empty($_GET['filter_tanggal']) && $_GET['filter_tanggal'] == 'terbaru') {
            $orderBy = "ORDER BY j.tanggal_mulai DESC";
        } else {
            $orderBy = "ORDER BY j.tanggal_mulai ASC";
        }
    }
    
    // Combine where conditions
    $combinedWhere = $whereData['where'];
    if (!empty($dateFilter)) {
        if (empty($combinedWhere)) {
            $combinedWhere = "WHERE 1=1" . $dateFilter;
        } else {
            $combinedWhere .= $dateFilter;
        }
    }
    
    // Build complete query with komoditas and date filter
    $query = "SELECT j.id, l.nama_lokasi, l.alamat, j.tanggal_mulai, j.tanggal_selesai, j.jam_mulai, j.jam_selesai,
                     k.nama_komoditas, k.harga
          FROM jadwal j 
          JOIN lokasi l ON j.lokasi_id = l.id 
          LEFT JOIN komoditas k ON l.id = k.nama_lokasi_id
          {$combinedWhere} 
          {$orderBy} 
          LIMIT {$pagination->getLimit()} 
          OFFSET {$pagination->getOffset()}";
    
    // Execute query with combined parameters
    $allParams = array_merge($whereData['params'], $dateParams);
    $allTypes = $whereData['types'] . $dateTypes;
    $data = $dbHelper->select($query, $allParams, $allTypes);
    
    // Log activity
    // Log activity removed
    
} catch (Exception $e) {
    handleDatabaseError($e->getMessage(), $query ?? '');
    $data = [];
}

// Export PDF
if (isset($_GET['export']) && $_GET['export'] == 'pdf') {
    // Get ALL filtered data for export (without pagination)
    $exportQuery = "SELECT j.id, l.nama_lokasi, l.alamat, j.tanggal_mulai, j.tanggal_selesai, j.jam_mulai, j.jam_selesai,
                           k.nama_komoditas, k.harga
                    FROM jadwal j 
                    JOIN lokasi l ON j.lokasi_id = l.id 
                    LEFT JOIN komoditas k ON l.id = k.nama_lokasi_id
                    {$combinedWhere} 
                    {$orderBy}";
    
    $exportData = $dbHelper->select($exportQuery, $allParams, $allTypes);
    
    $mpdf = new Mpdf();
    
    // Add filter info to title
    $filterInfo = '';
    if (!empty($_GET['filter_tanggal'])) {
        switch($_GET['filter_tanggal']) {
            case 'terbaru': $filterInfo = ' (Terbaru)'; break;
            case 'hari_ini': $filterInfo = ' (Hari Ini)'; break;
            case 'minggu_ini': $filterInfo = ' (Minggu Ini)'; break;
            case 'bulan_ini': $filterInfo = ' (Bulan Ini)'; break;
        }
    } elseif (!empty($_GET['tanggal_dari']) && !empty($_GET['tanggal_sampai'])) {
        $filterInfo = ' (' . date('d M Y', strtotime($_GET['tanggal_dari'])) . ' - ' . date('d M Y', strtotime($_GET['tanggal_sampai'])) . ')';
    }
    
    $html = '<h2 style="text-align:center; color: #333;">Laporan Bazar Keliling' . $filterInfo . '</h2>';
    $html .= '<p style="text-align:center; margin-bottom: 20px;">Generated on: '.date('d F Y H:i').'</p>';
    
    // Jadwal Section
    $html .= '<h3 style="color: #666; border-bottom: 2px solid #ddd; padding-bottom: 5px;">Jadwal Bazar Keliling</h3>';
    $html .= '<table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse: collapse;">';
    $html .= '<thead style="background-color: #f8f9fa;"><tr>
                <th style="text-align: center;">No</th>
                <th>Lokasi</th>
                <th>Alamat</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
                <th>Komoditas</th>
                <th>Harga (Rp)</th>
              </tr></thead><tbody>';
    $no = 1;
    foreach ($exportData as $d) {
        $komoditas = !empty($d['nama_komoditas']) ? $d['nama_komoditas'] : 'Tidak ada komoditas';
        $harga = !empty($d['harga']) ? number_format($d['harga'], 0, ',', '.') : '-';
        $html .= '<tr>
                    <td style="text-align: center;">'.$no++.'</td>
                    <td><strong>'.$d['nama_lokasi'].'</strong></td>
                    <td>'.$d['alamat'].'</td>
                    <td>'.date('d M Y', strtotime($d['tanggal_mulai'])).'</td>
                    <td>'.date('d M Y', strtotime($d['tanggal_selesai'])).'</td>
                    <td style="text-align: center;">'.date('H:i', strtotime($d['jam_mulai'])).'</td>
                    <td style="text-align: center;">'.date('H:i', strtotime($d['jam_selesai'])).'</td>
                    <td>'.$komoditas.'</td>
                    <td style="text-align: right;">'.$harga.'</td>
                  </tr>';
    }
    $html .= '</tbody></table>';
    
    // Summary
    $html .= '<br><div style="background-color: #f8f9fa; padding: 15px; border-radius: 5px;">';
    $html .= '<h4 style="margin: 0; color: #333;">Ringkasan</h4>';
    $html .= '<p style="margin: 5px 0;"><strong>Total Jadwal:</strong> '.count($exportData).' jadwal</p>';
    if (!empty($filterInfo)) {
        $html .= '<p style="margin: 5px 0;"><strong>Filter:</strong> '.trim($filterInfo, ' ()').'</p>';
    }
    $html .= '</div>';
    
    $mpdf->WriteHTML($html);
    
    // Generate filename based on filter
    $filename = 'laporan_bazar';
    if (!empty($_GET['filter_tanggal'])) {
        $filename .= '_' . $_GET['filter_tanggal'];
    } elseif (!empty($_GET['tanggal_dari']) && !empty($_GET['tanggal_sampai'])) {
        $filename .= '_' . $_GET['tanggal_dari'] . '_to_' . $_GET['tanggal_sampai'];
    }
    $filename .= '_' . date('Y-m-d') . '.pdf';
    
    $mpdf->Output($filename, 'D');
    exit;
}

// Export Excel
if (isset($_GET['export']) && $_GET['export'] == 'excel') {
    // Get ALL filtered data for export (without pagination)
    $exportQuery = "SELECT j.id, l.nama_lokasi, l.alamat, j.tanggal_mulai, j.tanggal_selesai, j.jam_mulai, j.jam_selesai,
                           k.nama_komoditas, k.harga
                    FROM jadwal j 
                    JOIN lokasi l ON j.lokasi_id = l.id 
                    LEFT JOIN komoditas k ON l.id = k.nama_lokasi_id
                    {$combinedWhere} 
                    {$orderBy}";
    
    $exportData = $dbHelper->select($exportQuery, $allParams, $allTypes);
    
    $spreadsheet = new Spreadsheet();
    
    // Sheet 1: Jadwal Bazar
    $sheet1 = $spreadsheet->getActiveSheet();
    $sheet1->setTitle('Jadwal Bazar');
    
    // Add filter info to title
    $filterInfo = '';
    if (!empty($_GET['filter_tanggal'])) {
        switch($_GET['filter_tanggal']) {
            case 'terbaru': $filterInfo = ' (Terbaru)'; break;
            case 'hari_ini': $filterInfo = ' (Hari Ini)'; break;
            case 'minggu_ini': $filterInfo = ' (Minggu Ini)'; break;
            case 'bulan_ini': $filterInfo = ' (Bulan Ini)'; break;
        }
    } elseif (!empty($_GET['tanggal_dari']) && !empty($_GET['tanggal_sampai'])) {
        $filterInfo = ' (' . date('d M Y', strtotime($_GET['tanggal_dari'])) . ' - ' . date('d M Y', strtotime($_GET['tanggal_sampai'])) . ')';
    }
    
    // Header for Jadwal
    $sheet1->setCellValue('A1', 'LAPORAN BAZAR KELILING' . $filterInfo);
    $sheet1->mergeCells('A1:I1');
    $sheet1->getStyle('A1')->getFont()->setBold(true)->setSize(14);
    $sheet1->getStyle('A1')->getAlignment()->setHorizontal('center');
    
    $sheet1->setCellValue('A2', 'Generated on: ' . date('d F Y H:i'));
    $sheet1->mergeCells('A2:I2');
    $sheet1->getStyle('A2')->getAlignment()->setHorizontal('center');
    
    // Table headers
    $sheet1->setCellValue('A4', 'No');
    $sheet1->setCellValue('B4', 'Lokasi');
    $sheet1->setCellValue('C4', 'Alamat');
    $sheet1->setCellValue('D4', 'Tanggal Mulai');
    $sheet1->setCellValue('E4', 'Tanggal Selesai');
    $sheet1->setCellValue('F4', 'Jam Mulai');
    $sheet1->setCellValue('G4', 'Jam Selesai');
    $sheet1->setCellValue('H4', 'Komoditas');
    $sheet1->setCellValue('I4', 'Harga (Rp)');
    
    // Style headers
    $sheet1->getStyle('A4:I4')->getFont()->setBold(true);
    $sheet1->getStyle('A4:I4')->getFill()->setFillType('solid')->getStartColor()->setRGB('E9ECEF');
    
    // Data
    $rowNum = 5; $no = 1;
    foreach ($exportData as $d) {
        $komoditas = !empty($d['nama_komoditas']) ? $d['nama_komoditas'] : 'Tidak ada komoditas';
        $harga = !empty($d['harga']) ? $d['harga'] : 0;
        
        $sheet1->setCellValue('A'.$rowNum, $no++);
        $sheet1->setCellValue('B'.$rowNum, $d['nama_lokasi']);
        $sheet1->setCellValue('C'.$rowNum, $d['alamat']);
        $sheet1->setCellValue('D'.$rowNum, date('d M Y', strtotime($d['tanggal_mulai'])));
        $sheet1->setCellValue('E'.$rowNum, date('d M Y', strtotime($d['tanggal_selesai'])));
        $sheet1->setCellValue('F'.$rowNum, date('H:i', strtotime($d['jam_mulai'])));
        $sheet1->setCellValue('G'.$rowNum, date('H:i', strtotime($d['jam_selesai'])));
        $sheet1->setCellValue('H'.$rowNum, $komoditas);
        $sheet1->setCellValue('I'.$rowNum, $harga);
        $sheet1->getStyle('I'.$rowNum)->getNumberFormat()->setFormatCode('#,##0');
        $rowNum++;
    }
    
    // Auto-size columns
    foreach(range('A','I') as $col) {
        $sheet1->getColumnDimension($col)->setAutoSize(true);
    }
    
    $writer = new Xlsx($spreadsheet);
    
    // Generate filename based on filter
    $filename = 'laporan_bazar';
    if (!empty($_GET['filter_tanggal'])) {
        $filename .= '_' . $_GET['filter_tanggal'];
    } elseif (!empty($_GET['tanggal_dari']) && !empty($_GET['tanggal_sampai'])) {
        $filename .= '_' . $_GET['tanggal_dari'] . '_to_' . $_GET['tanggal_sampai'];
    }
    $filename .= '_' . date('Y-m-d') . '.xlsx';
    
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
    $writer->save('php://output');
    exit;
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan - Bazar Keliling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/custom.css" rel="stylesheet">
    <link href="../assets/css/global.css" rel="stylesheet">
    <link href="custom.css" rel="stylesheet">
  </head>
  <body class="page-container">
    <?php include '../includes/navbar.php'; ?>

    <!-- Main Content -->
    <div class="container-fluid py-4 page-transition">
      <!-- Header Section -->
      <div class="row mb-4">
        <div class="col-12">
          <div class="d-flex justify-content-between align-items-center slide-in-left">
            <div>
              <h2 class="mb-0 gradient-text">
                <i class="fas fa-chart-bar me-2"></i>
                Laporan Bazar Keliling
              </h2>
              <p class="text-muted mb-0">Laporan jadwal, lokasi, dan komoditas bazar keliling</p>
              <?php if (!empty($_GET['filter_tanggal']) || (!empty($_GET['tanggal_dari']) && !empty($_GET['tanggal_sampai']))): ?>
              <div class="mt-2">
                <span class="badge bg-info">
                  <i class="fas fa-filter me-1"></i>
                  Filter: 
                  <?php 
                  if (!empty($_GET['filter_tanggal'])) {
                      switch($_GET['filter_tanggal']) {
                          case 'terbaru': echo 'Terbaru'; break;
                          case 'hari_ini': echo 'Hari Ini'; break;
                          case 'minggu_ini': echo 'Minggu Ini'; break;
                          case 'bulan_ini': echo 'Bulan Ini'; break;
                      }
                  } elseif (!empty($_GET['tanggal_dari']) && !empty($_GET['tanggal_sampai'])) {
                      echo date('d M Y', strtotime($_GET['tanggal_dari'])) . ' - ' . date('d M Y', strtotime($_GET['tanggal_sampai']));
                  }
                  ?>
                </span>
              </div>
              <?php endif; ?>
            </div>
            <div class="d-flex gap-2">
              <?php
              // Build export URL with current filters
              $exportParams = [];
              if (!empty($_GET['search'])) $exportParams['search'] = $_GET['search'];
              if (!empty($_GET['filter_tanggal'])) $exportParams['filter_tanggal'] = $_GET['filter_tanggal'];
              if (!empty($_GET['tanggal_dari'])) $exportParams['tanggal_dari'] = $_GET['tanggal_dari'];
              if (!empty($_GET['tanggal_sampai'])) $exportParams['tanggal_sampai'] = $_GET['tanggal_sampai'];
              
              $pdfParams = array_merge($exportParams, ['export' => 'pdf']);
              $excelParams = array_merge($exportParams, ['export' => 'excel']);
              ?>
              <a href="?<?= http_build_query($pdfParams) ?>" class="btn btn-danger btn-enhanced hover-lift">
                <i class="fas fa-file-pdf me-2"></i>Export PDF
              </a>
              <a href="?<?= http_build_query($excelParams) ?>" class="btn btn-success btn-enhanced hover-lift">
                <i class="fas fa-file-excel me-2"></i>Export Excel
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Search & Filter Section -->
      <div class="row mb-3">
        <div class="col-12">
          <div class="card border-0 shadow-sm">
            <div class="card-body">
              <form method="GET" class="row g-3 align-items-end">
                <!-- Search Input -->
                <div class="col-md-4">
                  <label class="form-label fw-semibold">
                    <i class="fas fa-search me-1"></i>Pencarian
                  </label>
                  <input type="text" class="form-control" name="search" 
                         placeholder="Cari lokasi, alamat..." 
                         value="<?= htmlspecialchars($search->getSearchTerm()) ?>">
                </div>
                
                <!-- Quick Date Filter -->
                <div class="col-md-3">
                  <label class="form-label fw-semibold">
                    <i class="fas fa-calendar-alt me-1"></i>Filter Cepat
                  </label>
                  <select class="form-select" name="filter_tanggal" onchange="toggleCustomDate()">
                    <option value="">Semua Tanggal</option>
                    <option value="terbaru" <?= ($_GET['filter_tanggal'] ?? '') == 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
                    <option value="hari_ini" <?= ($_GET['filter_tanggal'] ?? '') == 'hari_ini' ? 'selected' : '' ?>>Hari Ini</option>
                    <option value="minggu_ini" <?= ($_GET['filter_tanggal'] ?? '') == 'minggu_ini' ? 'selected' : '' ?>>Minggu Ini</option>
                    <option value="bulan_ini" <?= ($_GET['filter_tanggal'] ?? '') == 'bulan_ini' ? 'selected' : '' ?>>Bulan Ini</option>
                    <option value="custom" <?= (!empty($_GET['tanggal_dari']) && !empty($_GET['tanggal_sampai'])) ? 'selected' : '' ?>>Rentang Tanggal</option>
                  </select>
                </div>
                
                <!-- Custom Date Range -->
                <div class="col-md-2" id="tanggal_dari_group" style="display: <?= (!empty($_GET['tanggal_dari']) && !empty($_GET['tanggal_sampai'])) ? 'block' : 'none' ?>;">
                  <label class="form-label fw-semibold">Dari Tanggal</label>
                  <input type="date" class="form-control" name="tanggal_dari" value="<?= $_GET['tanggal_dari'] ?? '' ?>">
                </div>
                
                <div class="col-md-2" id="tanggal_sampai_group" style="display: <?= (!empty($_GET['tanggal_dari']) && !empty($_GET['tanggal_sampai'])) ? 'block' : 'none' ?>;">
                  <label class="form-label fw-semibold">Sampai Tanggal</label>
                  <input type="date" class="form-control" name="tanggal_sampai" value="<?= $_GET['tanggal_sampai'] ?? '' ?>">
                </div>
                
                <!-- Action Buttons -->
                <div class="col-md-1">
                  <div class="d-flex gap-1">
                    <button type="submit" class="btn btn-primary" title="Filter">
                      <i class="fas fa-filter"></i>
                    </button>
                    <a href="laporan.php" class="btn btn-outline-secondary" title="Reset">
                      <i class="fas fa-refresh"></i>
                    </a>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Data Table Card -->
      <div class="row">
        <div class="col-12">
          <div class="card-enhanced slide-in-right hover-lift">
            <div class="card-body-modern p-0">
              <div class="table-responsive">
                <table class="table table-enhanced table-hover mb-0">
                  <thead class="table-light">
                    <tr>
                      <th class="border-0 ps-4">
                        <i class="fas fa-hashtag me-2"></i>No
                      </th>
                      <th class="border-0">
                        <i class="fas fa-map-marker-alt me-2"></i>Lokasi
                      </th>
                      <th class="border-0">
                        <i class="fas fa-location-dot me-2"></i>Alamat
                      </th>
                      <th class="border-0">
                        <i class="fas fa-calendar me-2"></i>Tanggal Mulai
                      </th>
                      <th class="border-0">
                        <i class="fas fa-calendar me-2"></i>Tanggal Selesai
                      </th>
                      <th class="border-0">
                        <i class="fas fa-clock me-2"></i>Jam Mulai
                      </th>
                      <th class="border-0">
                        <i class="fas fa-clock me-2"></i>Jam Selesai
                      </th>
                      <th class="border-0">
                        <i class="fas fa-shopping-basket me-2"></i>Komoditas
                      </th>
                      <th class="border-0 pe-4">
                        <i class="fas fa-money-bill-wave me-2"></i>Harga
                      </th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    if(!empty($data)) {
                      $no = $pagination->getOffset() + 1; 
                      foreach($data as $d): 
                    ?>
                    <tr>
                      <td class="ps-4 fw-bold text-primary" style='text-align: left !important;'><?= $no++ ?></td>
                      <td>
                        <div class="fw-semibold text-dark" style="font-size: 1rem;"><?= htmlspecialchars($d['nama_lokasi']) ?></div>
                      </td>
                      <td>
                        <div class="text-muted">
                          <?= htmlspecialchars($d['alamat']) ?>
                        </div>
                      </td>
                      <td>
                        <div class="text-info fw-semibold">
                          <?= date('d M Y', strtotime($d['tanggal_mulai'])) ?>
                        </div>
                      </td>
                      <td>
                        <div class="text-info fw-semibold">
                          <?= date('d M Y', strtotime($d['tanggal_selesai'])) ?>
                        </div>
                      </td>
                      <td>
                        <div class="text-success fw-semibold">
                          <?= date('H:i', strtotime($d['jam_mulai'])) ?>
                        </div>
                      </td>
                      <td>
                        <div class="text-danger fw-semibold">
                          <?= date('H:i', strtotime($d['jam_selesai'])) ?>
                        </div>
                      </td>
                      <td>
                        <?php if(!empty($d['nama_komoditas'])): ?>
                          <div class="fw-semibold text-dark">
                            <?= htmlspecialchars($d['nama_komoditas']) ?>
                          </div>
                        <?php else: ?>
                          <div class="text-muted fst-italic">
                            <i class="fas fa-minus me-1"></i>
                            Tidak ada komoditas
                          </div>
                        <?php endif; ?>
                      </td>
                      <td>
                        <?php if(!empty($d['harga'])): ?>
                          <div class="text-success fw-semibold">
                            Rp <?= number_format($d['harga'], 0, ',', '.') ?>
                          </div>
                        <?php else: ?>
                          <div class="text-muted">-</div>
                        <?php endif; ?>
                      </td>
                    </tr>
                    <?php 
                      endforeach; 
                    } else {
                    ?>
                    <tr>
                      <td colspan="9" class="text-center py-5">
                        <div class="empty-state-enhanced">
                          <i class="fas fa-chart-bar"></i>
                          <h5 class="mt-3 mb-2">Belum ada data laporan</h5>
                          <p class="mb-4">Silakan tambah jadwal dan lokasi terlebih dahulu</p>
                        </div>
                      </td>
                    </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>


      <!-- Pagination & Info -->
      <?php if(!empty($data)): ?>
      <div class="row mt-4">
        <div class="col-md-6">
          <div class="pagination-info">
            <p class="text-muted mb-0">
              <i class="fas fa-info-circle me-2"></i>
              <?= $pagination->getInfo() ?>
            </p>
          </div>
        </div>
        <div class="col-md-6">
          <div class="pagination-container">
            <?= $pagination->render('laporan.php') ?>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Real-time search functionality
            const searchInput = document.querySelector('input[name="search"]');
            const searchForm = document.querySelector('.search-filter-compact form');
            let searchTimeout;
            
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => {
                        searchForm.submit();
                    }, 500);
                });
                
                searchForm.addEventListener('submit', function() {
                    const submitBtn = this.querySelector('button[type="submit"]');
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    submitBtn.disabled = true;
                });
            }
            
            // Clear button functionality
            const clearBtn = document.getElementById('clearSearchBtn');
            if (clearBtn) {
                clearBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (searchInput) {
                        searchInput.value = '';
                    }
                    window.location.href = 'laporan.php';
                });
            }
            
            // Add stagger animation to table rows
            const tableRows = document.querySelectorAll('.table-enhanced tbody tr');
            tableRows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.1}s`;
            });
        });
        
        // Toggle custom date range visibility
        function toggleCustomDate() {
            const filterSelect = document.querySelector('select[name="filter_tanggal"]');
            const tanggalDariGroup = document.getElementById('tanggal_dari_group');
            const tanggalSampaiGroup = document.getElementById('tanggal_sampai_group');
            
            if (filterSelect.value === 'custom') {
                tanggalDariGroup.style.display = 'block';
                tanggalSampaiGroup.style.display = 'block';
            } else {
                tanggalDariGroup.style.display = 'none';
                tanggalSampaiGroup.style.display = 'none';
                // Clear custom date values when not using custom filter
                document.querySelector('input[name="tanggal_dari"]').value = '';
                document.querySelector('input[name="tanggal_sampai"]').value = '';
            }
        }
        
        // Auto-submit form when filter changes (except for custom dates)
        document.addEventListener('DOMContentLoaded', function() {
            const filterSelect = document.querySelector('select[name="filter_tanggal"]');
            if (filterSelect) {
                filterSelect.addEventListener('change', function() {
                    if (this.value !== 'custom') {
                        // Auto submit for quick filters
                        setTimeout(() => {
                            this.closest('form').submit();
                        }, 100);
                    }
                });
            }
        });
    </script>
  </body>
</html>
