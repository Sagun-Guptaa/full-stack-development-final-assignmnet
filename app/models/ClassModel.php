<?php
/**
 * ClassModel - MVC Model Class
 * Handles all database operations for classes
 */

class ClassModel {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Get all classes from database
     */
    public function getAll() {
        try {
            $stmt = $this->pdo->query("SELECT * FROM classes ORDER BY name ASC");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error fetching classes: " . $e->getMessage());
        }
    }
    
    /**
     * Get a single class by ID
     */
    public function getById($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM classes WHERE id = ?");
            $stmt->execute([(int)$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            throw new Exception("Error fetching class: " . $e->getMessage());
        }
    }
    
    /**
     * Create a new class record
     */
    public function create($data) {
        try {
            $sql = "INSERT INTO classes (name, teacher, room_number, capacity) 
                    VALUES (?, ?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                $data['name'],
                $data['teacher'] ?? null,
                $data['room_number'] ?? null,
                (int)($data['capacity'] ?? 0)
            ]);
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'UNIQUE constraint failed') !== false) {
                throw new Exception("Class name already exists!");
            }
            throw new Exception("Error creating class: " . $e->getMessage());
        }
    }
    
    /**
     * Update an existing class record
     */
    public function update($id, $data) {
        try {
            $sql = "UPDATE classes SET name = ?, teacher = ?, room_number = ?, capacity = ? 
                    WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                $data['name'],
                $data['teacher'] ?? null,
                $data['room_number'] ?? null,
                (int)($data['capacity'] ?? 0),
                (int)$id
            ]);
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'UNIQUE constraint failed') !== false) {
                throw new Exception("Class name already exists!");
            }
            throw new Exception("Error updating class: " . $e->getMessage());
        }
    }
    
    /**
     * Delete a class record
     */
    public function delete($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM classes WHERE id = ?");
            return $stmt->execute([(int)$id]);
        } catch (PDOException $e) {
            throw new Exception("Error deleting class: " . $e->getMessage());
        }
    }
    
    /**
     * Get students in a class
     */
    public function getStudents($classId) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM students WHERE class_id = ? ORDER BY name");
            $stmt->execute([(int)$classId]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error fetching students: " . $e->getMessage());
        }
    }
    
    /**
     * Count students in a class
     */
    public function countStudents($classId) {
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM students WHERE class_id = ?");
            $stmt->execute([(int)$classId]);
            $result = $stmt->fetch();
            return $result['total'];
        } catch (PDOException $e) {
            throw new Exception("Error counting students: " . $e->getMessage());
        }
    }
}
?>
