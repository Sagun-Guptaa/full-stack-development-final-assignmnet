<?php
/**
 * AttendanceModel - MVC Model Class
 * Handles all database operations for attendance
 */

class AttendanceModel {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Get all attendance records
     */
    public function getAll() {
        try {
            $stmt = $this->pdo->query("SELECT a.*, s.name, s.roll_no FROM attendance a 
                                       JOIN students s ON a.student_id = s.id 
                                       ORDER BY a.attendance_date DESC");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error fetching attendance: " . $e->getMessage());
        }
    }
    
    /**
     * Get a single attendance record by ID
     */
    public function getById($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT a.*, s.name, s.roll_no FROM attendance a 
                                         JOIN students s ON a.student_id = s.id 
                                         WHERE a.id = ?");
            $stmt->execute([(int)$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            throw new Exception("Error fetching attendance: " . $e->getMessage());
        }
    }
    
    /**
     * Get attendance for a specific student
     */
    public function getByStudentId($studentId) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM attendance WHERE student_id = ? ORDER BY attendance_date DESC");
            $stmt->execute([(int)$studentId]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error fetching student attendance: " . $e->getMessage());
        }
    }
    
    /**
     * Create a new attendance record
     */
    public function create($data) {
        try {
            $sql = "INSERT INTO attendance (student_id, attendance_date, status, remarks) 
                    VALUES (?, ?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                (int)$data['student_id'],
                $data['attendance_date'],
                $data['status'] ?? 'present',
                $data['remarks'] ?? null
            ]);
        } catch (PDOException $e) {
            throw new Exception("Error creating attendance: " . $e->getMessage());
        }
    }
    
    /**
     * Update an existing attendance record
     */
    public function update($id, $data) {
        try {
            $sql = "UPDATE attendance SET student_id = ?, attendance_date = ?, status = ?, remarks = ? 
                    WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                (int)$data['student_id'],
                $data['attendance_date'],
                $data['status'] ?? 'present',
                $data['remarks'] ?? null,
                (int)$id
            ]);
        } catch (PDOException $e) {
            throw new Exception("Error updating attendance: " . $e->getMessage());
        }
    }
    
    /**
     * Delete an attendance record
     */
    public function delete($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM attendance WHERE id = ?");
            return $stmt->execute([(int)$id]);
        } catch (PDOException $e) {
            throw new Exception("Error deleting attendance: " . $e->getMessage());
        }
    }
    
    /**
     * Get attendance percentage for a student
     */
    public function getAttendancePercentage($studentId) {
        try {
            $stmt = $this->pdo->prepare("SELECT 
                                        COUNT(*) as total,
                                        SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present
                                        FROM attendance WHERE student_id = ?");
            $stmt->execute([(int)$studentId]);
            $result = $stmt->fetch();
            
            if ($result['total'] == 0) return 0;
            return round(($result['present'] / $result['total']) * 100, 2);
        } catch (PDOException $e) {
            throw new Exception("Error calculating attendance: " . $e->getMessage());
        }
    }
    
    /**
     * Get attendance records for a date range
     */
    public function getByDateRange($startDate, $endDate) {
        try {
            $stmt = $this->pdo->prepare("SELECT a.*, s.name, s.roll_no FROM attendance a 
                                         JOIN students s ON a.student_id = s.id 
                                         WHERE a.attendance_date BETWEEN ? AND ? 
                                         ORDER BY a.attendance_date DESC, s.name ASC");
            $stmt->execute([$startDate, $endDate]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error fetching attendance: " . $e->getMessage());
        }
    }
}
?>
