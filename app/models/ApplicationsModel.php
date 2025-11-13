<?php

namespace App\Models;

class ApplicationsModel extends Model
{

    public function getReservationByID($id)
    {
        $sql = "SELECT a.*, s.*, l.* FROM students s
        INNER JOIN applications a
        ON s.StudentID = a.StudentID
        INNER JOIN lockers l
        ON l.LockerID = a.LockerID
        WHERE a.ApplicationID = ?";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch();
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

    public function getParentByApplicationID($applicationID)
    {
        $sql = "SELECT 
        p.Parent_Title,
        p.Email_Address,
        CONCAT(p.Name, ' ', p.Surname) AS Parent_Name,
        CONCAT(s.Name, ' ', s.Surname) AS Student_Name
        FROM applications a
        INNER JOIN students s ON a.StudentID = s.StudentID
        INNER JOIN parents p ON p.ParentID = s.ParentID
        WHERE a.ApplicationID = ?";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$applicationID]);

        return $stmt->fetch();
    }

    public function markAsApproved($id)
    {
        $sql = "UPDATE applications SET `Status` = ? WHERE ApplicationID = ?";
        $stmt = $this->db()->prepare($sql);

        if ($stmt->execute(['Approved', $id])) {
            return true;
        }

        return false;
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

    public function updateRecord($applicationID)
    {
        $date = date("Y-m-d");
        $sql = "UPDATE payments SET Amount = ?, Payment_Date = ?, Proof_of_Payment = ? WHERE ApplicationID = ?";
        $stmt = $this->db()->prepare($sql);

        if ($stmt->execute(['100.00', $date, 1, $applicationID])) {
            return true;
        }

        return false;
    }

    public function getApplications()
    {
        $sql = "SELECT a.*, s.*, l.*,p.*
        FROM students s
        INNER JOIN applications a ON s.StudentID = a.StudentID
        LEFT JOIN lockers l ON l.LockerID = a.LockerID
        LEFT JOIN payments p ON a.ApplicationID = p.ApplicationID
        WHERE a.Status != ?
        ORDER BY a.ApplicationID ASC";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute(['suspended']);

        return $stmt->fetchAll();
    }

    public function waitingList()
    {
        $sql = "SELECT a.*, s.*, l.*,p.* FROM students s
        INNER JOIN applications a
        ON s.StudentID = a.StudentID
        INNER JOIN lockers l
        ON l.LockerID = a.LockerID
        LEFT JOIN payments p
        ON a.ApplicationID = p.ApplicationID
        WHERE a.Status = ?
        ORDER BY a.ApplicationID ASC";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute(['Waitlisted']);

        return $stmt->fetchAll();
    }

    public function getDailyApplications()
    {
        $date = date("Y-m-d");
        $sql = "SELECT a.*, s.*, l.*,p.* FROM students s
        INNER JOIN applications a
        ON s.StudentID = a.StudentID
        INNER JOIN lockers l
        ON l.LockerID = a.LockerID
        LEFT JOIN payments p
        ON a.ApplicationID = p.ApplicationID
        WHERE a.ApplicationDate = ? AND a.Status != ?
        ORDER BY a.ApplicationID ASC";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$date, 'suspended']);

        return $stmt->fetchAll();
    }

    public function getWeeklyApplications()
    {
        $date = date("Y-m-d");
        $sql = "SELECT a.*, s.*, l.*,p.* FROM students s
        INNER JOIN applications a
        ON s.StudentID = a.StudentID
        INNER JOIN lockers l
        ON l.LockerID = a.LockerID
        LEFT JOIN payments p
        ON a.ApplicationID = p.ApplicationID
        WHERE a.ApplicationDate > DATE_SUB(NOW(), INTERVAL 1 WEEK) AND `Status` != ?
        ORDER BY a.ApplicationID ASC";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute(['suspended']);

        return $stmt->fetchAll();
    }

    public function getMonthlyApplications()
    {
        $sql = "SELECT a.*, s.*, l.*, p.* FROM students s
        INNER JOIN applications a
        ON s.StudentID = a.StudentID
        INNER JOIN lockers l
        ON l.LockerID = a.LockerID
        LEFT JOIN payments p
        ON a.ApplicationID = p.ApplicationID
        WHERE a.ApplicationDate > DATE_SUB(NOW(), INTERVAL 1 MONTH) AND `Status` != ?
        ORDER BY a.ApplicationID ASC";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute(['suspended']);

        return $stmt->fetchAll();
    }

    public function getSummaryReport()
    {
        $sql = "SELECT
        MONTHNAME(a.ApplicationDate) AS BookingMonth,
        COUNT(*) AS LockersBooked,
        s.Name,
        s.Surname,
        s.Grade,
        l.Locker_Number,
        a.Status,
        a.ApplicationDate
        FROM applications a
        INNER JOIN students s ON a.StudentID = s.StudentID
        INNER JOIN lockers l ON a.LockerID = l.LockerID
        WHERE a.Status = 'Approved' AND a.ApplicationDate BETWEEN '2026-01-01' AND '2026-06-30'
        GROUP BY MONTH(a.ApplicationDate)
        ORDER BY MONTH(a.ApplicationDate)";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function totalDailyReservations()
    {
        $date = date("Y-m-d");
        $sql = "SELECT * FROM applications WHERE ApplicationDate = ? AND Status != ?";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$date, 'suspended']);

        return $stmt->fetchALl();
    }

    public function checkIfBookingExists($student_id, $locker_id)
    {
        $sql = "SELECT * FROM applications WHERE StudentID = ? AND `Status` != ?";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$student_id, 'suspended']);

