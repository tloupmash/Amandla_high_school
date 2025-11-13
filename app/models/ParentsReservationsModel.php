<?php

namespace App\Models;

class ParentsReservationsModel extends Model
{
    public function getReservations()
    {
        $user = (new ParentsLoginModel)->user();
        
        $sql = "SELECT a.*, s.*, l.* FROM students s
        INNER JOIN applications a
        ON s.StudentID = a.StudentID
        INNER JOIN lockers l
        ON l.LockerID = a.LockerID
        WHERE s.parentID = ? AND a.Status = ?
        ORDER BY ApplicationID DESC";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$user['User_ID'], 'Pending']);

        return $stmt->fetchAll();
    }

    public function cancelReservation($applicationID)
    {
        $sql = "UPDATE applications SET `Status` = ? WHERE ApplicationID = ?";
        $stmt = $this->db()->prepare($sql);

        if ($stmt->execute(['suspended', $applicationID])) {
            return true;
        }

        return false;
    }

    public function deletePayment($applicationID)
    {
        $sql = "DELETE FROM payments WHERE ApplicationID = ?";
        $stmt = $this->db()->prepare($sql);

        if ($stmt->execute([$applicationID])) {
            return true;
        }

        return false;
    }

    public function getAllReservations()
    {
        $user = (new ParentsLoginModel)->user();
        
        $sql = "SELECT a.*, s.*, l.* FROM students s
        INNER JOIN applications a
        ON s.StudentID = a.StudentID
        INNER JOIN lockers l
        ON l.LockerID = a.LockerID
        WHERE s.parentID = ? AND a.Status = ?
        ORDER BY ApplicationID DESC";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$user['User_ID'], 'Pending']);

        return $stmt->fetchAll();
    }

    public function checkIfReservationExists($studentID, $lockerID)
    {
        $sql = "SELECT * FROM applications WHERE StudentID = ? AND `Status` != ?";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$studentID, 'suspended']);

        $results = $stmt->fetchAll();

        if(empty($results))
        {
            return false;
        }

        return true;
    }

   public function createReservation($studentID, $lockerID, $date, $status)
{
    
    $adminModel = new AdminLoginModel();
    $admin = $adminModel->getFirstAdmin(); 

    $adminID = $admin ? $admin['AdminID'] : null;
    
    $sql = "INSERT INTO applications (ApplicationDate, `Status`, StudentID, LockerID, AdminID) VALUES (?,?,?,?,?)";
    $stmt = $this->db()->prepare($sql);

    if(!$stmt->execute([$date, $status, $studentID, $lockerID, $adminID]))
    {
        return false;
    }

    return true;
}
    
    public function recordPayment($applicationID, $amount = '0.00', $proof_of_payment = 0)
    {
        $paymentDate = date("Y-m-d");
        $sql = "INSERT INTO payments (Amount, Payment_Date, Proof_of_Payment, ApplicationID) VALUES (?,?,?,?)";
        $stmt = $this->db()->prepare($sql);

        if ($stmt->execute([$amount, $paymentDate, $proof_of_payment, $applicationID])) {
            return true;
        }

        return false;
    }

}