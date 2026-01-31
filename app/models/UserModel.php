<?php
/**
 * UserModel - User Authentication Model
 * Handles user login and authentication
 */

class UserModel {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Get user by username
     */
    public function getByUsername($username) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ? AND is_active = 1");
            $stmt->execute([$username]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            throw new Exception("Error fetching user: " . $e->getMessage());
        }
    }
    
    /**
     * Verify password against hash
     */
    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    /**
     * Authenticate user
     */
    public function authenticate($username, $password) {
        try {
            $user = $this->getByUsername($username);
            
            if ($user && $this->verifyPassword($password, $user['password'])) {
                return $user;
            }
            
            return null;
        } catch (Exception $e) {
            throw new Exception("Authentication error: " . $e->getMessage());
        }
    }
    
    /**
     * Create a new user (registration)
     */
    public function create($data) {
        try {
            $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
            
            $sql = "INSERT INTO users (username, email, password, full_name, role) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                $data['username'],
                $data['email'],
                $hashedPassword,
                $data['full_name'] ?? '',
                $data['role'] ?? 'staff'
            ]);
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'UNIQUE constraint failed') !== false) {
                throw new Exception("Username or email already exists!");
            }
            throw new Exception("Error creating user: " . $e->getMessage());
        }
    }
    
    /**
     * Get user by ID
     */
    public function getById($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([(int)$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            throw new Exception("Error fetching user: " . $e->getMessage());
        }
    }
    
    /**
     * Update user profile
     */
    public function update($id, $data) {
        try {
            $sql = "UPDATE users SET full_name = ?, email = ? WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                $data['full_name'] ?? '',
                $data['email'],
                (int)$id
            ]);
        } catch (PDOException $e) {
            throw new Exception("Error updating user: " . $e->getMessage());
        }
    }
    
    /**
     * Change password
     */
    public function changePassword($id, $oldPassword, $newPassword) {
        try {
            $user = $this->getById($id);
            
            if (!$user) {
                throw new Exception("User not found");
            }
            
            if (!$this->verifyPassword($oldPassword, $user['password'])) {
                throw new Exception("Current password is incorrect");
            }
            
            $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
            $sql = "UPDATE users SET password = ? WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([$hashedPassword, (int)$id]);
        } catch (Exception $e) {
            throw $e;
        }
    }
}
?>
