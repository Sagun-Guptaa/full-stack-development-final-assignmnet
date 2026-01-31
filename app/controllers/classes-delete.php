<?php
/**
 * Classes Delete Controller
 * Handles class deletion
 */

require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../models/ClassModel.php';

$classModel = new ClassModel($pdo);
$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: ?page=classes-index&error=" . urlencode("Invalid class ID"));
    exit;
}

try {
    $class = $classModel->getById((int)$id);
    
    if ($class) {
        $className = $class['name'];
        if ($classModel->delete((int)$id)) {
            header("Location: ?page=classes-index&success=" . urlencode($className . " class has been deleted successfully"));
            exit;
        } else {
            header("Location: ?page=classes-index&error=" . urlencode("Failed to delete class"));
            exit;
        }
    } else {
        header("Location: ?page=classes-index&error=" . urlencode("Class not found"));
        exit;
    }
} catch (Exception $e) {
    header("Location: ?page=classes-index&error=" . urlencode("Error deleting class"));
    exit;
}
?>
