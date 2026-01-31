<?php
/**
 * Session Helper Functions
 * Manages user authentication and authorization
 */

/**
 * Start session if not already started
 */
function startSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Check if user is logged in
 * 
 * @return bool
 */
function isLoggedIn() {
    startSession();
    return isset($_SESSION['user_id']);
}

/**
 * Require user to be logged in
 * Redirects to login if not authenticated
 */
function requireLogin() {
    startSession();
    
    if (!isLoggedIn()) {
        header("Location: /index.php?page=login");
        exit;
    }
}

/**
 * Get current logged in user
 * 
 * @return array|null
 */
function getCurrentUser() {
    startSession();
    
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'full_name' => $_SESSION['full_name'],
        'role' => $_SESSION['role'],
        'email' => $_SESSION['email']
    ];
}

/**
 * Check if user has a specific role
 * 
 * @param string $role
 * @return bool
 */
function hasRole($role) {
    startSession();
    
    return isLoggedIn() && $_SESSION['role'] === $role;
}

/**
 * Check if user is admin
 * 
 * @return bool
 */
function isAdmin() {
    return hasRole('admin');
}

/**
 * Get user's full name
 * 
 * @return string|null
 */
function getUserFullName() {
    startSession();
    
    return $_SESSION['full_name'] ?? null;
}

/**
 * Get user's username
 * 
 * @return string|null
 */
function getUsername() {
    startSession();
    
    return $_SESSION['username'] ?? null;
}

/**
 * Get user's role
 * 
 * @return string|null
 */
function getUserRole() {
    startSession();
    
    return $_SESSION['role'] ?? null;
}

/**
 * Generate or retrieve CSRF token
 * 
 * @return string CSRF token
 */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate CSRF token from POST request
 * 
 * @param string $token
 * @return bool
 */
function validateCSRFToken($token) {
    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

/**
 * Validate session for timeout and security checks
 * Call this on every authenticated request
 */
function validateSession() {
    startSession();
    
    if (!isLoggedIn()) {
        return true; // Not logged in, skip validation
    }
    
    // Session timeout (30 minutes = 1800 seconds)
    $SESSION_TIMEOUT = 1800;
    
    // Check if session has expired
    if (isset($_SESSION['last_activity'])) {
        if (time() - $_SESSION['last_activity'] > $SESSION_TIMEOUT) {
            session_destroy();
            $_SESSION = [];
            header("Location: /index.php?page=login&message=Session expired due to inactivity");
            exit;
        }
    }
    
    // Update last activity timestamp
    $_SESSION['last_activity'] = time();
    
    // Validate IP address hasn't changed (basic session hijacking check)
    if (isset($_SESSION['ip'])) {
        if ($_SESSION['ip'] !== $_SERVER['REMOTE_ADDR']) {
            session_destroy();
            $_SESSION = [];
            header("Location: /index.php?page=login&message=Session validation failed");
            exit;
        }
    }
    
    return true;
}

/**
 * Logout user
 */
function logoutUser() {
    startSession();
    
    session_destroy();
    $_SESSION = [];
    
    header("Location: /index.php?page=login&message=Logged out successfully");
    exit;
}
