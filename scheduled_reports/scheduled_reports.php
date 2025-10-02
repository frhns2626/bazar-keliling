<?php
require_once '../includes/scheduled_reports.php';
require_once '../includes/database.php';
require_once '../includes/security.php';
require_once '../includes/notifications.php';

// Initialize database connection
$db = new DatabaseHelper();
$scheduledReports = new ScheduledReports($db->getConnection());

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $data = [
                    'name' => sanitizeInput($_POST['name']),
                    'report_type' => sanitizeInput($_POST['report_type']),
                    'schedule_type' => sanitizeInput($_POST['schedule_type']),
                    'schedule_value' => sanitizeInput($_POST['schedule_value']),
                    'email_recipients' => sanitizeInput($_POST['email_recipients']),
                    'is_active' => isset($_POST['is_active']) ? 1 : 0
                ];
                
                if ($scheduledReports->createScheduledReport($data)) {
                    showSuccess('Scheduled report berhasil dibuat!');
                } else {
                    showError('Gagal membuat scheduled report!');
                }
                break;
                
            case 'update':
                $id = (int)$_POST['id'];
                $data = [
                    'name' => sanitizeInput($_POST['name']),
                    'report_type' => sanitizeInput($_POST['report_type']),
                    'schedule_type' => sanitizeInput($_POST['schedule_type']),
                    'schedule_value' => sanitizeInput($_POST['schedule_value']),
                    'email_recipients' => sanitizeInput($_POST['email_recipients']),
                    'is_active' => isset($_POST['is_active']) ? 1 : 0
                ];
                
                if ($scheduledReports->updateScheduledReport($id, $data)) {
                    showSuccess('Scheduled report berhasil diupdate!');
                } else {
                    showError('Gagal mengupdate scheduled report!');
                }
                break;
                
            case 'delete':
                $id = (int)$_POST['id'];
                if ($scheduledReports->deleteScheduledReport($id)) {
                    showSuccess('Scheduled report berhasil dihapus!');
                } else {
                    showError('Gagal menghapus scheduled report!');
                }
                break;
                
            case 'toggle':
                $id = (int)$_POST['id'];
                $report = $scheduledReports->getScheduledReport($id);
                if ($report) {
                    $data = [
                        'name' => $report['name'],
                        'report_type' => $report['report_type'],
                        'schedule_type' => $report['schedule_type'],
                        'schedule_value' => $report['schedule_value'],
                        'email_recipients' => $report['email_recipients'],
                        'is_active' => $report['is_active'] ? 0 : 1
                    ];
                    
                    if ($scheduledReports->updateScheduledReport($id, $data)) {
                        showSuccess('Status scheduled report berhasil diubah!');
                    } else {
                        showError('Gagal mengubah status scheduled report!');
                    }
                }
                break;
        }
    }
}

// Get all scheduled reports
$reports = $scheduledReports->getAllScheduledReports();

