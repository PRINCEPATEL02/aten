<?php
session_start();

// Database configuration
$host = 'localhost';
$dbname = 'attendance';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

function login($username, $password) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id, password, role FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $user['role'];
        return true;
    }
    return false;
}

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: pages/login.php');
        exit;
    }
}

function require_admin() {
    require_login();
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        die('Access denied. Admin privileges required.');
    }
}

function csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validate_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function log_event($message, $level) {
    error_log("[$level] $message");
}

function check_rate_limit($ip, $action, $limit, $window) {
    $key = sprintf("rate_limit_%s_%s", $action, $ip);
    if (!isset($_SESSION[$key])) {
        $_SESSION[$key] = ['count' => 0, 'time' => time()];
    }
    if (time() - $_SESSION[$key]['time'] > $window) {
        $_SESSION[$key] = ['count' => 1, 'time' => time()];
        return false;
    } else {
        $_SESSION[$key]['count']++;
        return $_SESSION[$key]['count'] > $limit;
    }
}

function sanitize_input($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function verify_user_credentials($username, $password) {
    return login($username, $password);
}
?>