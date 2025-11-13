<?php

namespace App\Controllers;

use App\Models\ParentsLoginModel;

class GuestController extends Controller
{
    #[Title(title: 'Home')]
    public function index()
    {
        return view('home');
    }

    #[Title(title: 'About Amandla Secondary School')]
    public function about_us()
    {
        return view('about-us');
    }

    #[Title(title: 'Contact Us')]
    public function contact_us()
    {
        return view('contact-us');
    }

    #[Title(title: 'Parents Login')]
    public function login_index()
    {
        return view('login.index');
    }
    
    #[Title(title: 'Parents Login')]
    public function login()
    {
        $post = $_POST;
        $errors = [];

        if (isset($post['parents-login'])) {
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

            $model = new ParentsLoginModel;

            $parent = $model->createSession($post);

            if (empty($errors)) {
                if (!$parent) {
                    $errors['validation'] = 'Invalid login credentials';
                } else {
                    $token = bin2hex(openssl_random_pseudo_bytes(32));

                    $session = $model->storeSession([
                        'token' => $token,
                        'user_id' => $parent['ParentID']
                    ]);

                    if ($session) {

                        setcookie('parents', $token, time() + 3600, '/');

                        $errors['message'] = 'Login successful';
                        echo '<meta http-equiv="refresh" content="2; url=/parents/dashboard">';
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

    #[Title('Parents Login')]
    public function logout()
    {
        return (new ParentsLoginModel)->deleteSessionCookie();
    }
}