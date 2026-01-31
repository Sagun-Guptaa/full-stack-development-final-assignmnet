<?php
/**
 * Grades Index Controller
 * Displays all grades
 */

require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../models/GradeModel.php';
require __DIR__ . '/../models/StudentModel.php';
require_once __DIR__ . '/../../includes/BladeEngine.php';

$gradeModel = new GradeModel($pdo);
$studentModel = new StudentModel($pdo);

try {
    $grades = $gradeModel->getAll();
    $students = $studentModel->getAll();
} catch (Exception $e) {
    $grades = [];
    $students = [];
    $error = $e->getMessage();
}

$success = sanitize($_GET['success'] ?? '');
$error = $error ?? sanitize($_GET['error'] ?? '');

echo $blade->render('grades/index', [
    'grades' => $grades,
    'students' => $students,
    'success' => $success,
    'error' => $error
]);
?>
