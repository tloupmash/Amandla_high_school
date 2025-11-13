<?php

namespace App\Controllers;

use App\Models\ParentsLoginModel;
use App\Models\ParentsModel;

class ParentsController extends Controller
{
    #[Title(title: 'All Parents')]
    public function index()
    {
        $parents = (new ParentsModel)->getParents();

        return view('parents.index', ['parents' => $parents]);
    }

    #[Title('Parents Logout')]
    public function logout()
    {
        return (new ParentsLoginModel)->deleteSessionCookie();
    }
}