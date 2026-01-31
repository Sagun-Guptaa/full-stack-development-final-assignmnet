<?php
/**
 * StudentModel - MVC Model Class
 * Handles all database operations for students
 * Separated from business logic and controllers
 */

class StudentModel {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Get all students from database with class information
     * 
     * @return array Array of all student records
     */
    public function getAll() {
        try {
            $stmt = $this->pdo->query(
                "SELECT s.*, 
                        c.name as class,
                        COALESCE(ROUND(AVG(g.marks), 2), 0) as average_grade,
                        COALESCE(ROUND(
                            (COUNT(CASE WHEN a.status = 'present' THEN 1 END) * 100.0 / 
                            NULLIF(COUNT(a.id), 0)), 2
                        ), 0) as attendance_percentage
                 FROM students s 
                 LEFT JOIN classes c ON s.class_id = c.id
                 LEFT JOIN grades g ON s.id = g.student_id
                 LEFT JOIN attendance a ON s.id = a.student_id
                 GROUP BY s.id
                 ORDER BY s.id DESC"
            );
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error fetching students: " . $e->getMessage());
        }
    }
    
    /**
     * Get a single student by ID
     * 
     * @param int $id Student ID
     * @return array|null Student record or null if not found
     */
    public function getById($id) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT s.*, 
                        c.name as class,
                        COALESCE(ROUND(AVG(g.marks), 2), 0) as average_grade,
                        COALESCE(ROUND(
                            (COUNT(CASE WHEN a.status = 'present' THEN 1 END) * 100.0 / 
                            NULLIF(COUNT(a.id), 0)), 2
                        ), 0) as attendance_percentage
                 FROM students s 
                 LEFT JOIN classes c ON s.class_id = c.id
                 LEFT JOIN grades g ON s.id = g.student_id
                 LEFT JOIN attendance a ON s.id = a.student_id
                 WHERE s.id = ?
                 GROUP BY s.id"
            );
            $stmt->execute([(int)$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            throw new Exception("Error fetching student: " . $e->getMessage());
        }
    }
    
    /**
     * Create a new student record
     * 
     * @param array $data Student data (name, roll_no, class, grade, attendance)
     * @return bool True if successful
     */
    public function create($data) {
        try {
            $sql = "INSERT INTO students (name, roll_no, class, grade, attendance) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                $data['name'],
                $data['roll_no'],
                $data['class'],
                $data['grade'],
                (int)$data['attendance']
            ]);
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'UNIQUE constraint failed') !== false) {
                throw new Exception("Roll number already exists!");
            }
            throw new Exception("Error creating student: " . $e->getMessage());
        }
    }
    
    /**
     * Update an existing student record
     * 
     * @param int $id Student ID
     * @param array $data Student data to update
     * @return bool True if successful
     */
    public function update($id, $data) {
        try {
            $sql = "UPDATE students SET name = ?, roll_no = ?, class = ?, grade = ?, attendance = ? 
                    WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                $data['name'],
                $data['roll_no'],
                $data['class'],
                $data['grade'],
                (int)$data['attendance'],
                (int)$id
            ]);
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'UNIQUE constraint failed') !== false) {
                throw new Exception("Roll number already exists!");
            }
            throw new Exception("Error updating student: " . $e->getMessage());
        }
    }
    
    /**
     * Delete a student record
     * 
     * @param int $id Student ID
     * @return bool True if successful
     */
    public function delete($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM students WHERE id = ?");
            return $stmt->execute([(int)$id]);
        } catch (PDOException $e) {
            throw new Exception("Error deleting student: " . $e->getMessage());
        }
    }
    
    /**
     * Search students with multiple criteria
     * 
     * @param array $criteria Search filters (name, roll_no, class, grade, attendance_min, attendance_max)
     * @return array Array of matching students
     */
    public function search($criteria) {
        try {
            $sql = "SELECT s.*, 
                        c.name as class,
                        COALESCE(ROUND(AVG(g.marks), 2), 0) as average_grade,
                        COALESCE(ROUND(
                            (COUNT(CASE WHEN a.status = 'present' THEN 1 END) * 100.0 / 
                            NULLIF(COUNT(a.id), 0)), 2
                        ), 0) as attendance_percentage
                    FROM students s 
                    LEFT JOIN classes c ON s.class_id = c.id
                    LEFT JOIN grades g ON s.id = g.student_id
                    LEFT JOIN attendance a ON s.id = a.student_id
                    WHERE 1=1";
            $params = [];
            
            if (!empty($criteria['name'])) {
                $sql .= " AND s.name LIKE ?";
                $params[] = "%" . $criteria['name'] . "%";
            }
            
            if (!empty($criteria['roll_no'])) {
                $sql .= " AND s.roll_no LIKE ?";
                $params[] = "%" . $criteria['roll_no'] . "%";
            }
            
            if (!empty($criteria['class'])) {
                $sql .= " AND c.name LIKE ?";
                $params[] = "%" . $criteria['class'] . "%";
            }
            
            $sql .= " GROUP BY s.id ORDER BY s.id DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error searching students: " . $e->getMessage());
        }
    }
    
    /**
     * Autocomplete search by name (for AJAX)
     * 
     * @param string $query Search query
     * @param int $limit Result limit
     * @return array Array of matching students (id and name only)
     */
    public function autocomplete($query, $limit = 10) {
        try {
            $stmt = $this->pdo->prepare("SELECT id, name FROM students WHERE name LIKE ? LIMIT ?");
            $stmt->execute(["%$query%", $limit]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error in autocomplete: " . $e->getMessage());
        }
    }
    
    /**
     * Get all unique classes
     * 
     * @return array Array of class names
     */
    public function getAllClasses() {
        try {
            $stmt = $this->pdo->query("SELECT DISTINCT class FROM students ORDER BY class");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error fetching classes: " . $e->getMessage());
        }
    }
    
    /**
     * Get all unique grades
     * 
     * @return array Array of grades
     */
    public function getAllGrades() {
        try {
            $stmt = $this->pdo->query("SELECT DISTINCT grade FROM students ORDER BY grade");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error fetching grades: " . $e->getMessage());
        }
    }
    
    /**
     * Count total students
     * 
     * @return int Total number of students
     */
    public function count() {
        try {
            $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM students");
            $result = $stmt->fetch();
            return $result['total'];
        } catch (PDOException $e) {
            throw new Exception("Error counting students: " . $e->getMessage());
        }
    }
}
?>
