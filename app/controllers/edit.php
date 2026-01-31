<?php
/**
 * Edit Student Controller - MVC Controller
 * Handles student updates
 */

require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../models/StudentModel.php';
require_once __DIR__ . '/../../includes/BladeEngine.php';

// Initialize model
$studentModel = new StudentModel($pdo);

$id = $_GET['id'] ?? null;
$student = null;
$errors = [];

if (!$id || !is_numeric($id)) {
    header("Location: index.php?error=" . urlencode("Invalid student ID"));
    exit;
}

try {
    // Use model to fetch student
    $student = $studentModel->getById((int)$id);
    
    if (!$student) {
        header("Location: index.php?error=" . urlencode("Student not found"));
        exit;
    }
} catch (Exception $e) {
    header("Location: index.php?error=" . urlencode("Error loading student"));
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ✅ CSRF Token Validation (CRITICAL SECURITY CHECK)
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!validateCSRFToken($csrf_token)) {
        $errors[] = "Security token validation failed. Please try again.";
    }
    
    // Validate input (business logic)
    if (empty($errors)) {
        $errors = validateStudentData($_POST);
    }
    
    if (empty($errors)) {
        try {
            // Prepare and sanitize data
            $studentData = prepareStudentData($_POST);
            
            // Use model to update student
            $result = $studentModel->update((int)$id, $studentData);
            
            if ($result) {
                header("Location: ?page=index&success=" . urlencode($studentData['name'] . " updated successfully"));
                exit;
            }
        } catch (Exception $e) {
            $errors[] = getErrorMessage($e);
        }
    }
}

// Render the view
echo $blade->render('edit', [
    'student' => $student,
    'errors' => $errors
]);
?>
