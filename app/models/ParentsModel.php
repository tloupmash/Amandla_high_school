<?php

namespace App\Models;

class ParentsModel extends Model
{
    public function getParents()
    {
        $sql = "SELECT * FROM parents ORDER BY ParentID DESC";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getParentByEmail(string $email)
    {
        $sql = "SELECT * FROM parents WHERE Email_Address = ? ORDER BY ParentID DESC";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$email]);

        return $stmt->fetch();
    }

    public function getParentByIDNumber(string $identity_number)
    {
        $sql = "SELECT * FROM parents WHERE ParentSAID = ?";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$identity_number]);

        return $stmt->fetch();
    }

    public function registration(
        $id_number,
        $title,
        $name,
        $surname,
        $email,
        $phone,
        $address,
        $password
    ) {
        $sql = "INSERT INTO parents (`ParentSAID`, `Parent_Title`, `Name`, `Surname`, `Email_Address`, `Residential_Address`, `Phone_Number`, `Password`) VALUES (?,?,?,?,?,?,?,?)";
        $stmt = $this->db()->prepare($sql);

        if ($stmt->execute([
            $id_number,
            $title,
            $name,
            $surname,
            $email,
            $address,
            $phone,
            $password
        ])) {
            return true;
        }

        return false;
    }
}
