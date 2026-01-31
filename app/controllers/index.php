<?php
/**
 * Dashboard Controller - MVC Controller
 * Handles student listing and display
 */

require_once CONFIG_PATH . '/db.php';
require_once INCLUDES_PATH . '/functions.php';
require_once APP_PATH . '/models/StudentModel.php';

// Initialize model
$studentModel = new StudentModel($pdo);

// Fetch all students from model
try {
    $students = $studentModel->getAll();
} catch (Exception $e) {
    $students = [];
    $error = $e->getMessage();
}

$success = '';
$error = $error ?? '';

// Handle success/error messages from URL
if (isset($_GET['success'])) {
    $success = sanitize($_GET['success']);
}
if (isset($_GET['error'])) {
    $error = sanitize($_GET['error']);
}

// Render the view
echo $blade->render('index', [
    'students' => $students,
    'success' => $success,
    'error' => $error
]);
?>
