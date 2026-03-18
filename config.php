<?php
/**
 * Bootstrap / Config File
 * Buddu CBS PEWOSA Sacco Limited
 */

ob_start();
require_once __DIR__ . '/initialize.php';

// Security: harden PHP settings
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', base_app . 'logs/error.log');
error_reporting(E_ALL);

// Secure session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.use_strict_mode', 1);
ini_set('session.gc_maxlifetime', 3600);

if (session_status() === PHP_SESSION_NONE) {
    session_name('BCPS_SESSION');
    session_start();
}

// Auto-loader for core and app classes
spl_autoload_register(function ($class) {
    $locations = [
        base_app . 'core/' . $class . '.php',
        base_app . 'app/models/' . $class . '.php',
        base_app . 'app/controllers/' . $class . '.php',
    ];
    foreach ($locations as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Load core classes
require_once base_app . 'core/Database.php';
require_once base_app . 'core/Security.php';
require_once base_app . 'core/Model.php';
require_once base_app . 'core/View.php';
require_once base_app . 'core/Controller.php';

// Establish PDO connection
try {
    $pdo = Database::getInstance();
} catch (Exception $e) {
    die('<h2 style="font-family:sans-serif;color:#c00">Database connection failed. Please check your configuration.</h2>');
}

// Global settings object for views
require_once base_app . 'app/models/SettingsModel.php';
$_settings = new SettingsModel();

// Language handling
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'] === 'lg' ? 'lg' : 'en';
}
$lang = $_SESSION['lang'] ?? 'en';
$translations = [];
$langFile = base_app . "app/lang/{$lang}.php";
if (file_exists($langFile)) {
    $translations = require $langFile;
}

// Helpers
function __($key) {
    global $translations;
    return $translations[$key] ?? $key;
}

function redirect($url = '') {
    if (!empty($url)) {
        header('Location: ' . base_url . ltrim($url, '/'));
        exit;
    }
}

function validate_image($file) {
    if (!empty($file) && is_file(base_app . $file)) {
        return base_url . $file;
    }
    return base_url . 'assets/img/no-image.png';
}

function isMobileDevice() {
    $patterns = array('/iphone/i', '/ipod/i', '/ipad/i', '/android/i', '/blackberry/i', '/webos/i');
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $_SERVER['HTTP_USER_AGENT'] ?? '')) return true;
    }
    return false;
}

function formatMoney($amount, $currency = 'UGX') {
    return $currency . ' ' . number_format((float)$amount, 0);
}

function sanitizeInput($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

ob_end_flush();