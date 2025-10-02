<?php
/**
 * Authentication Headers
 * Prevents browser caching and ensures secure navigation
 */

function setAuthHeaders() {
    // Prevent browser caching
    header("Cache-Control: no-cache, no-store, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Expires: Thu, 01 Jan 1970 00:00:00 GMT");
    
    // Security headers
    header("X-Frame-Options: DENY");
    header("X-Content-Type-Options: nosniff");
    header("X-XSS-Protection: 1; mode=block");
    header("Referrer-Policy: strict-origin-when-cross-origin");
}

function checkAuthAndRedirect() {
    session_start();
    
    // Set auth headers
    setAuthHeaders();
    
    // Check session timeout (10 minutes)
    $timeout_duration = 600; // 10 minutes in seconds
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
        // Session expired
        session_unset();
        session_destroy();
        header("Location: index.php?expired=1");
        exit;
    }
    
    // Update last activity time
    $_SESSION['last_activity'] = time();
    
    // Check if user is logged in
    if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
        header("Location: index.php");
        exit;
    }
}

function preventLoginPageAccess() {
    session_start();
    
    // Set auth headers
    setAuthHeaders();
    
    // If already logged in, redirect to dashboard
    if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
        header("Location: dashboard.php");
        exit;
    }
}
?>
