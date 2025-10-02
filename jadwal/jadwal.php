<?php
session_start();
if (!isset($_SESSION['login'])) header("location:../index.php");

// Include all helpers
require_once '../includes/security.php';
require_once '../includes/database.php';
require_once '../includes/pagination.php';
require_once '../includes/search.php';
require_once '../includes/error_handler.php';

include '../config/koneksi.php';

// Initialize helpers
$dbHelper = new DatabaseHelper($koneksi);
$pagination = new PaginationHelper($dbHelper, 10);
$search = new SearchHelper($dbHelper);

try {
    // Build search and filter first for count query
    $searchFields = ['l.nama_lokasi', 'j.tanggal_mulai', 'j.tanggal_selesai'];
    $whereData = $search->buildWhere($searchFields);
    
    // Add date filter
    $dateFilter = $_GET['date_filter'] ?? '';
    if (!empty($dateFilter)) {
        $dateCondition = '';
        $today = date('Y-m-d');
        
        switch ($dateFilter) {
            case 'today':
                $dateCondition = "AND (j.tanggal_mulai <= '$today' AND j.tanggal_selesai >= '$today')";
                break;
            case 'tomorrow':
                $tomorrow = date('Y-m-d', strtotime('+1 day'));
                $dateCondition = "AND (j.tanggal_mulai <= '$tomorrow' AND j.tanggal_selesai >= '$tomorrow')";
                break;
            case 'this_week':
                $startOfWeek = date('Y-m-d', strtotime('monday this week'));
                $endOfWeek = date('Y-m-d', strtotime('sunday this week'));
                $dateCondition = "AND (j.tanggal_mulai <= '$endOfWeek' AND j.tanggal_selesai >= '$startOfWeek')";
                break;
            case 'next_week':
                $startOfNextWeek = date('Y-m-d', strtotime('monday next week'));
                $endOfNextWeek = date('Y-m-d', strtotime('sunday next week'));
                $dateCondition = "AND (j.tanggal_mulai <= '$endOfNextWeek' AND j.tanggal_selesai >= '$startOfNextWeek')";
                break;
            case 'this_month':
                $startOfMonth = date('Y-m-01');
                $endOfMonth = date('Y-m-t');
                $dateCondition = "AND (j.tanggal_mulai <= '$endOfMonth' AND j.tanggal_selesai >= '$startOfMonth')";
                break;
            case 'next_month':
                $startOfNextMonth = date('Y-m-01', strtotime('first day of next month'));
                $endOfNextMonth = date('Y-m-t', strtotime('last day of next month'));
                $dateCondition = "AND (j.tanggal_mulai <= '$endOfNextMonth' AND j.tanggal_selesai >= '$startOfNextMonth')";
                break;
            case 'upcoming':
                $dateCondition = "AND j.tanggal_mulai >= '$today'";
                break;
        }
        
        // Add date condition to where clause
        if (!empty($dateCondition)) {
            if (empty($whereData['where'])) {
                $whereData['where'] = "WHERE " . substr($dateCondition, 4); // Remove "AND "
            } else {
                $whereData['where'] .= " " . $dateCondition;
            }
        }
    }
    
    // Get total count for pagination with filters applied
    $countQuery = "SELECT COUNT(*) as count FROM jadwal j JOIN lokasi l ON j.lokasi_id = l.id {$whereData['where']}";
    $totalRecords = $dbHelper->getCount($countQuery);
    $pagination->setTotalRecords($totalRecords);
    
    
    // Build ORDER BY
    $allowedSortFields = ['j.tanggal_mulai', 'j.tanggal_selesai', 'j.jam_mulai', 'j.jam_selesai', 'l.nama_lokasi'];
    $orderBy = $search->buildOrderBy($allowedSortFields);
    if (empty($orderBy)) {
        $orderBy = "ORDER BY j.tanggal_mulai ASC";
    }
    
    // Build complete query
    $query = "SELECT j.id, l.nama_lokasi, j.tanggal_mulai, j.tanggal_selesai, j.jam_mulai, j.jam_selesai FROM jadwal j JOIN lokasi l ON j.lokasi_id = l.id {$whereData['where']} {$orderBy} LIMIT {$pagination->getLimit()} OFFSET {$pagination->getOffset()}";
    
    // Execute query
    $data = $dbHelper->select($query, $whereData['params'], $whereData['types']);
    
    // Log activity
    // Log activity removed
    
} catch (Exception $e) {
    handleDatabaseError($e->getMessage(), $query ?? '');
    $data = [];
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jadwal - Bazar Keliling</title>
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
                <i class="fas fa-calendar-alt me-2"></i>
                Jadwal Bazar
              </h2>
              <p class="text-muted mb-0">Kelola jadwal bazar keliling</p>
            </div>
            <a href="jadwal_tambah.php" class="btn btn-primary-enhanced btn-lg btn-enhanced hover-lift scale-in">
              <i class="fas fa-plus me-2"></i>Tambah Jadwal
            </a>
          </div>
        </div>
      </div>

      <!-- Search & Filter Section -->
      <div class="row mb-3">
        <div class="col-12">
          <div class="search-filter-compact">
            <form method="GET" class="d-flex gap-2 align-items-center flex-wrap">
              <div class="flex-grow-1">
                <input type="text" class="form-control form-control-modern" name="search" 
                       placeholder="Cari lokasi atau periode..." 
                       value="<?= htmlspecialchars($search->getSearchTerm()) ?>">
              </div>
              
              <!-- Date Filter -->
              <div class="d-flex gap-2 align-items-center">
                <select class="form-select form-control-modern" name="date_filter" style="width: auto;">
                  <option value="">Semua Tanggal</option>
                  <option value="today" <?= (isset($_GET['date_filter']) && $_GET['date_filter'] == 'today') ? 'selected' : '' ?>>Hari Ini</option>
                  <option value="tomorrow" <?= (isset($_GET['date_filter']) && $_GET['date_filter'] == 'tomorrow') ? 'selected' : '' ?>>Besok</option>
                  <option value="this_week" <?= (isset($_GET['date_filter']) && $_GET['date_filter'] == 'this_week') ? 'selected' : '' ?>>Minggu Ini</option>
                  <option value="next_week" <?= (isset($_GET['date_filter']) && $_GET['date_filter'] == 'next_week') ? 'selected' : '' ?>>Minggu Depan</option>
                  <option value="this_month" <?= (isset($_GET['date_filter']) && $_GET['date_filter'] == 'this_month') ? 'selected' : '' ?>>Bulan Ini</option>
                  <option value="next_month" <?= (isset($_GET['date_filter']) && $_GET['date_filter'] == 'next_month') ? 'selected' : '' ?>>Bulan Depan</option>
                  <option value="upcoming" <?= (isset($_GET['date_filter']) && $_GET['date_filter'] == 'upcoming') ? 'selected' : '' ?>>Akan Datang</option>
                </select>
                
                <button type="submit" class="btn btn-primary-enhanced">
                  <i class="fas fa-search"></i>
                </button>
                
                <?php if($search->getSearchTerm() || isset($_GET['date_filter'])): ?>
                <button type="button" class="btn btn-outline-secondary" id="clearSearchBtn" title="Clear All Filters">
                  <i class="fas fa-times"></i>
                </button>
                <?php endif; ?>
              </div>
            </form>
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
                        <i class="fas fa-list-ol me-2"></i>No
                      </th>
                      <th class="border-0">
                        <i class="fas fa-map-marker-alt me-2"></i>Lokasi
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
                      <th class="border-0 pe-4">
                        <i class="fas fa-cogs me-2"></i>Aksi
                      </th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    if(!empty($data)) {
                      $no = $pagination->getOffset() + 1;
                      foreach($data as $r): 
                    ?>
                    <tr>
                      <td style='text-align: left !important;'><?= $no++ ?></td>
                      <td>
                        <div class='fw-semibold text-dark' style='font-size: 1rem;'><?= htmlspecialchars($r['nama_lokasi']) ?></div>
                      </td>
                      <td>
                        <div class='text-info fw-semibold'>
                          <?= date('d M Y', strtotime($r['tanggal_mulai'])) ?>
                        </div>
                      </td>
                      <td>
                        <div class='text-info fw-semibold'>
                          <?= date('d M Y', strtotime($r['tanggal_selesai'])) ?>
                        </div>
                      </td>
                      <td>
                        <div class='text-success fw-semibold'>
                          <?= date('H:i', strtotime($r['jam_mulai'])) ?>
                        </div>
                      </td>
                      <td>
                        <div class='text-danger fw-semibold'>
                          <?= date('H:i', strtotime($r['jam_selesai'])) ?>
                        </div>
                      </td>
                      <td>
                        <div class='btn-action-group'>
                          <a class='btn-action-edit' href='jadwal_edit.php?id=<?= $r['id'] ?>' title='Edit'>
                            <i class='fas fa-edit'></i>Edit
                          </a>
                          <a class='btn-action-delete' href='jadwal_hapus.php?id=<?= $r['id'] ?>' onclick="return confirm('Yakin ingin menghapus jadwal ini?')" title='Hapus'>
                            <i class='fas fa-trash'></i>Hapus
                          </a>
                        </div>
                      </td>
                    </tr>
                    <?php 
                      endforeach; 
                    } else {
                    ?>
                    <tr>
                      <td colspan='7' class='text-center py-5'>
                        <div class='empty-state-enhanced'>
                          <i class='fas fa-calendar-alt'></i>
                          <h5 class='mt-3 mb-2'>Belum ada jadwal bazar</h5>
                          <p class='mb-4'>Mulai dengan menambahkan jadwal pertama Anda</p>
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
            <?= $pagination->render('jadwal.php') ?>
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
            const dateFilter = document.querySelector('select[name="date_filter"]');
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
            
            // Auto-submit when date filter changes
            if (dateFilter) {
                dateFilter.addEventListener('change', function() {
                    searchForm.submit();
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
                    if (dateFilter) {
                        dateFilter.value = '';
                    }
                    window.location.href = 'jadwal.php';
                });
            }
            
            // Add stagger animation to table rows
            const tableRows = document.querySelectorAll('.table-enhanced tbody tr');
            tableRows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.1}s`;
            });
            
            // Add click animation to action buttons
            const actionButtons = document.querySelectorAll('.btn-action-edit, .btn-action-delete');
            actionButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.width = ripple.style.height = size + 'px';
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    ripple.classList.add('ripple');
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });
        });
    </script>
  </body>
</html>