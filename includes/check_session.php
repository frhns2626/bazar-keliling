<?php
session_start();

// Set JSON header
header('Content-Type: application/json');

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Check if user is authenticated
$authenticated = isset($_SESSION['login']) && $_SESSION['login'] === true;

// Return JSON response
echo json_encode([
    'authenticated' => $authenticated,
    'username' => $authenticated ? ($_SESSION['username'] ?? '') : '',
    'timestamp' => time()
]);
?>
