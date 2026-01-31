<?php
/**
 * Grades Edit Controller
 * Handles grade updates
 */

require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../models/GradeModel.php';
require __DIR__ . '/../models/StudentModel.php';
require_once __DIR__ . '/../../includes/BladeEngine.php';

$gradeModel = new GradeModel($pdo);
$studentModel = new StudentModel($pdo);

$grade = null;
$errors = [];
$students = [];

$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: ?page=grades-index&error=" . urlencode("Invalid grade ID"));
    exit;
}

try {
    $grade = $gradeModel->getById((int)$id);
    $students = $studentModel->getAll();
    
    if (!$grade) {
        header("Location: ?page=grades-index&error=" . urlencode("Grade not found"));
        exit;
    }
} catch (Exception $e) {
    header("Location: ?page=grades-index&error=" . urlencode("Error loading grade"));
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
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
                'exam_date' => sanitize($_POST['exam_date'])
            ];
            
            if ($gradeModel->update((int)$id, $data)) {
                header("Location: ?page=grades-index&success=" . urlencode("Grade updated successfully"));
                exit;
            }
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }
}

echo $blade->render('grades/edit', [
    'grade' => $grade,
    'errors' => $errors,
    'students' => $students
]);
?>
