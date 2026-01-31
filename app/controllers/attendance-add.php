<?php
/**
 * Attendance Add Controller
 * Handles attendance record creation
 */

require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../models/AttendanceModel.php';
require __DIR__ . '/../models/StudentModel.php';
require_once __DIR__ . '/../../includes/BladeEngine.php';

$attendanceModel = new AttendanceModel($pdo);
$studentModel = new StudentModel($pdo);

$errors = [];
$formData = [];
$students = [];

try {
    $students = $studentModel->getAll();
} catch (Exception $e) {
    $errors[] = "Could not load students";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $formData = $_POST;
    
    if (empty(sanitize($_POST['student_id'] ?? ''))) {
        $errors[] = "Student is required";
    }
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
            
            if ($attendanceModel->create($data)) {
                header("Location: ?page=attendance-index&success=" . urlencode("Attendance recorded successfully"));
                exit;
            }
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }
}

echo $blade->render('attendance/add', [
    'errors' => $errors,
    'formData' => $formData,
    'students' => $students
]);
?>
