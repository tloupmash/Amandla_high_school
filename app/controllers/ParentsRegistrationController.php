<?php

namespace App\Controllers;

use App\Models\ParentsModel;

class ParentsRegistrationController extends Controller
{
    #[Title(title: 'Parents Registration')]
    public function index()
    {
        return view('register.index');
    }

    #[Title(title: 'Parents Registration')]
    public function store()
    {
        $post = $_POST;
        $errors = [];

        $name = $post['name'];
        $surname = $post['surname'];
        $id_number = $post['id_number'];
        $title = $post['title'];
        $address = $post['address'];
        $phone = $post['phone'];
        $email = $post['email'];
        $password = $post['password'];
        $confirm_password = $post['confirm_password'];

        $allowedTitles = ['Mr', 'Mrs', 'Miss', 'Ms', 'Dr'];

        if (empty($name)) {
            $errors['name'] = 'Please enter your name';
        } else
        if (!preg_match('/^[a-zA-Z\s]+$/', $name)) {
            $errors['name'] = 'Please enter a valid name';
        }

        if (empty($surname)) {
            $errors['surname'] = 'Please enter your surname';
        } else
        if (!preg_match('/^[a-zA-Z\s]+$/', $surname)) {
            $errors['surname'] = 'Please enter a valid surname';
        }

        if (empty($email)) {
            $errors['email'] = 'Please enter your email';
        } else
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address';
        }

        if (empty($id_number)) {
            $errors['id_number'] = 'Please enter your ID number';
        } else
        if (!preg_match('/^[0-9]{13}+$/', $id_number)) {
            $errors['id_number'] = 'Please enter a valid ID number';
        }

        if ($title === 'Select Title') {
            $errors['title'] = 'Please select your title';
        } else
        if (!in_array($title, $allowedTitles, true)) {
            $errors['id_number'] = 'Please enter a valid ID number';
        }

        if (empty($address)) {
            $errors['address'] = 'Please enter your address';
        }

        if (empty($phone)) {
            $errors['phone'] = 'Please enter your cellphone number';
        } elseif (!preg_match('/^[0-9]{10}+$/', $phone)) {
            $errors['phone'] = 'Phone number should be 10 numbers only';
        }

        if (empty($password)) {
            $errors['password'] = 'The password field is required';
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'Password should have a minimum of 8 characters';
        }

        if (empty($confirm_password)) {
            $errors['confirm_password'] = 'The confirmation password field is required';
        } elseif ($password !== $confirm_password) {
            $errors['confirm_password'] = 'Passwords dont match';
        }

        if (empty($errors)) {
            $user = (new ParentsModel)->getParentByEmail($email);
            $getUserByIDNumber = (new ParentsModel)->getParentByIDNumber($id_number);

            if (!empty($getUserByIDNumber)) {
                if ($getUserByIDNumber['ParentSAID'] === $id_number) {
                    $errors['id_number'] = 'User with the same ID Number already exists';
                }
            } else {
                if (!empty($user)) {
                    $errors['validation'] = 'User with the same email already exists';
                } else {
                    $password = md5($password);

                    $register = (new ParentsModel)->registration(
                        $id_number,
                        $title,
                        $name,
                        $surname,
                        $email,
                        $phone,
                        $address,
                        $password
                    );

                    if ($register) {
                        foreach ($post as $key => $value) {
                            $post[$key] = '';
                        }

                        $message = "Hi {$name} {$surname},\n\n";
                        $message .= "Welcome to Amandla High School, can now apply online to secure lockers for Grade 8 to Grade 12 learners for the 2026 academic year.\n";
                        $message .= "Lockers are limited, so be sure to apply early to guarantee your learner's space.\n\n";
                        $message .= "A once-off access fee of R100 is required once a locker has been allocated.";

                        mail($email, "Welcome To Amandla High School", $message);

                        $errors['message'] = 'Registration is successful';
                    } else {
                        $errors['validation'] = 'Error: System failed to create new account';
                    }
                }
            }
        }

        return view('register.index', ['errors' => $errors, 'post' => $post]);
    }
}
