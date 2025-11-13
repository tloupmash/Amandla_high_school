<?php

namespace App\Models;

class LockersModel extends Model
{
    public function getLockers()
    {
        $sql = "SELECT * FROM Lockers";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getLockerNumberById($lockerId)
    {
        $sql = "SELECT Locker_Number FROM lockers WHERE LockerID = ?";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$lockerId]);

        return $stmt->fetch();
    }

    public function getLockersByGrade($grade)
    {
        $sql = "SELECT * FROM lockers WHERE Grade_Allowed = ? ORDER BY Grade_Allowed DESC";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$grade]);

        return $stmt->fetchAll();
    }

    public function getLockersExceptBooked($applicationID)
    {
        $applicationInfo = $this->getApplicationInfo($applicationID);
        $lockerId = $applicationInfo['LockerID'];
        $grade = $applicationInfo['Grade'];

        $sql = "SELECT * FROM lockers WHERE LockerID != ? AND Grade_Allowed = ?";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$lockerId, $grade]);

        return $stmt->fetchAll();
    }

    public function checkIfLockerIsBooked($applicationID)
    {
        $applicationInfo = $this->getApplicationInfo($applicationID);

        if ($applicationInfo) {
            $lockerId = $applicationInfo['LockerID'];

            $sql = "UPDATE applications SET `Status` = ?, LockerID = ? WHERE ApplicationID = ?";
            $stmt = $this->db()->prepare($sql);
            $stmt->execute(["Pending", $lockerId, $applicationID]);

            return true;
        }

        return false;
    }

    public function getApplicationInfo($applicationID)
    {
        $sql = "SELECT 
        a.*, 
        s.Grade, 
        CONCAT(p.Name, ' ', p.Surname) AS parent_name, 
        p.Email_Address,
        l.Locker_Number
        FROM applications a 
        INNER JOIN students s ON s.StudentID = a.StudentID
        INNER JOIN parents p ON s.ParentID = p.ParentID
        INNER JOIN lockers l ON a.LockerID = l.LockerID
        WHERE ApplicationID = ?";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$applicationID]);

        return $stmt->fetch();
    }
}
