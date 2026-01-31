<?php
/**
 * Classes Edit Controller
 * Handles class updates
 */

require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../../includes/BladeEngine.php';

$classModel = new ClassModel($pdo);
$class = null;
$errors = [];

$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: ?page=classes-index&error=" . urlencode("Invalid class ID"));
    exit;
}

try {
    $class = $classModel->getById((int)$id);
    if (!$class) {
        header("Location: ?page=classes-index&error=" . urlencode("Class not found"));
        exit;
    }
} catch (Exception $e) {
    header("Location: ?page=classes-index&error=" . urlencode("Error loading class"));
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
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
            
            if ($classModel->update((int)$id, $data)) {
                header("Location: ?page=classes-index&success=" . urlencode($data['name'] . " class updated successfully"));
                exit;
            }
        } catch (Exception $e) {
            $errors[] = getErrorMessage($e);
        }
    }
}

echo $blade->render('classes/edit', [
    'class' => $class,
    'errors' => $errors
]);
?>
