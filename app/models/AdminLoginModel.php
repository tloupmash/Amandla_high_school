<?php

namespace App\Models;

use App\Controllers\Controller;

class AdminLoginModel extends Model
{
    public function createSession(array $data): mixed
    {
        $sql = "SELECT * FROM administrators WHERE Email_Address = ?";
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

        if (!$stmt->execute([$data['user_id'], 'Admin', md5($data['token'])])) {
            return false;
        }

        return true;
    }

    public function getSession()
    {
        $page = Controller::page();
        $redirect = "/admin/login";
        $token = $_COOKIE['admin'] ?? '';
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
        $token = $_COOKIE['admin'] ?? '';
        $sql = "SELECT * FROM login_sessions 
        INNER JOIN administrators ON administrators.AdminID = login_sessions.User_ID
        WHERE login_sessions.token = ?";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([md5($token)]);

        return $stmt->fetch();
    }

    public function deleteSessionCookie()
    {
        $token = $_COOKIE['admin'] ?? '';
        $sql = "DELETE FROM login_sessions WHERE token = ?";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([md5($token)]);

        if ($stmt->execute([md5($token)])) {
            setcookie('admin', 1, time() - 3600, '/');
            echo '<meta http-equiv="refresh" content="0; url=/admin/login">';
        }
    }

public function getFirstAdmin()
{
    $sql = "SELECT * FROM administrators ORDER BY AdminID ASC LIMIT 1";
    $stmt = $this->db()->prepare($sql);
    $stmt->execute();
    return $stmt->fetch();
}










}
