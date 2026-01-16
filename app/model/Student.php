<?php

require __DIR__ . '/../core/Database.php';

class Student {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO students (name, email, password) 
            VALUES (:name, :email, :password)
        ");
        
        return $stmt->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':password' => password_hash($data['password'], PASSWORD_DEFAULT)
        ]);
    }
    
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM students WHERE email = :email");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }
    
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    public function authenticate($email, $password) {
        $student = $this->findByEmail($email);
        
        if ($student && password_verify($password, $student['password'])) {
            return $student;
        }
        
        return false;
    }
    
    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE students 
            SET name = :name, email = :email 
            WHERE id = :id
        ");
        
        return $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':email' => $data['email']
        ]);
    }
    
    public function getAll() {
        $stmt = $this->db->query("SELECT id, name, email, created_at FROM students ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
    
    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM students");
        return $stmt->fetch()['total'];
    }
}





