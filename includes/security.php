<?php
/**
 * Security Helper Functions
 * Untuk mencegah SQL injection, XSS, dan validasi input
 */

/**
 * Sanitize input untuk mencegah XSS
 */
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate dan sanitize integer
 */
function validateInt($input, $min = null, $max = null) {
    $value = filter_var($input, FILTER_VALIDATE_INT);
    if ($value === false) {
        throw new InvalidArgumentException("Invalid integer: " . $input);
    }
    if ($min !== null && $value < $min) {
        throw new InvalidArgumentException("Value too small: " . $value);
    }
    if ($max !== null && $value > $max) {
        throw new InvalidArgumentException("Value too large: " . $value);
    }
    return $value;
}

/**
 * Validate dan sanitize string
 */
function validateString($input, $maxLength = 255, $required = true) {
    if ($required && empty(trim($input))) {
        throw new InvalidArgumentException("Required field is empty");
    }
    $value = trim($input);
    if (strlen($value) > $maxLength) {
        throw new InvalidArgumentException("String too long: " . strlen($value) . " > " . $maxLength);
    }
    return sanitizeInput($value);
}

/**
 * Validate email
 */
function validateEmail($email) {
    $email = filter_var($email, FILTER_VALIDATE_EMAIL);
    if ($email === false) {
        throw new InvalidArgumentException("Invalid email format");
    }
    return $email;
}

/**
 * Validate date
 */
function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    if (!$d || $d->format($format) !== $date) {
        throw new InvalidArgumentException("Invalid date format: " . $date);
    }
    return $date;
}

/**
 * Validate time
 */
function validateTime($time, $format = 'H:i') {
    $t = DateTime::createFromFormat($format, $time);
    if (!$t || $t->format($format) !== $time) {
        throw new InvalidArgumentException("Invalid time format: " . $time);
    }
    return $time;
}

/**
 * Validate currency amount
 */
function validateCurrency($amount) {
    $value = filter_var($amount, FILTER_VALIDATE_FLOAT);
    if ($value === false || $value < 0) {
        throw new InvalidArgumentException("Invalid currency amount: " . $amount);
    }
    return $value;
}

/**
 * Log error untuk debugging
 */
function logError($message, $context = []) {
    $logMessage = date('Y-m-d H:i:s') . " - " . $message;
    if (!empty($context)) {
        $logMessage .= " - Context: " . json_encode($context);
    }
    error_log($logMessage, 3, '../logs/error.log');
}

/**
 * Show user-friendly error message
 */
function showError($message, $redirect = null) {
    echo "<script>alert('Error: " . addslashes($message) . "');";
    if ($redirect) {
        echo "window.location='" . $redirect . "';";
    }
    echo "</script>";
}

/**
 * Show success message
 */
function showSuccess($message, $redirect = null) {
    echo "<script>alert('" . addslashes($message) . "');";
    if ($redirect) {
        echo "window.location='" . $redirect . "';";
    }
    echo "</script>";
}

/**
 * Check if user is logged in
 */
function checkLogin() {
    if (!isset($_SESSION['login'])) {
        header("location:../index.php");
        exit;
    }
}

/**
 * Format currency untuk display
 */
function formatCurrency($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

/**
 * Format date untuk display
 */
function formatDate($date, $format = 'd M Y') {
    return date($format, strtotime($date));
}

/**
 * Format time untuk display
 */
function formatTime($time, $format = 'H:i') {
    return date($format, strtotime($time));
}
?>
