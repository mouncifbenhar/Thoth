<?php
require __DIR__ . '/../core/Database.php';

class Course {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM courses ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
    
    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM courses WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO courses (title, description) 
            VALUES (:title, :description)
        ");
        
        return $stmt->execute([
            ':title' => $data['title'],
            ':description' => $data['description']
        ]);
    }
    
    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE courses 
            SET title = :title, description = :description 
            WHERE id = :id
        ");
        
        return $stmt->execute([
            ':id' => $id,
            ':title' => $data['title'],
            ':description' => $data['description']
        ]);
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM courses WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
    
    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM courses");
        return $stmt->fetch()['total'];
    }
    
    public function getAvailableForStudent($studentId) {
        $stmt = $this->db->prepare("
            SELECT c.* 
            FROM courses c
            WHERE c.id NOT IN (
                SELECT course_id FROM enrollments WHERE student_id = :student_id
            )
            ORDER BY c.title
        ");
        $stmt->execute([':student_id' => $studentId]);
        return $stmt->fetchAll();
    }
}