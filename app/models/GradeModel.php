<?php
/**
 * GradeModel - MVC Model Class
 * Handles all database operations for grades
 */

class GradeModel {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Get all grades from database
     */
    public function getAll() {
        try {
            $stmt = $this->pdo->query("SELECT g.*, s.name, s.roll_no FROM grades g 
                                       JOIN students s ON g.student_id = s.id 
                                       ORDER BY g.exam_date DESC, s.name ASC");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error fetching grades: " . $e->getMessage());
        }
    }
    
    /**
     * Get a single grade by ID
     */
    public function getById($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT g.*, s.name, s.roll_no FROM grades g 
                                         JOIN students s ON g.student_id = s.id 
                                         WHERE g.id = ?");
            $stmt->execute([(int)$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            throw new Exception("Error fetching grade: " . $e->getMessage());
        }
    }
    
    /**
     * Get grades for a specific student
     */
    public function getByStudentId($studentId) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM grades WHERE student_id = ? ORDER BY exam_date DESC");
            $stmt->execute([(int)$studentId]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error fetching student grades: " . $e->getMessage());
        }
    }
    
    /**
     * Create a new grade record
     */
    public function create($data) {
        try {
            // Auto-calculate grade from marks
            $grade = $this->calculateGrade((int)$data['marks']);
            
            $sql = "INSERT INTO grades (student_id, subject, marks, grade, exam_date) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                (int)$data['student_id'],
                $data['subject'],
                (int)$data['marks'],
                $grade,
                $data['exam_date'] ?? date('Y-m-d')
            ]);
        } catch (PDOException $e) {
            throw new Exception("Error creating grade: " . $e->getMessage());
        }
    }
    
    /**
     * Update an existing grade record
     */
    public function update($id, $data) {
        try {
            // Auto-calculate grade from marks
            $grade = $this->calculateGrade((int)$data['marks']);
            
            $sql = "UPDATE grades SET student_id = ?, subject = ?, marks = ?, grade = ?, exam_date = ? 
                    WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                (int)$data['student_id'],
                $data['subject'],
                (int)$data['marks'],
                $grade,
                $data['exam_date'] ?? date('Y-m-d'),
                (int)$id
            ]);
        } catch (PDOException $e) {
            throw new Exception("Error updating grade: " . $e->getMessage());
        }
    }
    
    /**
     * Delete a grade record
     */
    public function delete($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM grades WHERE id = ?");
            return $stmt->execute([(int)$id]);
        } catch (PDOException $e) {
            throw new Exception("Error deleting grade: " . $e->getMessage());
        }
    }
    
    /**
     * Calculate grade letter from marks
     */
    private function calculateGrade($marks) {
        if ($marks >= 90) return 'A';
        if ($marks >= 80) return 'B';
        if ($marks >= 70) return 'C';
        if ($marks >= 60) return 'D';
        return 'F';
    }
    
    /**
     * Get average marks for a student
     */
    public function getStudentAverage($studentId) {
        try {
            $stmt = $this->pdo->prepare("SELECT AVG(marks) as average FROM grades WHERE student_id = ?");
            $stmt->execute([(int)$studentId]);
            $result = $stmt->fetch();
            return $result['average'] ?? 0;
        } catch (PDOException $e) {
            throw new Exception("Error calculating average: " . $e->getMessage());
        }
    }
}
?>
