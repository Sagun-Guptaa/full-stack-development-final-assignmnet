<?php
/**
 * Attendance Delete Controller
 * Handles attendance record deletion
 */

require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../includes/functions.php';
require __DIR__ . '/../models/AttendanceModel.php';

$attendanceModel = new AttendanceModel($pdo);
$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: ?page=attendance-index&error=" . urlencode("Invalid attendance ID"));
    exit;
}

try {
    $attendance = $attendanceModel->getById((int)$id);
    
    if ($attendance) {
        if ($attendanceModel->delete((int)$id)) {
            header("Location: ?page=attendance-index&success=" . urlencode("Attendance record has been deleted successfully"));
            exit;
        } else {
            header("Location: ?page=attendance-index&error=" . urlencode("Failed to delete attendance"));
            exit;
        }
    } else {
        header("Location: ?page=attendance-index&error=" . urlencode("Attendance record not found"));
        exit;
    }
} catch (Exception $e) {
    header("Location: ?page=attendance-index&error=" . urlencode("Error deleting attendance"));
    exit;
}
?>
