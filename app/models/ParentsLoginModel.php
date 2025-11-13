<?php

namespace App\Models;

use App\Controllers\Controller;

class ParentsLoginModel extends Model
{
    public function createSession(array $data): mixed
    {
        $sql = "SELECT * FROM parents WHERE Email_Address = ?";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$data['email']]);

        $results = $stmt->fetch();

        if ($results) {
            if ($results['Email_Address'] !== $data['email']) {
                return false;
            }
            
            if (md5($data['password']) !== $results['Password']) {
                return false;
            }

            return $results;
        }
        else
        {
            return false;
        }
    }

    public function storeSession(array $data)
    {
        $sql = "INSERT INTO login_sessions (User_ID, `Role`, Token) VALUES (?,?,?)";
        $stmt = $this->db()->prepare($sql);

        if (!$stmt->execute([$data['user_id'], 'Parent', md5($data['token'])])) {
            return false;
        }

        return true;
    }

    public function getSession()
    {
        $page = Controller::page();
        $redirect = "/parents/login";
        $token = $_COOKIE['parents'] ?? '';
        $sql = "SELECT * FROM login_sessions WHERE token = ?";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([md5($token)]);

        $results = $stmt->fetch();

        if (empty($token)) {
            if ($page !== 'login' && $page !== 'register') {
                header("location: {$redirect}");
            }
        }

        if ($results) {
            if ($page !== 'login' || $page !== 'register') {
                if ($results['Token'] !== md5($token)) {
                    header("location: {$redirect}");
                    exit;
                }
            }
        } else {
            if ($page !== 'login' && $page !== 'register') {
                header("location: {$redirect}");
            }
        }
    }

    public function user()
    {
        $token = $_COOKIE['parents'] ?? '';
        
        $sql = "SELECT * FROM login_sessions 
        INNER JOIN parents ON parents.ParentID = login_sessions.User_ID
        WHERE login_sessions.token = ?";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([md5($token)]);

        return $stmt->fetch();
    }

    public function deleteSessionCookie()
    {
        $token = $_COOKIE['parents'] ?? '';
        $sql = "DELETE FROM login_sessions WHERE token = ?";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([md5($token)]);

        if ($stmt->execute([md5($token)])) {
            setcookie('parents', 1, time() - 3600, '/');
            echo '<meta http-equiv="refresh" content="0; url=/parents/login">';
        }
    }
}
