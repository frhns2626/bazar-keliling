<?php
include 'includes/auth_headers.php';
include 'config/koneksi.php';
include 'includes/security.php';

// Prevent access if already logged in
preventLoginPageAccess();

if (isset($_POST['login'])) {
    $user = sanitizeInput($_POST['username']);
    $pass = $_POST['password'];
    
    // Use prepared statement to prevent SQL injection
    $sql = "SELECT * FROM admin WHERE username = ?";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        
        // Check password (support both hashed and plain text for migration)
        $passwordValid = false;
        if (password_verify($pass, $admin['password'])) {
            // Password is hashed
            $passwordValid = true;
        } elseif ($admin['password'] === $pass) {
            // Password is plain text (for migration)
            $passwordValid = true;
            
            // Hash the plain text password for future use
            $hashedPassword = password_hash($pass, PASSWORD_DEFAULT);
            $updateSql = "UPDATE admin SET password = ? WHERE username = ?";
            $updateStmt = $koneksi->prepare($updateSql);
            $updateStmt->bind_param("ss", $hashedPassword, $user);
            $updateStmt->execute();
        }
        
        if ($passwordValid) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $admin['username'];
            $_SESSION['nama'] = $admin['nama'] ?? $admin['username'];
            $_SESSION['email'] = $admin['email'] ?? '';
            $_SESSION['telepon'] = $admin['telepon'] ?? '';
            
            
            header("location:dashboard.php");
            exit;
        } else {
            $err = "Login gagal: username/password salah.";
        }
    } else {
        $err = "Login gagal: username/password salah.";
    }
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Bazar Keliling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/custom.css" rel="stylesheet">
  </head>
  <body class="login-body">
    <div class="login-container">
      <div class="login-card">
        <div class="login-header">
          <div class="logo-container">
            <i class="fas fa-store logo-icon"></i>
            <h2 class="logo-text">Bazar Keliling</h2>
          </div>
          <p class="login-subtitle">Sistem Manajemen Bazar Keliling</p>
        </div>
        
        <div class="login-form-container">
          <?php if(isset($err)): ?>
            <div class="alert alert-danger alert-modern">
              <i class="fas fa-exclamation-triangle me-2"></i>
              <?= $err ?>
            </div>
          <?php endif; ?>
          
          <?php if(isset($_GET['expired'])): ?>
            <div class="alert alert-warning alert-modern">
              <i class="fas fa-clock me-2"></i>
              Session Anda telah berakhir. Silakan login kembali.
            </div>
          <?php endif; ?>
          
          <?php if(isset($_GET['cleared'])): ?>
            <div class="alert alert-info alert-modern">
              <i class="fas fa-check-circle me-2"></i>
              Session telah dibersihkan. Silakan login kembali.
            </div>
          <?php endif; ?>
          
          <form method="post" class="login-form">
            <div class="form-group-modern">
              <label class="form-label-modern">
                <i class="fas fa-user"></i>
                Username
              </label>
              <input class="form-control-modern" name="username" placeholder="Masukkan username" required>
            </div>
            
            <div class="form-group-modern">
              <label class="form-label-modern">
                <i class="fas fa-lock"></i>
                Password
              </label>
              <input class="form-control-modern" type="password" name="password" placeholder="Masukkan password" required>
            </div>
            
            <button class="btn-login-modern" name="login" type="submit">
              <i class="fas fa-sign-in-alt me-2"></i>
              Masuk
            </button>
          </form>
        </div>
        
        <div class="login-footer">
          <p class="footer-text">
            <i class="fas fa-building me-1"></i>
            Dinas Ketahanan Pangan - Semarang
          </p>
        </div>
      </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Prevent browser back/forward navigation issues
        document.addEventListener('DOMContentLoaded', function() {
            // Check if user is already logged in
            <?php if(isset($_SESSION['login']) && $_SESSION['login']): ?>
                // If already logged in, redirect to dashboard
                window.location.replace('dashboard.php');
            <?php endif; ?>
            
            // Disable browser cache for this page
            if (window.history && window.history.pushState) {
                window.history.pushState('forward', null, './');
                window.addEventListener('popstate', function() {
                    window.history.pushState('forward', null, './');
                });
            }
            
            // Clear any existing session data on page load
            sessionStorage.clear();
            
            // Prevent back button after successful login
            window.addEventListener('pageshow', function(event) {
                if (event.persisted) {
                    window.location.reload();
                }
            });
        });
        
        // Override browser back functionality
        history.pushState(null, null, location.href);
        window.addEventListener('popstate', function() {
            history.pushState(null, null, location.href);
        });
    </script>
  </body>
</html>