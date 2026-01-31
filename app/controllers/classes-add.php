<?php
/**
 * Classes Add Controller
 * Handles class creation
 */

require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../../includes/BladeEngine.php';

$classModel = new ClassModel($pdo);
$errors = [];
$formData = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $formData = $_POST;
    
    // Validate
    if (empty(sanitize($_POST['name'] ?? ''))) {
        $errors[] = "Class name is required";
    }
    
    if (empty($errors)) {
        try {
            $data = [
                'name' => sanitize($_POST['name']),
                'teacher' => sanitize($_POST['teacher'] ?? ''),
                'room_number' => sanitize($_POST['room_number'] ?? ''),
                'capacity' => (int)($_POST['capacity'] ?? 0)
            ];
            
            if ($classModel->create($data)) {
                header("Location: ?page=classes-index&success=" . urlencode($data['name'] . " class added successfully"));
                exit;
            }
        } catch (Exception $e) {
            $errors[] = getErrorMessage($e);
        }
    }
}

echo $blade->render('classes/add', [
    'errors' => $errors,
    'formData' => $formData
]);
?>
