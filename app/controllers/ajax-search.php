<?php
/**
 * AJAX Search Controller - MVC Controller
 * Handles real-time autocomplete search
 */

require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../models/StudentModel.php';

header('Content-Type: application/json');

// Initialize model
$studentModel = new StudentModel($pdo);

$q = sanitize($_GET['q'] ?? '');

if (strlen($q) < 1) {
    echo json_encode([]);
    exit;
}

try {
    // Use model for autocomplete search
    $results = $studentModel->autocomplete($q, 10);
    echo json_encode($results);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Search failed']);
}
?>
