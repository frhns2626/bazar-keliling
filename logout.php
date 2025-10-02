<?php
/**
 * Secure Logout System
 * Sistem logout yang aman dengan session destruction
 */

session_start();

// Logout activity (removed logging)

// Destroy all session data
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

// Redirect to login page
header("Location: index.php?message=logout_success");
exit;
?>