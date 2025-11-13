<?php

use Resources\Router\Router;
use App\Controllers\GuestController;
use App\Controllers\ParentsController;
use App\Controllers\StudentsController;
use App\Controllers\DashboardController;
use App\Controllers\AdminLoginController;
use App\Controllers\ReservationsController;
use App\Controllers\ParentsStudentsController;
use App\Controllers\ParentsDashboardController;
use App\Controllers\ParentsRegistrationController;
use App\Controllers\ParentsReservationsController;

require './resources/loader/autoload.php';

Router::get("/admin/login", [AdminLoginController::class, 'index']);
Router::post("/admin/login", [AdminLoginController::class, 'login']);
Router::get("/admin/logout", [AdminLoginController::class, 'logout']);
Router::get("/admin", [DashboardController::class, 'index']);
Router::get("/admin/dashboard", [DashboardController::class, 'index']);
Router::get("/admin/parents", [ParentsController::class, 'index']);
Router::get("/admin/students", [StudentsController::class, 'index']);
Router::get("/admin/reservation/move/{id}", [ReservationsController::class, 'move']);
Router::post("/admin/reservation/move/{id}", [ReservationsController::class, 'proceed']);
Router::get("/admin/reservations", [ReservationsController::class, 'index']);
Router::get("/admin/reservations/waiting-list", [ReservationsController::class, 'waitingList']);
Router::get("/admin/reservations/all", [ReservationsController::class, 'all_reservations']);
Router::get("/admin/reservations/daily", [ReservationsController::class, 'daily_reservations']);
Router::get("/admin/reservations/weekly", [ReservationsController::class, 'weekly_reservations']);
Router::get("/admin/reservations/monthly", [ReservationsController::class, 'monthly_reservations']);
Router::get("/admin/reservations/create", [ReservationsController::class, 'create']);
Router::post("/admin/reservations/create", [ReservationsController::class, 'proceed_to_select_grade']);
Router::get("/admin/reservations/create/{id}", [ReservationsController::class, 'proceed_to_select_student_and_locker']);
Router::post("/admin/reservations/create/{id}", [ReservationsController::class, 'store']);
Router::get("/admin/reservation/view/{id}", [ReservationsController::class, 'show']);
Router::get("/admin/reservation/cancel/{id}", [ReservationsController::class, 'cancel']);
Router::get("/admin/reservation/paid/{id}", [ReservationsController::class, 'paid']);

Router::get("/parents/login", [GuestController::class, 'login_index']);
Router::post("/parents/login", [GuestController::class, 'login']);
Router::get("/parents/logout", [ParentsController::class, 'logout']);
Router::get("/parents/register", [ParentsRegistrationController::class, 'index']);
Router::post("/parents/register", [ParentsRegistrationController::class, 'store']);
Router::get('/parents', [ParentsDashboardController::class, 'index']);
Router::get('/parents/dashboard', [ParentsDashboardController::class, 'index']);
Router::get('/parents/students', [ParentsStudentsController::class, 'index']);
Router::get('/parents/students/add', [ParentsStudentsController::class, 'add']);
Router::post('/parents/students/add', [ParentsStudentsController::class, 'create']);
Router::get('/parents/reservations', [ParentsReservationsController::class, 'index']);
Router::get('/parents/reservations/add', [ParentsReservationsController::class, 'add']);
Router::post('/parents/reservations/add', [ParentsReservationsController::class, 'proceed_to_select_grade']);
Router::get('/parents/reservations/create/{id}', [ParentsReservationsController::class, 'proceed_to_select_student_and_locker']);
Router::post('/parents/reservations/create/{id}', [ParentsReservationsController::class, 'create']);
Router::get('/parents/reservations/cancel/{id}', [ParentsReservationsController::class, 'cancel']);

Router::get("/", [GuestController::class, 'index']);
Router::get("/about-us", [GuestController::class, 'about_us']);
Router::get("/contact-us", [GuestController::class, 'contact_us']);

// $lockers = [
//     8 => ['start' => 1, 'end' => 10, 'capacity' => 5],
//     9 => ['start' => 11, 'end' => 25, 'capacity' => 15],
//     10 => ['start' => 26, 'end' => 40, 'capacity' => 15],
//     11 => ['start' => 41, 'end' => 55, 'capacity' => 15],
//     12 => ['start' => 56, 'end' => 60, 'capacity' => 5],
// ];

// foreach ($lockers as $grade => $info) {
//     for ($i = $info['start']; $i <= $info['end']; $i++) {
//         $lockerNumber = sprintf("G%d-%03d", $grade, $i);
//         printf(
//             "INSERT INTO `lockers` (`LockerID`, `Locker_Number`, `Capacity`, `Grade_Allowed`) VALUES (NULL, '%s', %d, %d);<br>",
//             $lockerNumber,
//             $info['capacity'],
//             $grade
//         );
//     }
// }

Router::dispatch();
