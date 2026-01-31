<?php
/**
 * Attendance Edit Controller
 * Handles attendance record updates
 */

require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../models/AttendanceModel.php';
require __DIR__ . '/../models/StudentModel.php';
require_once __DIR__ . '/../../includes/BladeEngine.php';

$attendanceModel = new AttendanceModel($pdo);
$studentModel = new StudentModel($pdo);

$attendance = null;
$errors = [];
$students = [];

$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: ?page=attendance-index&error=" . urlencode("Invalid attendance ID"));
    exit;
}

try {
    $attendance = $attendanceModel->getById((int)$id);
    $students = $studentModel->getAll();
    
    if (!$attendance) {
        header("Location: ?page=attendance-index&error=" . urlencode("Attendance record not found"));
        exit;
    }
} catch (Exception $e) {
    header("Location: ?page=attendance-index&error=" . urlencode("Error loading attendance"));
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(sanitize($_POST['attendance_date'] ?? ''))) {
        $errors[] = "Attendance date is required";
    }
    
    if (empty($errors)) {
        try {
            $data = [
                'student_id' => (int)$_POST['student_id'],
                'attendance_date' => sanitize($_POST['attendance_date']),
                'status' => sanitize($_POST['status'] ?? 'present'),
                'remarks' => sanitize($_POST['remarks'] ?? '')
            ];
            
            if ($attendanceModel->update((int)$id, $data)) {
                header("Location: ?page=attendance-index&success=" . urlencode("Attendance updated successfully"));
                exit;
            }
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }
}

echo $blade->render('attendance/edit', [
    'attendance' => $attendance,
    'errors' => $errors,
    'students' => $students
]);
?>
