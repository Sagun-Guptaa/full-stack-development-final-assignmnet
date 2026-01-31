<?php
/**
 * Grades Delete Controller
 * Handles grade deletion
 */

require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../models/GradeModel.php';

$gradeModel = new GradeModel($pdo);
$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: ?page=grades-index&error=" . urlencode("Invalid grade ID"));
    exit;
}

try {
    $grade = $gradeModel->getById((int)$id);
    
    if ($grade) {
        if ($gradeModel->delete((int)$id)) {
            header("Location: ?page=grades-index&success=" . urlencode("Grade has been deleted successfully"));
            exit;
        } else {
            header("Location: ?page=grades-index&error=" . urlencode("Failed to delete grade"));
            exit;
        }
    } else {
        header("Location: ?page=grades-index&error=" . urlencode("Grade not found"));
        exit;
    }
} catch (Exception $e) {
    header("Location: ?page=grades-index&error=" . urlencode("Error deleting grade"));
    exit;
}
?>
