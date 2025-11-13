<?php

namespace App\Controllers;

use App\Models\GradesModel;
use App\Models\LockersModel;
use App\Models\StudentModel;
use App\Models\ApplicationsModel;
use App\Models\ParentsLoginModel;
use App\Models\ParentsStudentsModel;
use App\Models\ParentsReservationsModel;

class ParentsReservationsController extends Controller
{
    #[Title('My Applications')]
    public function index()
    {
        $user = (new ParentsLoginModel)->user();
        $applications = (new ParentsReservationsModel)->getAllReservations();

        return view('applications.index', ['user' => $user, 'applications' => $applications]);
    }

    #[Title('Create New Application')]
    public function add()
    {
        $user = (new ParentsLoginModel)->user();
        $grades = (new GradesModel)->getGradesByParent($user['ParentID']);

        return view('applications.create', [
            'grades' => $grades,
            'studentId' => 0,
            'lockerId' => 0
        ]);
    }

    #[Title('Create New Application')]
    public function create()
    {
        $post = $_POST;
        $errors = [];
        $user = (new ParentsLoginModel)->user();

        $student = $post['student'];
        $locker = $post['locker'];
        
        if (isset($post['create-reservation'])) {
            
            $reservationModel = new ParentsReservationsModel;
            $studentsModel = new ParentsStudentsModel;

            if ($student === 'Select A Student') {
                $errors['student'] = 'Please select a student';
            }

            if ($locker === 'Select A Locker') {
                $errors['locker'] = 'Please select a locker';
            }

            if (empty($errors)) {

                $studentInfo = ($studentsModel)->getStudentByID($student);

                if (empty($studentInfo)) {
                    $errors['validation'] = 'Student does\'nt exists';
                } else {
                    $date = date("Y-m-d");
                    $status = 'Pending';
                    $studentID = $student;
                    $lockerID = $locker;

                    $check = ($reservationModel)->checkIfReservationExists($studentID, $lockerID);

                    if ($check) {
                        $errors['validation'] = 'Booking already exists';
                    } else {
                        $create = $reservationModel->createReservation($studentID, $lockerID, $date, $status);

                        if (!$create) {
                            $errors['validation'] = 'Error: Failed to create booking';
                        } else {
                            $user = (new ParentsLoginModel)->user();

                            $name = "{$user['Name']} {$user['Surname']}";
                            $email = $user['Email_Address'];

                            $message = "Hi {$user['Parent_Title']} {$name},\n\n";
                            $message .= "Your booking for {$studentInfo['Name']} {$studentInfo['Surname']} has been successful, please make payment.";

                            if (mail($email, "New Booking", $message)) {

                                $applicationID = $reservationModel->db()->lastInsertId();

                                $reservationModel->recordPayment($applicationID);
                                $errors['message'] = 'Booking has been created successfully';
                            } else {
                                $errors['validation'] = 'Booking is successful, but system failed to sent email';
                            }
                        }
                    }
                }
            }
        }


        $students = (new ParentsStudentsModel)->getStudents();
        $lockers = (new LockersModel())->getLockers();
        $grades = (new GradesModel)->getGradesByParent($user['ParentID']);

        return view('applications.create', [
            'errors' => $errors,
            'students' => $students,
            'lockers' => $lockers,
            'grades' => $grades,
            'studentId' => 0,
            'lockerId' => 0,
        ]);
    }

    #[Title('Create New Reservation')]
    public function proceed_to_select_grade()
    {
        $post = $_POST;
        $errors = [];
        $domain = $_SERVER['HTTP_HOST'];
        
        $user = (new ParentsLoginModel)->user();
        $grades = (new GradesModel)->getGradesByParent($user['ParentID']);

        if ($post['grade'] === 'Select A Grade') {
            $errors['grade'] = 'Please select a grade';
        } else {
            $url = "parents/reservations/create";
            $nextUrl = "/{$url}/{$post['grade']}";

            header("Location: {$nextUrl}");
        }

        return view('applications.create', [
            'errors' => $errors,
            'grades' => $grades,
            'studentId' => 0,
            'lockerId' => 0,
        ]);
    }
      
    #[Title('Create New Reservation')]
    public function proceed_to_select_student_and_locker()
    {
        $post = $_POST;
        $errors = [];
        $domain = $_SERVER['HTTP_HOST'];
        $grades = (new GradesModel)->getGrades();
        $grade = Controller::segment(4);
        $user = (new ParentsLoginModel)->user();
        $students = (new StudentModel)->getStudentsByGradeAndParent($grade, $user['ParentID']);
        $lockers = (new LockersModel)->getLockersByGrade($grade);
        
        return view('applications.create', [
            'errors' => $errors,
            'grades' => $grades,
            'studentId' => 1,
            'lockerId' => 1,
            'students' => $students,
            'lockers' => $lockers
        ]);
    }

    #[Title('Cancel Reservation')]
    public function cancel()
    {
        $id = Controller::segment(4);
        $model = new ParentsReservationsModel;

        $model->cancelReservation($id);
        $model->deletePayment($id);

        $user = (new ParentsLoginModel)->user();

        $title = $user['Parent_Title'];
        $parentName = "{$user['Name']} {$user['Surname']}";
        $email = $user['Email_Address'];

        $message = "Hi {$title} {$parentName},\n\n";
        $message .= "Your application has been cancelled.\n";
        $message .= "If you did not make this request please contact us immediately by replying to this email";

        mail($email, "Application Cancelled", $message);

        $referer = $_SERVER['HTTP_REFERER'];

        header("Location: {$referer}");
    }
}
