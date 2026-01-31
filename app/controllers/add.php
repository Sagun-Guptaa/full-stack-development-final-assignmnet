<?php
/**
 * Add Student Controller - MVC Controller
 * Handles student creation
 */

require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../models/StudentModel.php';
require_once __DIR__ . '/../../includes/BladeEngine.php';

// Initialize model
$studentModel = new StudentModel($pdo);

$errors = [];
$formData = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ✅ CSRF Token Validation (CRITICAL SECURITY CHECK)
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!validateCSRFToken($csrf_token)) {
        $errors[] = "Security token validation failed. Please try again.";
    }
    
    // Store form data for re-display if validation fails
    $formData = $_POST;
    
    // Validate input (business logic)
    if (empty($errors)) {
        $errors = validateStudentData($_POST);
    }
    
    if (empty($errors)) {
        try {
            // Prepare and sanitize data
            $studentData = prepareStudentData($_POST);
            
            // Use model to create student
            $result = $studentModel->create($studentData);
            
            if ($result) {
                header("Location: ?page=index&success=" . urlencode($studentData['name'] . " added successfully"));
                exit;
            }
        } catch (Exception $e) {
            $errors[] = getErrorMessage($e);
        }
    }
}

// Render the view
echo $blade->render('add', [
    'errors' => $errors,
    'formData' => $formData
]);
?>
