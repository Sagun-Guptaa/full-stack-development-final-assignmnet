<?php
/**
 * Advanced Search Controller - MVC Controller
 * Handles student search and filtering
 */

require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../models/StudentModel.php';
require_once __DIR__ . '/../../includes/BladeEngine.php';

// Initialize model
$studentModel = new StudentModel($pdo);

$searched = false;
$searchResults = [];

try {
    // Get unique classes and grades from model for filter dropdowns
    $classes = $studentModel->getAllClasses();
    $grades = $studentModel->getAllGrades();
} catch (Exception $e) {
    $classes = [];
    $grades = [];
}

// Check if search parameters are provided
if (!empty($_GET) && array_filter($_GET)) {
    $searched = true;
    try {
        // Use model to search with criteria
        $searchResults = $studentModel->search($_GET);
    } catch (Exception $e) {
        $searchResults = [];
        $error = $e->getMessage();
    }
}

// Render the view
echo $blade->render('search', [
    'searched' => $searched,
    'searchResults' => $searchResults,
    'classes' => $classes,
    'grades' => $grades
]);
?>
