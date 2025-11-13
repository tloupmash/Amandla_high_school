<?php

namespace App\Controllers;

use App\Config\Database\DB;
use App\Models\ApplicationsModel;

class DashboardController extends Controller
{
    #[Title(title: 'Admin Dashboard')]
    public function index()
    {
        $model = new ApplicationsModel;
        $waitingList = $model->waitingList();
        $totalDailyReservations = $model->totalDailyReservations();
        $totalWeeklyReservations = $model->getWeeklyApplications();
        $totalMonthlyReservations = $model->getMonthlyApplications();
        $summary = $model->getSummaryReport();
        
        return view('dashboard.index', [
            'waitingList' => $waitingList,
            'summary' => $summary,
            'totalDailyReservations' => $totalDailyReservations,
            'totalWeeklyReservations' => $totalWeeklyReservations,
            'totalMonthlyReservations' => $totalMonthlyReservations,
            'data' => $model->lockerUsageForGrade8And10()
        ]);
    }
}
