<?php
/**
 * Application Configuration
 * Student Record Management System
 */

// Application Settings
define('APP_NAME', 'Student Record Management System');
define('APP_VERSION', '1.0');
define('APP_AUTHOR', 'Student');

// Database Settings
define('DB_HOST', 'localhost');
define('DB_NAME', 'student_db');
define('DB_USER', 'root');           // Change this
define('DB_PASS', '');               // Change this

// Security Settings
define('ENABLE_CSRF', false);        // Enable when csrf token implementation added
define('SESSION_TIMEOUT', 3600);     // 1 hour in seconds
define('MAX_LOGIN_ATTEMPTS', 5);

// Application Paths
define('BASE_PATH', dirname(dirname(__FILE__)));
define('PUBLIC_PATH', BASE_PATH . '/public');
define('TEMPLATE_PATH', BASE_PATH . '/templates');
define('CONFIG_PATH', BASE_PATH . '/config');
define('INCLUDES_PATH', BASE_PATH . '/includes');

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);        // Don't show errors to users
ini_set('log_errors', 1);
ini_set('error_log', BASE_PATH . '/logs/error.log');

// Create logs directory if it doesn't exist
if (!is_dir(BASE_PATH . '/logs')) {
    mkdir(BASE_PATH . '/logs', 0755, true);
}

// Set timezone
date_default_timezone_set('UTC');

// Session settings
session_start();
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);

// Set default charset
header('Content-Type: text/html; charset=utf-8');
?>
