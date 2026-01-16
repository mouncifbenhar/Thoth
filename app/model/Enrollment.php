<?php
require __DIR__ . '/../core/Database.php';

class Enrollment {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function enroll($studentId, $courseId) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO enrollments (student_id, course_id) 
                VALUES (:student_id, :course_id)
            ");
            
            return $stmt->execute([
                ':student_id' => $studentId,
                ':course_id' => $courseId
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }
    
    public function unenroll($studentId, $courseId) {
        $stmt = $this->db->prepare("
            DELETE FROM enrollments 
            WHERE student_id = :student_id AND course_id = :course_id
        ");
        
        return $stmt->execute([
            ':student_id' => $studentId,
            ':course_id' => $courseId
        ]);
    }
    
    public function isEnrolled($studentId, $courseId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count 
            FROM enrollments 
            WHERE student_id = :student_id AND course_id = :course_id
        ");
        $stmt->execute([':student_id' => $studentId, ':course_id' => $courseId]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
    
    public function getStudentCourses($studentId) {
        $stmt = $this->db->prepare("
            SELECT c.*, e.enrollment_date 
            FROM courses c
            JOIN enrollments e ON c.id = e.course_id
            WHERE e.student_id = :student_id
            ORDER BY e.enrollment_date DESC
        ");
        $stmt->execute([':student_id' => $studentId]);
        return $stmt->fetchAll();
    }
    
    public function getEnrollmentCount($courseId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count 
            FROM enrollments 
            WHERE course_id = :course_id
        ");
        $stmt->execute([':course_id' => $courseId]);
        $result = $stmt->fetch();
        return $result['count'];
    }
}