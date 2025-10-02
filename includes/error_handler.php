<?php
/**
 * Error Handler & Logging System
 * Untuk menangani error dengan lebih baik
 */

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors in production
ini_set('log_errors', 1);

// Create logs directory if it doesn't exist
if (!file_exists('../logs')) {
    mkdir('../logs', 0755, true);
}

/**
 * Custom error handler
 */
function customErrorHandler($errno, $errstr, $errfile, $errline) {
    $errorTypes = [
        E_ERROR => 'ERROR',
        E_WARNING => 'WARNING',
        E_PARSE => 'PARSE',
        E_NOTICE => 'NOTICE',
        E_CORE_ERROR => 'CORE_ERROR',
        E_CORE_WARNING => 'CORE_WARNING',
        E_COMPILE_ERROR => 'COMPILE_ERROR',
        E_COMPILE_WARNING => 'COMPILE_WARNING',
        E_USER_ERROR => 'USER_ERROR',
        E_USER_WARNING => 'USER_WARNING',
        E_USER_NOTICE => 'USER_NOTICE',
        E_STRICT => 'STRICT',
        E_RECOVERABLE_ERROR => 'RECOVERABLE_ERROR',
        E_DEPRECATED => 'DEPRECATED',
        E_USER_DEPRECATED => 'USER_DEPRECATED'
    ];
    
    $errorType = isset($errorTypes[$errno]) ? $errorTypes[$errno] : 'UNKNOWN';
    
    $errorMessage = date('Y-m-d H:i:s') . " - {$errorType}: {$errstr} in {$errfile} on line {$errline}";
    
    // Log to file
    error_log($errorMessage, 3, '../logs/error.log');
    
    // In development, show error
    if (defined('DEVELOPMENT') && DEVELOPMENT) {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 10px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px;'>";
        echo "<strong>{$errorType}:</strong> {$errstr}<br>";
        echo "<strong>File:</strong> {$errfile}<br>";
        echo "<strong>Line:</strong> {$errline}";
        echo "</div>";
    }
    
    return true;
}

/**
 * Custom exception handler
 */
function customExceptionHandler($exception) {
    $errorMessage = date('Y-m-d H:i:s') . " - EXCEPTION: " . $exception->getMessage() . " in " . $exception->getFile() . " on line " . $exception->getLine();
    
    // Log to file
    error_log($errorMessage, 3, '../logs/error.log');
    
    // Show user-friendly error
    if (defined('DEVELOPMENT') && DEVELOPMENT) {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px;'>";
        echo "<h4>Exception Occurred</h4>";
        echo "<p><strong>Message:</strong> " . htmlspecialchars($exception->getMessage()) . "</p>";
        echo "<p><strong>File:</strong> " . htmlspecialchars($exception->getFile()) . "</p>";
        echo "<p><strong>Line:</strong> " . $exception->getLine() . "</p>";
        echo "<p><strong>Stack Trace:</strong></p>";
        echo "<pre>" . htmlspecialchars($exception->getTraceAsString()) . "</pre>";
        echo "</div>";
    } else {
        // Production: show generic error
        echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px;'>";
        echo "<h4>An error occurred</h4>";
        echo "<p>Please try again later. If the problem persists, contact support.</p>";
        echo "</div>";
    }
}

/**
 * Database error handler
 */
function handleDatabaseError($error, $query = '', $params = []) {
    $errorMessage = date('Y-m-d H:i:s') . " - DATABASE ERROR: " . $error;
    if (!empty($query)) {
        $errorMessage .= " - Query: " . $query;
    }
    if (!empty($params)) {
        $errorMessage .= " - Params: " . json_encode($params);
    }
    
    // Log to file
    error_log($errorMessage, 3, '../logs/database.log');
    
    // Show user-friendly error
    if (defined('DEVELOPMENT') && DEVELOPMENT) {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px;'>";
        echo "<h4>Database Error</h4>";
        echo "<p><strong>Error:</strong> " . htmlspecialchars($error) . "</p>";
        if (!empty($query)) {
            echo "<p><strong>Query:</strong> " . htmlspecialchars($query) . "</p>";
        }
        echo "</div>";
    } else {
        echo "<script>alert('Database error occurred. Please try again.');</script>";
    }
}

/**
 * Validation error handler
 */
function handleValidationError($errors) {
    $errorMessage = date('Y-m-d H:i:s') . " - VALIDATION ERROR: " . json_encode($errors);
    error_log($errorMessage, 3, '../logs/validation.log');
    
    $html = "<div style='background: #fff3cd; color: #856404; padding: 15px; margin: 10px; border: 1px solid #ffeaa7; border-radius: 5px;'>";
    $html .= "<h4>Validation Errors</h4>";
    $html .= "<ul>";
    foreach ($errors as $error) {
        $html .= "<li>" . htmlspecialchars($error) . "</li>";
    }
    $html .= "</ul>";
    $html .= "</div>";
    
    return $html;
}

/**
 * Success message handler
 */
function showSuccessMessage($message, $redirect = null) {
    $html = "<div style='background: #d4edda; color: #155724; padding: 15px; margin: 10px; border: 1px solid #c3e6cb; border-radius: 5px;'>";
    $html .= "<i class='fas fa-check-circle'></i> " . htmlspecialchars($message);
    $html .= "</div>";
    
    if ($redirect) {
        $html .= "<script>setTimeout(function(){ window.location='" . $redirect . "'; }, 2000);</script>";
    }
    
    return $html;
}

/**
 * Info message handler
 */
function showInfoMessage($message) {
    $html = "<div style='background: #d1ecf1; color: #0c5460; padding: 15px; margin: 10px; border: 1px solid #bee5eb; border-radius: 5px;'>";
    $html .= "<i class='fas fa-info-circle'></i> " . htmlspecialchars($message);
    $html .= "</div>";
    
    return $html;
}

/**
 * Warning message handler
 */
function showWarningMessage($message) {
    $html = "<div style='background: #fff3cd; color: #856404; padding: 15px; margin: 10px; border: 1px solid #ffeaa7; border-radius: 5px;'>";
    $html .= "<i class='fas fa-exclamation-triangle'></i> " . htmlspecialchars($message);
    $html .= "</div>";
    
    return $html;
}


// Set custom error handlers
set_error_handler('customErrorHandler');
set_exception_handler('customExceptionHandler');

// Define development mode (set to false in production)
define('DEVELOPMENT', true);
?>