        return $stmt->fetchALl();
    }

    public function getLockerCapacity($locker_id)
    {
        $sql = "SELECT Capacity FROM lockers WHERE LockerID = ?";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$locker_id]);

        return $stmt->fetch()['Capacity'];
    }

    public function countBookings($locker_id)
    {
        $sql = "SELECT COUNT(*) AS Total FROM applications WHERE LockerID = ?";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$locker_id]);

        return $stmt->fetch()['Total'];
    }

    public function storeBooking($student_id, $locker_id, $admin_id, $status)
    {
        $date = date("Y-m-d");
        $sql = "INSERT INTO applications (ApplicationDate, `Status`, StudentID, LockerID, AdminID) VALUES (?,?,?,?,?)";
        $stmt = $this->db()->prepare($sql);

        if ($stmt->execute([
            $date,
            $status,
            $student_id,
            $locker_id,
            $admin_id
        ])) {
            return true;
        }

        return false;
    }

    public function getParent($student_id)
    {
        $sql = "SELECT 
        students.Name AS Student_Name, 
        students.Surname AS Student_Surname, 
        parents.Parent_Title, 
        parents.Email_Address,
        parents.Name,
        parents.Surname
        FROM students 
        INNER JOIN parents ON students.ParentID = parents.ParentID
        WHERE students.StudentID = ?";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$student_id]);

        return $stmt->fetch();
    }

    public function lockerUsageForGrade8And10()
    {
        $sql = "SELECT 
                CONCAT('Grade ', s.Grade) AS grade,
                COUNT(a.StudentID) AS total_applications
            FROM students s
            INNER JOIN applications a ON s.StudentID = a.StudentID
            WHERE s.Grade IN (8, 11)
              AND a.Status = 'Approved'
            GROUP BY s.Grade
            ORDER BY s.Grade ASC";

        $stmt = $this->db()->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

public function countBookingsByGrade($grade)
{
    $sql = "SELECT COUNT(*) AS total 
            FROM applications a
            INNER JOIN students s ON a.StudentID = s.StudentID
            WHERE s.Grade = ? 
            AND a.Status NOT IN ('Cancelled', 'suspended')";
    $stmt = $this->db()->prepare($sql);
    $stmt->execute([$grade]);
    $result = $stmt->fetch();
    return $result ? $result['total'] : 0;
}

/**
 * Count only APPROVED bookings for a given grade (used when approving)
 */
public function countApprovedBookingsByGrade($grade)
{
    $sql = "SELECT COUNT(*) AS total 
            FROM applications a
            INNER JOIN students s ON a.StudentID = s.StudentID
            WHERE s.Grade = ? 
            AND a.Status = 'Approved'";
    $stmt = $this->db()->prepare($sql);
    $stmt->execute([$grade]);
    $result = $stmt->fetch();
    return $result ? $result['total'] : 0;
}

/**
 * Generic updater for an application's status
 */
public function updateApplicationStatus($applicationID, $status)
{
    $sql = "UPDATE applications SET `Status` = ? WHERE ApplicationID = ?";
    $stmt = $this->db()->prepare($sql);
    return $stmt->execute([$status, $applicationID]);
}





}
