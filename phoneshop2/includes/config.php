<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'phoneshop');
define('SITE_NAME', 'PhoneShop');
define('SITE_URL', '');  // leave empty — uses relative paths

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('
    <!DOCTYPE html><html><head><title>DB Error</title>
    <link rel="stylesheet" href="/phoneshop2/assets/css/bootstrap.min.css">
    </head><body class="d-flex align-items-center justify-content-center vh-100 bg-light">
    <div class="text-center"><h2 class="text-danger">⚠️ Database Error</h2>
    <p>Please import <strong>database.sql</strong> in phpMyAdmin first.</p>
    <code class="text-muted">'.$conn->connect_error.'</code></div></body></html>');
}
$conn->set_charset('utf8mb4');
if (session_status() === PHP_SESSION_NONE) session_start();

function sanitize($v) { global $conn; return $conn->real_escape_string(htmlspecialchars(trim($v ?? ''))); }
function redirect($url) { header("Location: $url"); exit(); }
function isAdminLoggedIn() { return isset($_SESSION['admin_id']); }
function requireAdmin() { if (!isAdminLoggedIn()) { header('Location: /phoneshop/admin/login.php'); exit(); } }

// Depth-aware base path helper
function base($path = '') {
    // Works from any subfolder depth
    $script = $_SERVER['SCRIPT_NAME'];
    $depth  = substr_count(str_replace('\\','/',$script), '/') - 2; // relative to /phoneshop/
    $prefix = str_repeat('../', max($depth,0));
    return '/phoneshop/' . ltrim($path, '/');
}
?>
