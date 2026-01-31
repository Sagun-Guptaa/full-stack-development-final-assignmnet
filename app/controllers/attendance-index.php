<?php
/**
 * Attendance Index Controller
 * Displays all attendance records
 */

require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../models/AttendanceModel.php';
require __DIR__ . '/../models/StudentModel.php';
require_once __DIR__ . '/../../includes/BladeEngine.php';

$attendanceModel = new AttendanceModel($pdo);
$studentModel = new StudentModel($pdo);

try {
    $attendance = $attendanceModel->getAll();
    $students = $studentModel->getAll();
} catch (Exception $e) {
    $attendance = [];
    $students = [];
    $error = $e->getMessage();
}

$success = sanitize($_GET['success'] ?? '');
$error = $error ?? sanitize($_GET['error'] ?? '');

echo $blade->render('attendance/index', [
    'attendance' => $attendance,
    'students' => $students,
    'success' => $success,
    'error' => $error
]);
?>