// Get helper data
$reportTypes = getReportTypes();
$scheduleTypes = getScheduleTypes();
$exportFormats = getExportFormats();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scheduled Reports - Bazar Keliling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/global.css" rel="stylesheet">
    <style>
        .report-card {
            transition: all 0.3s ease;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
        }
        
        .report-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .report-status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .status-active {
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .status-inactive {
            background-color: #fee2e2;
            color: #991b1b;
        }
        
        .schedule-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .report-type-badge {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn-action {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        
        .btn-action:hover {
            transform: scale(1.05);
        }
        
        .btn-edit {
            background-color: #3b82f6;
            color: white;
            border: none;
        }
        
        .btn-delete {
            background-color: #ef4444;
            color: white;
            border: none;
        }
        
        .btn-toggle {
            background-color: #10b981;
            color: white;
            border: none;
        }
        
        .btn-toggle.inactive {
            background-color: #6b7280;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #d1d5db;
        }
        
        .modal-content {
            border-radius: 12px;
            border: none;
        }
        
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px 12px 0 0;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="../index.php">
                                <i class="fas fa-home me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../lokasi/lokasi.php">
                                <i class="fas fa-map-marker-alt me-2"></i>Lokasi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../komoditas/komoditas.php">
                                <i class="fas fa-shopping-basket me-2"></i>Komoditas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../jadwal/jadwal.php">
                                <i class="fas fa-calendar-alt me-2"></i>Jadwal
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../laporan/laporan.php">
                                <i class="fas fa-chart-bar me-2"></i>Laporan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="#">
                                <i class="fas fa-clock me-2"></i>Scheduled Reports
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">
                        <i class="fas fa-clock me-2"></i>Scheduled Reports
                    </h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createReportModal">
                            <i class="fas fa-plus me-2"></i>Tambah Scheduled Report
                        </button>
                    </div>
                </div>
                
                <!-- Reports Grid -->
                <div class="row">
                    <?php if (empty($reports)): ?>
                        <div class="col-12">
                            <div class="empty-state">
                                <i class="fas fa-clock"></i>
                                <h4>Belum ada Scheduled Reports</h4>
                                <p class="mb-4">Mulai dengan membuat scheduled report pertama Anda</p>
                                <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#createReportModal">
                                    <i class="fas fa-plus me-2"></i>Buat Scheduled Report Pertama
                                </button>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($reports as $report): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="report-card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <h5 class="card-title mb-0"><?= htmlspecialchars($report['name']) ?></h5>
                                            <span class="report-status <?= $report['is_active'] ? 'status-active' : 'status-inactive' ?>">
                                                <?= $report['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                                            </span>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <span class="report-type-badge me-2">
                                                <?= $reportTypes[$report['report_type']] ?? $report['report_type'] ?>
                                            </span>
                                            <span class="schedule-badge">
                                                <?= $scheduleTypes[$report['schedule_type']] ?? $report['schedule_type'] ?>
                                                <?php if ($report['schedule_type'] === 'custom'): ?>
                                                    (<?= $report['schedule_value'] ?> hari)
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <small class="text-muted">
                                                <i class="fas fa-envelope me-1"></i>
                                                <?= htmlspecialchars($report['email_recipients']) ?>
                                            </small>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <small class="text-muted">
                                                <i class="fas fa-calendar me-1"></i>
                                                Dibuat: <?= date('d M Y H:i', strtotime($report['created_at'])) ?>
                                            </small>
                                            <?php if ($report['last_run']): ?>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="fas fa-play me-1"></i>
                                                    Terakhir dijalankan: <?= date('d M Y H:i', strtotime($report['last_run'])) ?>
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="action-buttons">
                                            <button class="btn btn-action btn-edit" onclick="editReport(<?= $report['id'] ?>)">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <button class="btn btn-action btn-toggle <?= !$report['is_active'] ? 'inactive' : '' ?>" 
                                                    onclick="toggleReport(<?= $report['id'] ?>)">
                                                <i class="fas fa-<?= $report['is_active'] ? 'pause' : 'play' ?>"></i>
                                                <?= $report['is_active'] ? 'Pause' : 'Resume' ?>
                                            </button>
                                            <button class="btn btn-action btn-delete" onclick="deleteReport(<?= $report['id'] ?>)">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
    
    <!-- Create Report Modal -->
    <div class="modal fade" id="createReportModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-plus me-2"></i>Tambah Scheduled Report
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama Report</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="report_type" class="form-label">Jenis Report</label>
                                    <select class="form-select" id="report_type" name="report_type" required>
                                        <option value="">Pilih jenis report</option>
                                        <?php foreach ($reportTypes as $key => $label): ?>
                                            <option value="<?= $key ?>"><?= $label ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="schedule_type" class="form-label">Jadwal</label>
                                    <select class="form-select" id="schedule_type" name="schedule_type" required>
                                        <option value="">Pilih jadwal</option>
                                        <?php foreach ($scheduleTypes as $key => $label): ?>
                                            <option value="<?= $key ?>"><?= $label ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="schedule_value" class="form-label">Interval (hari)</label>
                                    <input type="number" class="form-control" id="schedule_value" name="schedule_value" 
                                           min="1" max="365" placeholder="Hanya untuk custom">
                                    <small class="form-text text-muted">Hanya diisi jika memilih "Custom"</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email_recipients" class="form-label">Email Penerima</label>
                            <input type="email" class="form-control" id="email_recipients" name="email_recipients" 
                                   placeholder="admin@bazarkeliling.com" required>
                            <small class="form-text text-muted">Pisahkan multiple email dengan koma</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked>
                                <label class="form-check-label" for="is_active">
                                    Aktifkan scheduled report
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Edit Report Modal -->
    <div class="modal fade" id="editReportModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-edit me-2"></i>Edit Scheduled Report
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="editForm">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="id" id="edit_id">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_name" class="form-label">Nama Report</label>
                                    <input type="text" class="form-control" id="edit_name" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_report_type" class="form-label">Jenis Report</label>
                                    <select class="form-select" id="edit_report_type" name="report_type" required>
                                        <option value="">Pilih jenis report</option>
                                        <?php foreach ($reportTypes as $key => $label): ?>
                                            <option value="<?= $key ?>"><?= $label ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_schedule_type" class="form-label">Jadwal</label>
                                    <select class="form-select" id="edit_schedule_type" name="schedule_type" required>
                                        <option value="">Pilih jadwal</option>
                                        <?php foreach ($scheduleTypes as $key => $label): ?>
                                            <option value="<?= $key ?>"><?= $label ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_schedule_value" class="form-label">Interval (hari)</label>
                                    <input type="number" class="form-control" id="edit_schedule_value" name="schedule_value" 
                                           min="1" max="365" placeholder="Hanya untuk custom">
                                    <small class="form-text text-muted">Hanya diisi jika memilih "Custom"</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit_email_recipients" class="form-label">Email Penerima</label>
                            <input type="email" class="form-control" id="edit_email_recipients" name="email_recipients" 
                                   placeholder="admin@bazarkeliling.com" required>
                            <small class="form-text text-muted">Pisahkan multiple email dengan koma</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="edit_is_active" name="is_active">
                                <label class="form-check-label" for="edit_is_active">
                                    Aktifkan scheduled report
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus scheduled report ini?</p>
                    <p class="text-muted">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" id="delete_id">
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Toggle Confirmation Modal -->
    <div class="modal fade" id="toggleModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">
                        <i class="fas fa-toggle-on me-2"></i>Konfirmasi Toggle Status
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p id="toggle_message">Apakah Anda yakin ingin mengubah status scheduled report ini?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="toggle">
                        <input type="hidden" name="id" id="toggle_id">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-toggle-on me-2"></i>Ya, Ubah Status
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Edit report function
        function editReport(id) {
            // Fetch report data via AJAX or use data attributes
            // For now, we'll use a simple approach
            document.getElementById('edit_id').value = id;
            
            // You can add AJAX call here to fetch report data
            // and populate the form fields
            
            new bootstrap.Modal(document.getElementById('editReportModal')).show();
        }
        
        // Delete report function
        function deleteReport(id) {
            document.getElementById('delete_id').value = id;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
        
        // Toggle report function
        function toggleReport(id) {
            document.getElementById('toggle_id').value = id;
            new bootstrap.Modal(document.getElementById('toggleModal')).show();
        }
        
        // Show/hide schedule value input based on schedule type
        document.getElementById('schedule_type').addEventListener('change', function() {
            const scheduleValueDiv = document.getElementById('schedule_value').parentElement;
            if (this.value === 'custom') {
                scheduleValueDiv.style.display = 'block';
            } else {
                scheduleValueDiv.style.display = 'none';
            }
        });
        
        document.getElementById('edit_schedule_type').addEventListener('change', function() {
            const scheduleValueDiv = document.getElementById('edit_schedule_value').parentElement;
            if (this.value === 'custom') {
                scheduleValueDiv.style.display = 'block';
            } else {
                scheduleValueDiv.style.display = 'none';
            }
        });
    </script>
    
    <!-- Include notification system -->
    <?php include '../includes/notifications.php'; ?>
</body>
</html>
