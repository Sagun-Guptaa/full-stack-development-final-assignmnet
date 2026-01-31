<?php
/**
 * Classes Index Controller
 * Displays all classes
 */

require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../../includes/BladeEngine.php';

$classModel = new ClassModel($pdo);

try {
    $classes = $classModel->getAll();
} catch (Exception $e) {
    $classes = [];
    $error = $e->getMessage();
}

$success = sanitize($_GET['success'] ?? '');
$error = $error ?? sanitize($_GET['error'] ?? '');

echo $blade->render('classes/index', [
    'classes' => $classes,
    'success' => $success,
    'error' => $error
]);
?>
