<?php
/**
 * Grades Add Controller
 * Handles grade creation
 */

require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../models/GradeModel.php';
require __DIR__ . '/../models/StudentModel.php';
require_once __DIR__ . '/../../includes/BladeEngine.php';

$gradeModel = new GradeModel($pdo);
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
    if (empty(sanitize($_POST['subject'] ?? ''))) {
        $errors[] = "Subject is required";
    }
    if (empty(sanitize($_POST['marks'] ?? ''))) {
        $errors[] = "Marks are required";
    }
    
    $marks = (int)($_POST['marks'] ?? 0);
    if ($marks < 0 || $marks > 100) {
        $errors[] = "Marks must be between 0 and 100";
    }
    
    if (empty($errors)) {
        try {
            $data = [
                'student_id' => (int)$_POST['student_id'],
                'subject' => sanitize($_POST['subject']),
                'marks' => $marks,
                'exam_date' => sanitize($_POST['exam_date'] ?? date('Y-m-d'))
            ];
            
            if ($gradeModel->create($data)) {
                header("Location: ?page=grades-index&success=" . urlencode("Grade added successfully"));
                exit;
            }
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }
}

echo $blade->render('grades/add', [
    'errors' => $errors,
    'formData' => $formData,
    'students' => $students
]);
?>
