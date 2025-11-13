<?php

namespace App\Models;

class ParentsStudentsModel extends Model
{
    public function getStudents()
    {
        $user = (new ParentsLoginModel)->user();
        
        $sql = "SELECT * FROM students
        WHERE ParentID = ?
        ORDER BY StudentID DESC";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$user['User_ID']]);

        return $stmt->fetchAll();
    }
    
    public function getStudent(string $name, string $surname)
    {        
        $sql = "SELECT * FROM students
        WHERE `Name` = ? AND Surname = ?
        ORDER BY StudentID DESC";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$name, $surname]);

        return $stmt->fetchAll();
    }
    
    public function store(int $studentNumber, string $name, string $surname, int $grade, int $academicYear, int $parent)
    {        
        $sql = "INSERT INTO students (Student_Number, `Name`, Surname, Grade, Academic_Year, ParentID) VALUES (?,?,?,?,?,?)";
        $stmt = $this->db()->prepare($sql);
        
        if($stmt->execute([$studentNumber, $name, $surname, $grade, $academicYear, $parent]))
        {
            return true;
        }

        return false;
    }

    public function getStudentByID(int $id)
    {
        $sql = "SELECT * FROM `students` WHERE `StudentID` = ?";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch();
    }
    
}