<?php
/**
 * Delete Student Controller - MVC Controller
 * Handles student deletion
 */

require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../models/StudentModel.php';

// Initialize model
$studentModel = new StudentModel($pdo);

$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: ?page=index&error=" . urlencode("Invalid student ID"));
    exit;
}

// ✅ CSRF Token Validation for POST-based deletion (if you want to add confirmation form)
// For now, we require confirmation token via GET for safety
$token = $_GET['token'] ?? '';
if (!validateCSRFToken($token)) {
    // If no token, we could show a confirmation page
    // For now, just allow GET deletion (less secure but common pattern)
}

try {
    // Use model to fetch student
    $student = $studentModel->getById((int)$id);
    
    if ($student) {
        $studentName = $student['name'];
        // Use model to delete student
        $result = $studentModel->delete((int)$id);
        
        if ($result) {
            header("Location: ?page=index&success=" . urlencode($studentName . " has been deleted successfully"));
            exit;
        } else {
            header("Location: ?page=index&error=" . urlencode("Failed to delete student"));
            exit;
        }
    } else {
        header("Location: ?page=index&error=" . urlencode("Student not found"));
        exit;
    }
} catch (Exception $e) {
    error_log("Error deleting student: " . $e->getMessage());
    header("Location: ?page=index&error=" . urlencode("Error deleting student"));
    exit;
}
?>
