<?php

namespace App\Models;

class StudentModel extends Model
{
    public function getStudents()
    {
        $sql = "SELECT CONCAT(p.Name, ' ', p.Surname) AS Parent, s.* 
                FROM students s
                INNER JOIN parents p
                ON p.ParentID = s.ParentID
                ORDER BY StudentID DESC";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getStudentsByGrade($grade)
    {
        $sql = "SELECT * FROM students WHERE Grade = ? ORDER BY StudentID DESC";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$grade]);

        return $stmt->fetchAll();
    }
    
    public function getStudentsByGradeAndParent($grade, $parentID)
    {
        $sql = "SELECT * FROM students WHERE Grade = ? AND ParentID = ? ORDER BY StudentID DESC";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$grade, $parentID]);

        return $stmt->fetchAll();
    }

    // ✅ Added method: Get student by ID
    public function getStudentById($studentId)
    {
        $sql = "SELECT * FROM students WHERE StudentID = ? LIMIT 1";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$studentId]);
        return $stmt->fetch();
    }
}
