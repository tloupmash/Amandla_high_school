<?php

namespace App\Controllers;

use App\Models\ParentsLoginModel;
use App\Models\ParentsReservationsModel;

class ParentsDashboardController extends Controller
{
    public function index()
    {
        $user = (new ParentsLoginModel)->user();
        $applications = (new ParentsReservationsModel)->getReservations();
        
        return view('dashboard.index', ['user' => $user, 'applications' => $applications]);
    }
}