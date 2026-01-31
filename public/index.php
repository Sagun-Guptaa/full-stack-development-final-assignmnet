<?php
/**
 * Front Controller - Public Entry Point
 * Routes all requests to appropriate controller
 */

// Show all errors (development)
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

/* ---------------------------------------------------
   Load security headers (SAFE)
--------------------------------------------------- */
$headersFile = dirname(__DIR__) . '/config/headers.php';
if (file_exists($headersFile)) {
    require_once $headersFile;
}

/* ---------------------------------------------------
   Start session
--------------------------------------------------- */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ---------------------------------------------------
   Define base paths
--------------------------------------------------- */
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('INCLUDES_PATH', BASE_PATH . '/includes');
define('CONFIG_PATH', BASE_PATH . '/config');
define('VIEWS_PATH', APP_PATH . '/views');
define('CACHE_PATH', BASE_PATH . '/cache');

// Get the base URL for the application
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
if ($scriptDir === '/' || $scriptDir === '\\') {
    $scriptDir = '';
}
define('BASE_URL', $scriptDir);

/* ---------------------------------------------------
   Load helpers
--------------------------------------------------- */
require_once INCLUDES_PATH . '/session.php';

/* ---------------------------------------------------
   Initialize Blade Engine (safe)
--------------------------------------------------- */
require_once INCLUDES_PATH . '/BladeEngine.php';

// Ensure cache directory is writable
if (!is_dir(CACHE_PATH)) {
    mkdir(CACHE_PATH, 0775, true);
}

$blade = new BladeEngine(VIEWS_PATH, CACHE_PATH);

/* ---------------------------------------------------
   Get page parameter safely
--------------------------------------------------- */
// For shared hosting with subdirectories like /~username/
// The page parameter can come from query string or URL rewriting
$page = $_GET['page'] ?? '';

// Remove file extensions and clean the page name
$page = str_replace(['.php', '.html'], '', $page);
$page = preg_replace('/[^a-z\-]/', '', strtolower($page));

if (empty($page)) {
    $page = 'index';
}

/* ---------------------------------------------------
   Controller map
--------------------------------------------------- */
$controllers = [
    'login' => 'login',
    'logout' => 'logout',
    'index' => 'index',
    'add' => 'add',
    'edit' => 'edit',
    'delete' => 'delete',
    'search' => 'search',
    'ajax-search' => 'ajax-search',

    'classes-index' => 'classes-index',
    'classes-add' => 'classes-add',
    'classes-edit' => 'classes-edit',
    'classes-delete' => 'classes-delete',

    'grades-index' => 'grades-index',
    'grades-add' => 'grades-add',
    'grades-edit' => 'grades-edit',
    'grades-delete' => 'grades-delete',

    'attendance-index' => 'attendance-index',
    'attendance-add' => 'attendance-add',
    'attendance-edit' => 'attendance-edit',
    'attendance-delete' => 'attendance-delete'
];

/* ---------------------------------------------------
   Public pages (no login required)
--------------------------------------------------- */
$publicPages = ['login', 'logout', 'ajax-search'];

/* ---------------------------------------------------
   Authentication check
--------------------------------------------------- */
if (!in_array($page, $publicPages) && !isLoggedIn()) {
    header("Location: ?page=login");
    exit;
}

// Validate active session
if (isLoggedIn()) {
    validateSession();
}

/* ---------------------------------------------------
   Load controller
--------------------------------------------------- */
if (!isset($controllers[$page])) {
    $page = 'index';
}

$controller = APP_PATH . '/controllers/' . $controllers[$page] . '.php';

if (file_exists($controller)) {
    require_once $controller;
} else {
    http_response_code(404);
    echo "<h1>404 Not Found</h1>";
    echo "<p>The requested page '" . htmlspecialchars($page) . "' could not be found.</p>";
    // Only show path in development mode
    if (getenv('ENVIRONMENT') === 'development') {
        echo "<p><strong>Debug Path:</strong> " . htmlspecialchars($controller) . "</p>";
    }
    exit;
}
