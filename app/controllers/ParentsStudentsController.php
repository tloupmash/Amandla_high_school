<?php

namespace App\Controllers;

use App\Models\ParentsLoginModel;
use App\Models\ParentsStudentsModel;

class ParentsStudentsController extends Controller
{
    #[Title('My Children')]
    public function index()
    {
        $user = (new ParentsLoginModel)->user();
        $students = (new ParentsStudentsModel)->getStudents();

        return view('students.index', ['user' => $user, 'students' => $students]);
    }

    #[Title('Add Child')]
    public function add()
    {
        return view('students.create');
    }

    #[Title('Add Child')]
    public function create()
    {
        $post = $_POST;
        $errors = [];

        $name = $post['name'];
        $surname = $post['surname'];
        $grade = (int) $post['grade'];
        $student_number = rand(100000, 999999);
        $academic_year = 2026;
        $parent = (new ParentsLoginModel)->user()['User_ID'];

        $allowedGrades = [1, 8, 9, 10, 11, 12];

        if (isset($post['add-child'])) {
            if (empty($name)) {
                $errors['name'] = 'Please enter your child\'s name';
            } else
            if (!preg_match('/^[a-zA-Z\s]+$/', $name)) {
                $errors['name'] = 'Please enter a valid child name';
            }

            if (empty($surname)) {
                $errors['surname'] = 'Please enter your child\'s surname';
            } else
            if (!preg_match('/^[a-zA-Z\s]+$/', $surname)) {
                $errors['surname'] = 'Please enter a valid child surname';
            }

            if ($grade === 'Select Grade') {
                $errors['grade'] = 'Please select a grade';
            }

            if (!in_array($grade, $allowedGrades, true)) {
                $errors['grade'] = 'Please select a valid grade';
            }

            if (empty($errors)) {
                $parentStudentmodel = new ParentsStudentsModel;

                $student = $parentStudentmodel->getStudent($name, $surname);

                if (!empty($student)) {
                    $errors['validation'] = 'You have already registered this child';
                } else {
                    $save = $parentStudentmodel->store($student_number, $name, $surname, $grade, $academic_year, $parent);

                    if (!$save) {
                        $errors['validation'] = 'Error saving record';
                    } else {
                        $post = [];
                        $errors['message'] = 'Record saved successfully';
                    }
                }
            }
        }

        return view('students.create', [
            'errors' => $errors,
            'post' => $post
        ]);
    }
}
