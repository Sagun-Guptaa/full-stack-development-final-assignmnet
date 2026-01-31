<?php
/**
 * Root Entry Point - Complete Application Router
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
ini_set('log_errors', 1);

$headersFile = __DIR__ . '/config/headers.php';
if (file_exists($headersFile)) {
    require_once $headersFile;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE_PATH', __DIR__);
define('APP_PATH', BASE_PATH . '/app');
define('INCLUDES_PATH', BASE_PATH . '/includes');
define('CONFIG_PATH', BASE_PATH . '/config');
define('VIEWS_PATH', APP_PATH . '/views');
define('CACHE_PATH', BASE_PATH . '/cache');

$scriptPath = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
$scriptDir = dirname($scriptPath);
if ($scriptDir === '/' || $scriptDir === '\\' || $scriptDir === '.') {
    $scriptDir = '';
}
define('BASE_URL', $scriptDir);

require_once INCLUDES_PATH . '/session.php';
require_once INCLUDES_PATH . '/BladeEngine.php';

if (!is_dir(CACHE_PATH)) {
    mkdir(CACHE_PATH, 0775, true);
}

$blade = new BladeEngine(VIEWS_PATH, CACHE_PATH);

$page = $_GET['page'] ?? '';
$page = str_replace(['.php', '.html'], '', $page);
$page = preg_replace('/[^a-z\-]/', '', strtolower($page));

if (empty($page)) {
    $page = 'index';
}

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

$publicPages = ['login', 'logout', 'ajax-search'];

if (!in_array($page, $publicPages) && !isLoggedIn()) {
    header("Location: ?page=login");
    exit;
}

if (isLoggedIn()) {
    validateSession();
}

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
    if (getenv('ENVIRONMENT') === 'development') {
        echo "<p><strong>Debug Path:</strong> " . htmlspecialchars($controller) . "</p>";
    }
    exit;
}


