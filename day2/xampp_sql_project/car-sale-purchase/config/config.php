<?php
// Basic configuration
define('BASE_URL', '/car-sale-purchase'); // Adjust if installed in a subfolder
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_DIR', ROOT_PATH . '/uploads/cars/');
define('UPLOAD_URL', BASE_URL . '/uploads/cars/');

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/database.php';
require_once ROOT_PATH . '/includes/functions.php';