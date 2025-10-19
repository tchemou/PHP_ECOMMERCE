<?php
// Configuration générale de l'application

// URLs
define('BASE_URL', 'http://localhost/PHP_ECOMMERCE/');
define('ADMIN_URL', BASE_URL . 'admin/');

// Paths
define('ROOT_PATH', dirname(__DIR__) . '/');
define('APP_PATH', ROOT_PATH . 'app/');
define('PUBLIC_PATH', ROOT_PATH . 'public/');
define('UPLOAD_PATH', PUBLIC_PATH . 'uploads/');

// Application
define('APP_NAME', 'CHIVASKING SHOP');
define('APP_VERSION', '1.0.0');

// Session
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Mettre à 1 si HTTPS
session_start();

// Timezone
date_default_timezone_set('Europe/Paris');

// Error reporting (à désactiver en production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// WhatsApp Configuration
define('WHATSAPP_NUMBER', '+237657076952'); // Format international sans +

// Facebook Messenger Configuration
define('FB_PAGE_ID', 'votre-page-id');

// Email Configuration
define('CONTACT_EMAIL', 'chivaskingshop@gmail.com');

// Pagination
define('ITEMS_PER_PAGE', 12);

// Upload Configuration
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Security
define('CSRF_TOKEN_NAME', 'csrf_token');
define('CSRF_TOKEN_TIME', 3600); // 1 heure

// Autoloader
spl_autoload_register(function($class) {
    $paths = [
        APP_PATH . 'models/',
        APP_PATH . 'controllers/',
        APP_PATH . 'controllers/admin/',
        APP_PATH . 'core/'
    ];

    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Helper functions
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header('Location: ' . BASE_URL . $url);
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function generateCSRFToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        $_SESSION[CSRF_TOKEN_NAME . '_time'] = time();
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

function verifyCSRFToken($token) {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        return false;
    }

    $tokenTime = $_SESSION[CSRF_TOKEN_NAME . '_time'] ?? 0;
    if (time() - $tokenTime > CSRF_TOKEN_TIME) {
        unset($_SESSION[CSRF_TOKEN_NAME]);
        return false;
    }

    return hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

function formatPrice($price) {
    return number_format($price, 2, ',', ' ') . ' €';
}

function formatDate($date) {
    return date('d/m/Y H:i', strtotime($date));
}
