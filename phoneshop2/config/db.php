<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'phoneshop');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SITE_NAME', 'PhoneShop');
define('BASE_URL', '/phoneshop2');

// PDO connection
try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('
    <div style="font-family:sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;background:#f8f9fa;">
    <div style="text-align:center;padding:40px;background:white;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.1);max-width:500px;">
        <div style="font-size:3rem;margin-bottom:16px;">⚠️</div>
        <h3 style="color:#dc3545;margin-bottom:8px;">Database Connection Failed</h3>
        <p style="color:#666;">Import <strong>database.sql</strong> in phpMyAdmin first, then try again.</p>
        <code style="color:#888;font-size:0.85rem;">'.$e->getMessage().'</code>
    </div></div>');
}

// Admin session helper
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}
function requireAdmin() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!isAdminLoggedIn()) {
        header('Location: '.BASE_URL.'/admin/login.php');
        exit();
    }
}

if (session_status() === PHP_SESSION_NONE) session_start();
?>
