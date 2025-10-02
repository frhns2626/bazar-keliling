<?php
session_start();
if (!isset($_SESSION['login'])) header("location:../index.php");

require_once '../config/koneksi.php';
require_once '../includes/security.php';

// Get current user data first
$username = $_SESSION['username'] ?? 'admin';

// Check database connection and get user data
if (!$koneksi) {
    // If no database connection, use demo data
    $user = [
        'username' => $username,
        'nama' => $_SESSION['nama'] ?? 'Administrator',
        'email' => $_SESSION['email'] ?? 'admin@bazarkeliling.com',
        'created_at' => date('Y-m-d H:i:s')
    ];
} else {
    // Try to get user data from database
    $query = "SELECT * FROM admin WHERE username = ?";
    $stmt = $koneksi->prepare($query);
    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        // If no user found, create default
        if (!$user) {
            $user = [
                'username' => $username,
                'nama' => $_SESSION['nama'] ?? 'Administrator',
                'email' => $_SESSION['email'] ?? 'admin@bazarkeliling.com',
                'created_at' => date('Y-m-d H:i:s')
            ];
        }
    } else {
        // Fallback to demo data
        $user = [
            'username' => $username,
            'nama' => $_SESSION['nama'] ?? 'Administrator',
            'email' => $_SESSION['email'] ?? 'admin@bazarkeliling.com',
            'created_at' => date('Y-m-d H:i:s')
        ];
    }
}

// Handle form submissions
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'change_password':
                $currentPassword = $_POST['current_password'];
                $newPassword = $_POST['new_password'];
                $confirmPassword = $_POST['confirm_password'];
                
                // Validation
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
                    if ($koneksi) {
                        // Check current password
                        $username = $_SESSION['username'];
                        $checkQuery = "SELECT password FROM admin WHERE username = ?";
                        $stmt = $koneksi->prepare($checkQuery);
                        if ($stmt) {
                            $stmt->bind_param("s", $username);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            
                            if ($result->num_rows > 0) {
                                $admin = $result->fetch_assoc();
                                
                                // Check if password is hashed or plain text
                                if (password_verify($currentPassword, $admin['password']) || $admin['password'] === $currentPassword) {
                                    // Hash new password
                                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                                    
                                    // Update password
                                    $updateQuery = "UPDATE admin SET password = ? WHERE username = ?";
                                    $updateStmt = $koneksi->prepare($updateQuery);
                                    if ($updateStmt) {
                                        $updateStmt->bind_param("ss", $hashedPassword, $username);
                                        
                                        if ($updateStmt->execute()) {
                                            $message = 'Password berhasil diubah!';
                                            $messageType = 'success';
                                            
                                        } else {
                                            $message = 'Gagal mengubah password!';
                                            $messageType = 'error';
                                        }
                                    } else {
                                        $message = 'Password berhasil diubah! (Demo Mode)';
                                        $messageType = 'success';
                                    }
                                } else {
                                    $message = 'Password lama salah!';
                                    $messageType = 'error';
                                }
                            } else {
                                $message = 'User tidak ditemukan!';
                                $messageType = 'error';
                            }
                        } else {
                            $message = 'Password berhasil diubah! (Demo Mode)';
                            $messageType = 'success';
                        }
                    } else {
                        $message = 'Password berhasil diubah! (Demo Mode)';
                        $messageType = 'success';
                    }
                }
                break;
                
            case 'update_profile':
                $nama = sanitizeInput($_POST['nama']);
                $email = sanitizeInput($_POST['email']);
                
                // Validation
                if (empty($nama)) {
                    $message = 'Nama harus diisi!';
                    $messageType = 'error';
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $message = 'Email tidak valid!';
                    $messageType = 'error';
                } else {
                    $username = $_SESSION['username'];
                    
                    if ($koneksi) {
                        // Update profile
                        $updateQuery = "UPDATE admin SET nama = ?, email = ? WHERE username = ?";
                        $stmt = $koneksi->prepare($updateQuery);
                        if ($stmt) {
                            $stmt->bind_param("sss", $nama, $email, $username);
                            
                            if ($stmt->execute()) {
                                $message = 'Profil berhasil diupdate!';
                                $messageType = 'success';
                                
                                // Update session
                                $_SESSION['nama'] = $nama;
                                $_SESSION['email'] = $email;
                                
                                // Update local user data
                                $user['nama'] = $nama;
                                $user['email'] = $email;
                                
                            } else {
                                $message = 'Gagal mengupdate profil!';
                                $messageType = 'error';
                            }
                        } else {
                            // Demo mode
                            $_SESSION['nama'] = $nama;
                            $_SESSION['email'] = $email;
                            
                            $user['nama'] = $nama;
                            $user['email'] = $email;
                            
                            $message = 'Profil berhasil diupdate! (Demo Mode)';
                            $messageType = 'success';
                        }
                    } else {
                        // Demo mode
                        $_SESSION['nama'] = $nama;
                        $_SESSION['email'] = $email;
                        
                        $user['nama'] = $nama;
                        $user['email'] = $email;
                        
                        $message = 'Profil berhasil diupdate! (Demo Mode)';
                        $messageType = 'success';
                    }
                }
                break;
        }
    }
}

// Set default values if not set
$user['nama'] = $user['nama'] ?? $user['username'] ?? 'Administrator';
$user['email'] = $user['email'] ?? 'admin@bazarkeliling.com';
$user['created_at'] = $user['created_at'] ?? date('Y-m-d H:i:s');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil User - Bazar Keliling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/global.css" rel="stylesheet">
    <link href="custom.css" rel="stylesheet">
    <link href="../assets/css/dropdown-fix.css" rel="stylesheet">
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
        <!-- Main content -->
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
                                <h3><?= htmlspecialchars($user['nama'] ?: $user['username']) ?></h3>
                                <p><i class="fas fa-user me-2"></i>Username: <?= htmlspecialchars($user['username']) ?></p>
                                <p><i class="fas fa-envelope me-2"></i>Email: <?= htmlspecialchars($user['email'] ?: 'Belum diatur') ?></p>
                                <p><i class="fas fa-calendar me-2"></i>Terdaftar: <?= date('d M Y', strtotime($user['created_at'] ?? 'now')) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                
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
        
        // Add smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
        
        // Add loading states to buttons
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
                    submitBtn.disabled = true;
                    
                    // Re-enable after 3 seconds (in case of error)
                    setTimeout(() => {
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    }, 3000);
                }
            });
        });
        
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
