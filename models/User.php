<?php
/**
 * Modelo para manejo de usuarios
 */

class User {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    public function findByUsername($username) {
        $sql = "SELECT * FROM users WHERE username = :username LIMIT 1";
        $stmt = $this->db->query($sql, ['username' => $username]);
        return $stmt->fetch();
    }
    
    public function findByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->db->query($sql, ['email' => $email]);
        return $stmt->fetch();
    }
    
    public function findById($id) {
        $sql = "SELECT id, username, email, created_at FROM users WHERE id = :id LIMIT 1";
        $stmt = $this->db->query($sql, ['id' => $id]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $sql = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
        $this->db->query($sql, $data);
        return $this->db->lastInsertId();
    }
    
    public function updatePassword($userId, $hashedPassword) {
        $sql = "UPDATE users SET password = :password, updated_at = CURRENT_TIMESTAMP WHERE id = :id";
        $this->db->query($sql, ['password' => $hashedPassword, 'id' => $userId]);
        return true;
    }
    
    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    public function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT);
    }
}