<?php
/**
 * Utility Helper Functions - MVC Helper Layer
 * Pure business logic and data validation
 * Database operations moved to StudentModel
 */

/**
 * Escape output to prevent XSS attacks
 */
function escape($data) {
    if ($data === null || $data === '') {
        return '';
    }
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitize input data
 */
function sanitize($data) {
    return trim(strip_tags($data));
}

/**
 * Validate student data
 * Pure validation - no database calls
 */
function validateStudentData($data) {
    $errors = [];
    
    if (empty(sanitize($data['name'] ?? ''))) {
        $errors[] = "Name is required";
    }
    
    if (empty(sanitize($data['roll_no'] ?? ''))) {
        $errors[] = "Roll Number is required";
    }
    
    if (empty(sanitize($data['class'] ?? ''))) {
        $errors[] = "Class is required";
    }
    
    if (empty(sanitize($data['grade'] ?? ''))) {
        $errors[] = "Grade is required";
    }
    
    $attendance = (int)($data['attendance'] ?? 0);
    if ($attendance < 0 || $attendance > 100) {
        $errors[] = "Attendance must be between 0 and 100";
    }
    
    return $errors;
}

/**
 * Prepare student data for storage
 * Sanitizes all input data
 */
function prepareStudentData($data) {
    return [
        'name' => sanitize($data['name'] ?? ''),
        'roll_no' => sanitize($data['roll_no'] ?? ''),
        'class' => sanitize($data['class'] ?? ''),
        'grade' => sanitize($data['grade'] ?? ''),
        'attendance' => (int)($data['attendance'] ?? 0)
    ];
}

/**
 * Handle validation errors with user-friendly messages
 */
function getErrorMessage($exception) {
    $message = $exception->getMessage();
    
    if (strpos($message, 'Roll number already exists') !== false) {
        return "This roll number is already in use. Please use a different one.";
    }
    
    if (strpos($message, 'UNIQUE constraint') !== false) {
        return "Duplicate entry detected. Please check your input.";
    }
    
    return "An error occurred. Please try again.";
}

/**
 * Generate correct URL for any environment
 * Works with subdirectories and root deployment
 */
function url($page = 'index') {
    $base = defined('BASE_URL') ? BASE_URL : dirname($_SERVER['SCRIPT_NAME']);
    if ($base === '/' || $base === '\\' || empty($base)) {
        $base = '';
    }
    return $base . '/?page=' . urlencode($page);
}

/**
 * Perform a redirect using the correct URL structure
 */
function redirect($page) {
    header("Location: " . url($page));
    exit;
}
?>
