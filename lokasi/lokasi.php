<?php
session_start();
if (!isset($_SESSION['login'])) header("location:index.php");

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
    // Get total count for pagination
    $countQuery = "SELECT COUNT(*) as count FROM lokasi";
    $totalRecords = $dbHelper->getCount($countQuery);
    $pagination->setTotalRecords($totalRecords);
    
    // Build search and filter
    $searchFields = ['nama_lokasi', 'alamat'];
    $whereData = $search->buildWhere($searchFields);
    
    // Build ORDER BY
    $allowedSortFields = ['nama_lokasi', 'alamat'];
    $orderBy = $search->buildOrderBy($allowedSortFields);
    if (empty($orderBy)) {
        $orderBy = "ORDER BY nama_lokasi ASC";
    }
    
    // Build complete query
    $query = "SELECT * FROM lokasi {$whereData['where']} {$orderBy} LIMIT {$pagination->getLimit()} OFFSET {$pagination->getOffset()}";
    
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
    <title>Lokasi - Bazar Keliling</title>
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
                <i class="fas fa-map-marker-alt me-2"></i>
                Data Lokasi
              </h2>
              <p class="text-muted mb-0">Kelola data lokasi bazar keliling</p>
            </div>
            <a href="lokasi_tambah.php" class="btn btn-primary-enhanced btn-lg btn-enhanced hover-lift scale-in">
              <i class="fas fa-plus me-2"></i>Tambah Lokasi
            </a>
          </div>
        </div>
      </div>


      <!-- Search & Filter Section -->
      <div class="row mb-3">
        <div class="col-12">
          <div class="search-filter-compact">
            <form method="GET" class="d-flex gap-2 align-items-center">
              <div class="flex-grow-1">
                <input type="text" class="form-control form-control-modern" name="search" 
                       placeholder="Cari lokasi atau alamat..." 
                       value="<?= htmlspecialchars($search->getSearchTerm()) ?>">
              </div>
              <button type="submit" class="btn btn-primary-enhanced">
                <i class="fas fa-search"></i>
              </button>
              <?php if($search->getSearchTerm()): ?>
              <button type="button" class="btn btn-outline-secondary" id="clearSearchBtn" title="Clear Search">
                <i class="fas fa-times"></i>
              </button>
              <?php endif; ?>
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
                        <i class="fas fa-map-marker-alt me-2"></i>Nama Lokasi
                      </th>
                      <th class="border-0">
                        <i class="fas fa-location-dot me-2"></i>Alamat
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
                        <div class='text-muted'>
                          <?= htmlspecialchars($r['alamat']) ?>
                        </div>
                      </td>
                      <td>
                        <div class='btn-action-group'>
                          <a class='btn-action-edit' href='lokasi_edit.php?id=<?= $r['id'] ?>' title='Edit'>
                            <i class='fas fa-edit'></i>Edit
                          </a>
                          <a class='btn-action-delete' href='lokasi_hapus.php?id=<?= $r['id'] ?>' onclick="return confirm('Yakin ingin menghapus lokasi ini?')" title='Hapus'>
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
                      <td colspan='4' class='text-center py-5'>
                        <div class='empty-state-enhanced'>
                          <i class='fas fa-map-marker-alt'></i>
                          <h5 class='mt-3 mb-2'>Belum ada data lokasi</h5>
                          <p class='mb-4'>Mulai dengan menambahkan lokasi pertama Anda</p>
                          <a href='lokasi_tambah.php' class='btn btn-primary-enhanced btn-lg hover-lift'>
                            <i class='fas fa-plus me-2'></i>Tambah Lokasi Pertama
                          </a>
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
            <?= $pagination->render('lokasi.php') ?>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add loading animation
        document.addEventListener('DOMContentLoaded', function() {
            // Real-time search functionality
            const searchInput = document.querySelector('input[name="search"]');
            const searchForm = document.querySelector('.search-filter-compact form');
            let searchTimeout;
            
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => {
                        // Auto-submit search after 500ms delay
                        searchForm.submit();
                    }, 500);
                });
                
                // Show loading state during search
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
                    
                    // Clear search input
                    if (searchInput) {
                        searchInput.value = '';
                    }
                    
                    // Redirect to clean URL
                    window.location.href = 'lokasi.php';
                });
            }
            
            // Force left alignment for first column
            const firstColumns = document.querySelectorAll('.table-enhanced tbody td:first-child');
            firstColumns.forEach(cell => {
                cell.style.textAlign = 'left';
                cell.style.paddingLeft = '20px';
            });
            
            // Add stagger animation to table rows
            const tableRows = document.querySelectorAll('.table-enhanced tbody tr');
            tableRows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.1}s`;
            });
            
            
            // Add click animation to action buttons
                const actionButtons = document.querySelectorAll('.btn-action-edit, .btn-action-delete');
            actionButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    // Add ripple effect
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