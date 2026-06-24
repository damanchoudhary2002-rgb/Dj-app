<?php
// Check if functions.php already loaded
if (!function_exists('clean')) {
    require_once '../includes/functions.php';
}

require_once '../config/database.php';

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Authentication functions
function require_admin() {
    if (!isset($_SESSION['admin_id']) || empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

function is_admin_logged_in() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function getCurrentAdmin($pdo) {
    if (!is_admin_logged_in()) {
        return null;
    }
    try {
        $stmt = $pdo->prepare("SELECT id, name, email, created_at FROM admins WHERE id = ?");
        $stmt->execute([$_SESSION['admin_id']]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return null;
    }
}

function get_admin_name() {
    return $_SESSION['admin_name'] ?? 'Admin';
}

function get_admin_id() {
    return $_SESSION['admin_id'] ?? 0;
}

function flash($key, $message = null) {
    if ($message !== null) {
        $_SESSION['flash_' . $key] = $message;
    } else {
        $msg = $_SESSION['flash_' . $key] ?? null;
        unset($_SESSION['flash_' . $key]);
        return $msg;
    }
}

// Log admin activity
function log_admin_activity($pdo, $action, $details = '') {
    try {
        $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, details) VALUES (?, ?, ?)");
        $stmt->execute([get_admin_id(), $action, $details]);
        return true;
    } catch (Exception $e) {
        return false;
    }
}

// Generate random password
function generateRandomPassword($length = 12) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
    return substr(str_shuffle($chars), 0, $length);
}

// Validate password strength
function validatePasswordStrength($password) {
    $errors = [];
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = 'Password must contain at least one uppercase letter';
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = 'Password must contain at least one lowercase letter';
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = 'Password must contain at least one number';
    }
    if (!preg_match('/[!@#$%^&*()]/', $password)) {
        $errors[] = 'Password must contain at least one special character (!@#$%^&*())';
    }
    return $errors;
}

// Get status color
function getStatusColor($status) {
    $colors = [
        'new' => 'info',
        'contacted' => 'warning',
        'confirmed' => 'success',
        'completed' => 'secondary',
        'cancelled' => 'danger',
        'active' => 'success',
        'inactive' => 'secondary'
    ];
    return $colors[$status] ?? 'secondary';
}

// Get status badge HTML
function getStatusBadge($status) {
    $color = getStatusColor($status);
    return '<span class="status-badge status-' . $status . '">' . ucfirst($status) . '</span>';
}

// Check if request is AJAX
function isAjaxRequest() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

// Get client IP
function getClientIP() {
    $ipaddress = '';
    if (isset($_SERVER['HTTP_CLIENT_IP']))
        $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
    else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
    else if(isset($_SERVER['HTTP_X_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
    else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
    else if(isset($_SERVER['HTTP_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_FORWARDED'];
    else if(isset($_SERVER['REMOTE_ADDR']))
        $ipaddress = $_SERVER['REMOTE_ADDR'];
    else
        $ipaddress = 'UNKNOWN';
    return $ipaddress;
}
?>