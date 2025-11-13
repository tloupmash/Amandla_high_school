<?php

namespace App\Controllers;

use App\Models\AdminLoginModel;

class AdminLoginController extends Controller
{
    #[Title('Admin Login')]
    public function index()
    {
        return view('login.index');
    }

    #[Title('Admin Login')]
    public function login()
    {
        $post = $_POST;
        $errors = [];

        if (isset($post['admin-login'])) {
            $email = $post['email'];
            $password = $post['password'];

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = "Invalid email address";
            }

            if (empty($email)) {
                $errors['email'] = "Email address is required";
            }

            if (empty($password)) {
                $errors['password'] = "Password is required";
            }

            $model = new AdminLoginModel;

            $admin = $model->createSession($post);

            if (empty($errors)) {
                if (!$admin) {
                    $errors['validation'] = 'Invalid login credentials';
                } else {
                    $token = bin2hex(openssl_random_pseudo_bytes(32));

                    $session = $model->storeSession([
                        'token' => $token,
                        'user_id' => $admin['AdminID']
                    ]);

                    if ($session) {

                        setcookie('admin', $token, time() + 3600, '/');

                        $errors['message'] = 'Login successful';
                        echo '<meta http-equiv="refresh" content="2; url=/admin/dashboard">';
                    } else {
                        $errors['validation'] = 'Login failed, please try again';
                    }
                }
            }

            return view('login.index', [
                'errors' => $errors
            ]);
        }

        return view('login.index');
    }

    #[Title('Admin Login')]
    public function logout()
    {
        return (new AdminLoginModel)->deleteSessionCookie();
    }
}
