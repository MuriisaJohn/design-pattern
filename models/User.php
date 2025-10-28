<?php
require_once __DIR__ . '/../interfaces/IUser.php';
require_once __DIR__ . '/../config/Database.php';

class User implements IUser {
    private $username;
    private $password;
    private $db;
    
    public function __construct(string $username = '', string $password = '') {
        $this->username = $username;
        $this->password = $password;
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getUsername(): string {
        return $this->username;
    }
    
    public function getPassword(): string {
        return $this->password;
    }
    
    public function setUsername(string $username): void {
        $this->username = $username;
    }
    
    public function setPassword(string $password): void {
        $this->password = $password;
    }
    
    public function save(): bool {
        if (empty($this->username) || empty($this->password)) {
            return false;
        }
        
        try {
            // Check if username already exists
            $stmt = $this->db->prepare("SELECT username FROM users WHERE username = ?");
            $stmt->execute([$this->username]);
            
            if ($stmt->rowCount() > 0) {
                return false; // Username already exists
            }
            
            // Hash password before saving
            $hashedPassword = password_hash($this->password, PASSWORD_DEFAULT);
            
            // Insert new user
            $stmt = $this->db->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            return $stmt->execute([$this->username, $hashedPassword]);
            
        } catch(PDOException $e) {
            error_log("Error saving user: " . $e->getMessage());
            return false;
        }
    }
    
    public function authenticate(string $password): bool {
        try {
            $stmt = $this->db->prepare("SELECT password FROM users WHERE username = ?");
            $stmt->execute([$this->username]);
            
            if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                return password_verify($password, $row['password']);
            }
            
            return false;
        } catch(PDOException $e) {
            error_log("Error authenticating user: " . $e->getMessage());
            return false;
        }
    }
}
?>