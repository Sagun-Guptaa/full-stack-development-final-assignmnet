<?php
/**
 * Security Headers Configuration
 * Protects against various web-based attacks
 */

// Prevent MIME type sniffing (prevent arbitrary file execution)
header('X-Content-Type-Options: nosniff');

// Prevent clickjacking attacks (X-Frame-Options)
header('X-Frame-Options: DENY');

// Enable XSS filter in older browsers
header('X-XSS-Protection: 1; mode=block');

// Enforce HTTPS only (uncomment when using HTTPS in production)
// header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');

// Content Security Policy (restrictive for security)
// Adjust as needed for your application resources
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data: https:; font-src 'self'; connect-src 'self';");

// Referrer Policy (control what referrer info is sent)
header('Referrer-Policy: strict-origin-when-cross-origin');

// Disable client-side caching for sensitive pages
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

// Feature Policy (restrict browser features)
header("Permissions-Policy: geolocation=(), microphone=(), camera=()");
?>
