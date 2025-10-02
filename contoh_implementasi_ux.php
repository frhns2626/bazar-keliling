<?php
/**
 * Contoh Implementasi Fitur UX Lengkap
 * Menunjukkan cara menggunakan semua sistem UX yang telah dibuat
 */

// Include semua sistem UX
require_once 'includes/notifications.php';
require_once 'includes/bulk_operations.php';
require_once 'includes/form_validator.php';
require_once 'includes/confirmation_dialogs.php';
require_once 'includes/keyboard_shortcuts.php';

session_start();
if (!isset($_SESSION['login'])) header("location:../index.php");
include '../config/koneksi.php';

// Contoh penggunaan Notification System
if (isset($_GET['success'])) {
    showSuccess("Data berhasil disimpan!", "Berhasil!");
}

if (isset($_GET['error'])) {
    showError("Terjadi kesalahan saat menyimpan data.", "Error!");
}

// Contoh penggunaan Form Validation
$validator = null;
if ($_POST) {
    $validator = validateForm($_POST, [
        'nama_lokasi' => ['required', 'min_length:3', 'max_length:100'],
        'alamat' => ['required', 'min_length:10', 'max_length:255']
    ]);
    
    if ($validator->validate()) {
        showSuccess("Form valid! Data akan disimpan.");
    } else {
        showError("Form tidak valid. Periksa kembali input Anda.");
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contoh Implementasi UX - Bazar Keliling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/custom.css" rel="stylesheet">
    <link href="../assets/css/global.css" rel="stylesheet">
</head>
<body class="page-container">
    <?php include '../includes/navbar.php'; ?>

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card-enhanced slide-in-left hover-lift">
                    <div class="card-header-enhanced">
                        <h4 class="mb-0">
                            <i class="fas fa-magic me-2"></i>
                            Contoh Implementasi Fitur UX Lengkap
                        </h4>
                    </div>
                    <div class="card-body-modern">
                        
                        <!-- 1. NOTIFICATION SYSTEM -->
                        <div class="mb-5">
                            <h5 class="mb-3">
                                <i class="fas fa-bell me-2"></i>
                                1. Notification System
                            </h5>
                            <div class="row">
                                <div class="col-md-3 mb-2">
                                    <button class="btn btn-success w-100" onclick="showNotification({type: 'success', title: 'Berhasil!', message: 'Data berhasil disimpan', icon: 'fas fa-check-circle', duration: 5000})">
                                        <i class="fas fa-check"></i> Success
                                    </button>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <button class="btn btn-danger w-100" onclick="showNotification({type: 'error', title: 'Error!', message: 'Terjadi kesalahan', icon: 'fas fa-exclamation-circle', duration: 7000})">
                                        <i class="fas fa-times"></i> Error
                                    </button>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <button class="btn btn-warning w-100" onclick="showNotification({type: 'warning', title: 'Peringatan!', message: 'Perhatian diperlukan', icon: 'fas fa-exclamation-triangle', duration: 6000})">
                                        <i class="fas fa-exclamation-triangle"></i> Warning
                                    </button>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <button class="btn btn-info w-100" onclick="showNotification({type: 'info', title: 'Informasi', message: 'Informasi penting', icon: 'fas fa-info-circle', duration: 5000})">
                                        <i class="fas fa-info"></i> Info
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- 2. FORM VALIDATION -->
                        <div class="mb-5">
                            <h5 class="mb-3">
                                <i class="fas fa-check-circle me-2"></i>
                                2. Form Validation System
                            </h5>
                            <form method="POST" class="row">
                                <div class="col-md-6">
                                    <?= renderFormField('nama_lokasi', 'text', $_POST['nama_lokasi'] ?? '', 'Masukkan nama lokasi', ['required', 'min_length:3', 'max_length:100'], ['icon' => 'map-marker-alt', 'required' => true]) ?>
                                </div>
                                <div class="col-md-6">
                                    <?= renderFormField('alamat', 'textarea', $_POST['alamat'] ?? '', 'Masukkan alamat lengkap', ['required', 'min_length:10', 'max_length:255'], ['icon' => 'map', 'required' => true]) ?>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary-enhanced">
                                        <i class="fas fa-save me-2"></i>Simpan Data
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- 3. BULK OPERATIONS -->
                        <div class="mb-5">
                            <h5 class="mb-3">
                                <i class="fas fa-tasks me-2"></i>
                                3. Bulk Operations System
                            </h5>
                            <div class="table-responsive">
                                <table class="table table-enhanced table-hover mb-0" id="demo-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="border-0 ps-4">
                                                <i class="fas fa-list-ol me-2"></i>No
                                            </th>
                                            <th class="border-0">
                                                <i class="fas fa-map-marker-alt me-2"></i>Nama Lokasi
                                            </th>
                                            <th class="border-0">
                                                <i class="fas fa-map me-2"></i>Alamat
                                            </th>
                                            <th class="border-0 pe-4">
                                                <i class="fas fa-cogs me-2"></i>Aksi
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td style="text-align: left !important;">
                                                <input type="checkbox" value="1">
                                                1
                                            </td>
                                            <td>Pasar Induk Semarang</td>
                                            <td>Jl. Pasar Induk No. 1, Semarang</td>
                                            <td>
                                                <div class="btn-action-group">
                                                    <a class="btn-action-edit" href="#" onclick="confirmEdit('Pasar Induk Semarang', function() { alert('Edit berhasil!'); })">
                                                        <i class="fas fa-edit"></i>Edit
                                                    </a>
                                                    <a class="btn-action-delete" href="#" onclick="confirmDelete('Pasar Induk Semarang', function() { alert('Hapus berhasil!'); })">
                                                        <i class="fas fa-trash"></i>Hapus
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: left !important;">
                                                <input type="checkbox" value="2">
                                                2
                                            </td>
                                            <td>Pasar Johar</td>
                                            <td>Jl. Johar No. 15, Semarang</td>
                                            <td>
                                                <div class="btn-action-group">
                                                    <a class="btn-action-edit" href="#" onclick="confirmEdit('Pasar Johar', function() { alert('Edit berhasil!'); })">
                                                        <i class="fas fa-edit"></i>Edit
                                                    </a>
                                                    <a class="btn-action-delete" href="#" onclick="confirmDelete('Pasar Johar', function() { alert('Hapus berhasil!'); })">
                                                        <i class="fas fa-trash"></i>Hapus
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: left !important;">
                                                <input type="checkbox" value="3">
                                                3
                                            </td>
                                            <td>Pasar Bulu</td>
                                            <td>Jl. Bulu No. 8, Semarang</td>
                                            <td>
                                                <div class="btn-action-group">
                                                    <a class="btn-action-edit" href="#" onclick="confirmEdit('Pasar Bulu', function() { alert('Edit berhasil!'); })">
                                                        <i class="fas fa-edit"></i>Edit
                                                    </a>
                                                    <a class="btn-action-delete" href="#" onclick="confirmDelete('Pasar Bulu', function() { alert('Hapus berhasil!'); })">
                                                        <i class="fas fa-trash"></i>Hapus
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Bulk Operations Bar -->
                            <?= BulkOperations::render('demo-table', [
                                ['action' => 'delete', 'label' => 'Hapus', 'icon' => 'trash', 'class' => 'danger'],
                                ['action' => 'edit', 'label' => 'Edit', 'icon' => 'edit', 'class' => 'primary']
                            ]) ?>
                        </div>

                        <!-- 4. KEYBOARD SHORTCUTS -->
                        <div class="mb-5">
                            <h5 class="mb-3">
                                <i class="fas fa-keyboard me-2"></i>
                                4. Keyboard Shortcuts
                            </h5>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Shortcuts yang tersedia:</strong><br>
                                <kbd>Ctrl</kbd> + <kbd>H</kbd> atau <kbd>Ctrl</kbd> + <kbd>?</kbd> - Tampilkan bantuan<br>
                                <kbd>Ctrl</kbd> + <kbd>F</kbd> - Focus search<br>
                                <kbd>Ctrl</kbd> + <kbd>A</kbd> - Select all/none<br>
                                <kbd>Ctrl</kbd> + <kbd>D</kbd> - Bulk delete<br>
                                <kbd>Esc</kbd> - Close/Clear
                            </div>
                            <button class="btn btn-outline-primary" onclick="keyboardShortcuts.toggleHelp()">
                                <i class="fas fa-question-circle me-2"></i>Tampilkan Bantuan Shortcuts
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Include semua sistem UX -->
    <?= NotificationSystem::render() ?>
    <?= NotificationSystem::renderJS() ?>
    <?= BulkOperations::renderJS() ?>
    <?= ConfirmationDialog::render() ?>
    <?= ConfirmationDialog::renderJS() ?>
    <?= KeyboardShortcuts::renderJS() ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
