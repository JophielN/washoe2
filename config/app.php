<?php
// Application Configuration
define('APP_NAME', 'Washoe');
define('APP_URL', '/washoe2');
define('APP_VERSION', '1.0.0');
define('APP_TAGLINE', 'Cuci Sepatu Malang & Batu');

// Midtrans Config
define('MIDTRANS_SERVER_KEY', 'Mid-server-98kpatTHxQfwBNveH0ltKckl');
define('MIDTRANS_CLIENT_KEY', 'Mid-client-QkOUo2wGLK0eGGQ3');
define('MIDTRANS_IS_PRODUCTION', false);

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include required files
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
