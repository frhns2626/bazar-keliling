<?php
/**
 * Profil Simple - Tanpa Database
 * Halaman profil yang bekerja tanpa database
 */

session_start();

// Check if user is logged in
if (!isset($_SESSION['login']) || !$_SESSION['login']) {
    header("location: ../index.php");
    exit;
}

$message = '';
$messageType = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'change_password':
                $currentPassword = $_POST['current_password'];
                $newPassword = $_POST['new_password'];
                $confirmPassword = $_POST['confirm_password'];
                
                if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
                    $message = 'Semua field harus diisi!';
                    $messageType = 'error';
                } elseif ($newPassword !== $confirmPassword) {
                    $message = 'Password baru dan konfirmasi password tidak sama!';
                    $messageType = 'error';
                } elseif (strlen($newPassword) < 6) {
                    $message = 'Password baru minimal 6 karakter!';
                    $messageType = 'error';
                } else {
                    $message = 'Password berhasil diubah! (Demo Mode)';
                    $messageType = 'success';
                }
                break;
                
            case 'update_profile':
                $nama = $_POST['nama'];
                $email = $_POST['email'];
                $telepon = $_POST['telepon'];
                
                if (empty($nama)) {
                    $message = 'Nama harus diisi!';
                    $messageType = 'error';
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $message = 'Email tidak valid!';
                    $messageType = 'error';
                } else {
                    // Update session data
                    $_SESSION['nama'] = $nama;
                    $_SESSION['email'] = $email;
                    $_SESSION['telepon'] = $telepon;
                    
                    $message = 'Profil berhasil diupdate! (Demo Mode)';
                    $messageType = 'success';
                }
                break;
        }
    }
}

// Get user data from session
$user = [
    'username' => $_SESSION['username'] ?? 'admin',
    'nama' => $_SESSION['nama'] ?? 'Administrator',
    'email' => $_SESSION['email'] ?? 'admin@bazarkeliling.com',
    'telepon' => $_SESSION['telepon'] ?? '081234567890',
    'created_at' => date('Y-m-d H:i:s')
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil User - Bazar Keliling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="custom.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="../dashboard.php">
                <i class="fas fa-store me-2 text-primary"></i>
                Bazar Keliling
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../dashboard.php">
                            <i class="fas fa-home me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../lokasi/lokasi.php">
                            <i class="fas fa-map-marker-alt me-1"></i>Lokasi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../komoditas/komoditas.php">
                            <i class="fas fa-shopping-basket me-1"></i>Komoditas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../jadwal/jadwal.php">
                            <i class="fas fa-calendar-alt me-1"></i>Jadwal
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../laporan/laporan.php">
                            <i class="fas fa-chart-bar me-1"></i>Laporan
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i>Profil
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item active" href="#">
                                <i class="fas fa-user me-2"></i>Profil Saya
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="../logout.php" onclick="return confirm('Yakin ingin logout?')">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <!-- Page Header -->
                <div class="page-header">
                    <div class="text-center">
                        <h1><i class="fas fa-user me-2"></i>Profil User</h1>
                        <p class="text-muted">Kelola informasi profil dan keamanan akun Anda</p>
                    </div>
                </div>
                
                <!-- Messages -->
                <?php if ($message): ?>
                    <div class="alert alert-<?= $messageType === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show">
                        <i class="fas fa-<?= $messageType === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
                        <?= htmlspecialchars($message) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Profile Header -->
                <div class="profile-card">
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center">
                            <div class="profile-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="profile-info">
                                <h3><?= htmlspecialchars($user['nama']) ?></h3>
                                <p><i class="fas fa-user me-2"></i>Username: <?= htmlspecialchars($user['username']) ?></p>
                                <p><i class="fas fa-envelope me-2"></i>Email: <?= htmlspecialchars($user['email']) ?></p>
                                <p><i class="fas fa-phone me-2"></i>Telepon: <?= htmlspecialchars($user['telepon']) ?></p>
                                <p><i class="fas fa-calendar me-2"></i>Terdaftar: <?= date('d M Y', strtotime($user['created_at'])) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Forms -->
                <div class="row">
                    <!-- Update Profile Form -->
                    <div class="col-lg-6">
                        <div class="form-card">
                            <h4><i class="fas fa-edit me-2"></i>Update Profil</h4>
                            <p class="text-muted mb-4">Perbarui informasi profil Anda</p>
                            
                            <form method="POST">
                                <input type="hidden" name="action" value="update_profile">
                                
                                <div class="mb-4">
                                    <label for="nama" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="nama" name="nama" 
                                           value="<?= htmlspecialchars($user['nama']) ?>" required
                                           placeholder="Masukkan nama lengkap Anda">
                                </div>
                                
                                <div class="mb-4">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?= htmlspecialchars($user['email']) ?>"
                                           placeholder="contoh@email.com">
                                </div>
                                
                                <div class="mb-4">
                                    <label for="telepon" class="form-label">Telepon</label>
                                    <input type="tel" class="form-control" id="telepon" name="telepon" 
                                           value="<?= htmlspecialchars($user['telepon']) ?>"
                                           placeholder="08xxxxxxxxxx">
                                </div>
                                
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-save me-2"></i>Update Profil
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Change Password Form -->
                    <div class="col-lg-6">
                        <div class="form-card">
                            <h4><i class="fas fa-lock me-2"></i>Ubah Password</h4>
                            <p class="text-muted mb-4">Perbarui password untuk keamanan akun</p>
                            
                            <form method="POST" id="changePasswordForm">
                                <input type="hidden" name="action" value="change_password">
                                
                                <div class="mb-4">
                                    <label for="current_password" class="form-label">Password Lama</label>
                                    <input type="password" class="form-control" id="current_password" name="current_password" 
                                           required placeholder="Masukkan password lama">
                                </div>
                                
                                <div class="mb-4">
                                    <label for="new_password" class="form-label">Password Baru</label>
                                    <input type="password" class="form-control" id="new_password" name="new_password" 
                                           minlength="6" required placeholder="Masukkan password baru">
                                    <div class="password-strength" id="passwordStrength"></div>
                                    <small class="form-text text-muted">Minimal 6 karakter, gunakan kombinasi huruf dan angka</small>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                           minlength="6" required placeholder="Konfirmasi password baru">
                                </div>
                                
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-key me-2"></i>Ubah Password
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password strength indicator
        document.getElementById('new_password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('passwordStrength');
            
            let strength = 0;
            if (password.length >= 6) strength++;
            if (password.match(/[a-z]/)) strength++;
            if (password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;
            
            strengthBar.className = 'password-strength';
            if (strength <= 1) {
                strengthBar.classList.add('strength-weak');
            } else if (strength <= 2) {
                strengthBar.classList.add('strength-medium');
            } else if (strength <= 3) {
                strengthBar.classList.add('strength-strong');
            } else {
                strengthBar.classList.add('strength-very-strong');
            }
        });
        
        // Form validation
        document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (newPassword !== confirmPassword) {
                e.preventDefault();
                alert('Password baru dan konfirmasi password tidak sama!');
                return false;
            }
            
            if (newPassword.length < 6) {
                e.preventDefault();
                alert('Password baru minimal 6 karakter!');
                return false;
            }
        });
        
        // Auto-hide alerts
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
        
        // Add ripple effect to buttons
        document.querySelectorAll('.btn').forEach(button => {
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
    </script>
</body>
</html>
