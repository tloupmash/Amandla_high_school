<?php

namespace App\Controllers;

use App\Models\StudentModel;

class StudentsController extends Controller
{
    #[Title(title: 'Students')]
    public function index()
    {
        $students = (new StudentModel)->getStudents();

        return view('students.index', ['students' => $students]);
    }
}