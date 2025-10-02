<?php
/**
 * Clear Session Script
 * Script untuk membersihkan session dan redirect ke login
 */

session_start();

// Clear all session data
session_unset();
session_destroy();

// Clear session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Redirect to login
header("Location: index.php?cleared=1");
exit;
?>
