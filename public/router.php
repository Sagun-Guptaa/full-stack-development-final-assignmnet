<?php
/**
 * Router for PHP Built-in Server
 * This file helps route requests properly during development
 */

// Get the requested URI
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$documentRoot = __DIR__;

// Remove leading slash for file path check
$filePath = ltrim($requestUri, '/');

// If the request is for a file that exists (css, js, images, etc), serve it directly
if ($filePath !== '' && file_exists($documentRoot . '/' . $filePath)) {
    return false;
}

// If it's the root or any page request, route to index.php
// Extract the page name from the URL path
$pathParts = explode('/', trim($requestUri, '/'));
$lastPart = end($pathParts);
$_GET['page'] = !empty($lastPart) ? str_replace('.php', '', $lastPart) : 'index';

require_once 'index.php';
