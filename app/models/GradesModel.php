<?php

namespace App\Models;

class GradesModel extends Model
{
    public function getGrades()
    {
        $sql = "SELECT Grade FROM students GROUP BY grade";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }
    
    public function getGradesByParent($parentID)
    {
        $sql = "SELECT Grade FROM students 
        WHERE ParentID = ?
        GROUP BY grade";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$parentID]);
        
        return $stmt->fetchAll();
    }
}