<?php

namespace App\Controllers;

use App\Models\GradesModel;
use App\Models\LockersModel;
use App\Models\StudentModel;
use App\Models\AdminLoginModel;
use App\Models\ApplicationsModel;

class ReservationsController extends Controller
{
    #[Title(title: 'Reservations')]
    public function index()
    {
        $model = new ApplicationsModel;
        $applications = $model->getApplications();

        return view('reservations.index', [
            'applications' => $applications
        ]);
    }

    #[Title(title: 'Move Reservation')]
    public function move()
    {
        $id = Controller::segment(4);
        $model = new LockersModel;
        $lockers = $model->getLockersExceptBooked($id);

        return view('reservations.move', [
            'lockers' => $lockers
        ]);
    }

    #[Title("Move Application Process")]
    public function proceed()
    {
        $id = Controller::segment(4);
        $model = new LockersModel;
        $locker = $model->checkIfLockerIsBooked($id);
        $applicationInfo = $model->getApplicationInfo($id);
        $errors = [];
        $lockerId = $_POST['locker'];
        $lockerNumber = $model->getLockerNumberById($lockerId);

        if ($locker) {
            $message = "Hi {$applicationInfo['parent_name']},\n\n";
            $message .= "Your application has been moved successfully from {$applicationInfo['Locker_Number']} to {$lockerNumber['Locker_Number']}.\n\n";
            $message .= "Please make payment (R100.00 and send proof of payment to us) and secure your locker.";

            $errors['message'] = 'Lockers has been booked successfully, but payment still needs to be made.';

            if (!mail($applicationInfo['Email_Address'], 'Locker Change Status', $message)) {
                $errors['errors'] = 'Application has been moved, but system has failed to send email.';
            }
        } else {
            $errors['errors'] = 'Booking failed to be moved, please try again!';
        }

        return view('reservations.proceed', [
            'errors' => $errors
        ]);
    }

    #[Title(title: 'Waiting List')]
    public function waitingList()
    {
        $model = new ApplicationsModel;
        $applications = $model->waitingList();

        return view('reservations.waiting-list', [
            'applications' => $applications
        ]);
    }

    #[Title(title: 'Show Reservation')]
    public function show()
    {
        $id = Controller::segment(4);
        $model = new ApplicationsModel;
        $application = $model->getReservationByID($id);

        return view('reservations.show', [
            'application' => $application
        ]);
    }

    #[Title(title: 'Cancel Reservation')]
    public function cancel()
    {
        $id = Controller::segment(4);
        $model = new ApplicationsModel;
        $cancel = $model->cancelReservation($id);
        $parent = $model->getParentByApplicationID($id);

        $title = $parent['Parent_Title'];
        $parentName = $parent['Parent_Name'];
        $email = $parent['Email_Address'];
        $studentName = $parent['Student_Name'];

        $message = "Hi {$title} {$parentName},\n\n";
        $message .= "Your application for {$studentName} has been cancelled.\n";
        $message .= "If you did not make this request please contact us immediately by replying to this email";

        mail($email, "Application Cancelled", $message);

        if ($cancel) {
            $model->deletePayment($id);
            $referer = $_SERVER['HTTP_REFERER'];
            header("Location: {$referer}");
        }
    }

    #[Title(title: 'Mark As Paid')]
    public function paid()
    {
        $id = Controller::segment(4);
        $model = new ApplicationsModel;

        // Get application info
        $application = $model->getReservationByID($id);
        if (!$application) {
            $referer = $_SERVER['HTTP_REFERER'] ?? '/';
            header("Location: {$referer}");
            exit;
        }

        $grade = $application['Grade'] ?? null;

        // Max lockers per grade
        $maxGrade8Lockers = 10;
        $maxGrade12Lockers = 5;

        // Count approved bookings for this grade
        $approvedCount = $model->countApprovedBookingsByGrade($grade);

        // If grade is full, move to waiting list
        if (($grade == 8 && $approvedCount >= $maxGrade8Lockers) ||
            ($grade == 12 && $approvedCount >= $maxGrade12Lockers)) {

            $moved = $model->updateApplicationStatus($id, 'Waitlisted');
            $parentInfo = $model->getParentByApplicationID($id);

            if ($moved && $parentInfo) {
                $title = $parentInfo['Parent_Title'] ?? '';
                $name = $parentInfo['Parent_Name'] ?? '';
                $email = $parentInfo['Email_Address'] ?? '';

                $message = "Hi {$title} {$name},\n\n";
                $message .= "We are sorry — all lockers for Grade {$grade} are currently full.\n";
                $message .= "Your booking for {$parentInfo['Student_Name']} has been moved to the waiting list.\n";
                $message .= "We will notify you if a locker becomes available.";

                mail($email, "Locker Waiting List Notification", $message);
            }

            $referer = $_SERVER['HTTP_REFERER'] ?? '/';
            header("Location: {$referer}");
            exit;
        }

        // Otherwise approve payment
        $approved = $model->markAsApproved($id);
        $emailData = $model->getParentByApplicationID($id);

        if ($approved && $emailData) {
            $update = $model->updateRecord($id);

            $name = "{$emailData['Parent_Name']}";
            $email = $emailData['Email_Address'];

            $message = "Hi {$emailData['Parent_Title']} {$name},\n\n";
            $message .= "Your payment for {$emailData['Student_Name']}'s booking has been received and approved.\n";
            $message .= "Thank you for your payment.";

            mail($email, "Payment Notification", $message);
        }

        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        header("Location: {$referer}");
        exit;
    }

    #[Title(title: 'Create New Reservation')]
    public function create()
    {
        $grades = (new GradesModel)->getGrades();

        return view('reservations.create', [
            'grades' => $grades,
            'studentId' => 0,
            'lockerId' => 0
        ]);
    }

    #[Title('Create New Reservation')]
    public function proceed_to_select_grade()
    {
        $post = $_POST;
        $errors = [];
        $grades = (new GradesModel)->getGrades();

        if ($post['grade'] === 'Select A Grade') {
            $errors['grade'] = 'Please select a grade';
        } else {
            $url = "admin/reservations/create";
            $nextUrl = "/{$url}/{$post['grade']}";
            header("Location: {$nextUrl}");
        }

        return view('reservations.create', [
            'errors' => $errors,
            'grades' => $grades,
            'studentId' => 0,
            'lockerId' => 0,
        ]);
    }

    #[Title('Create New Reservation')]
    public function proceed_to_select_student_and_locker()
    {
        $grade = Controller::segment(4);
        $grades = (new GradesModel)->getGrades();
        $students = (new StudentModel)->getStudentsByGrade($grade);
        $lockers = (new LockersModel)->getLockersByGrade($grade);

        return view('reservations.create', [
            'errors' => [],
            'grades' => $grades,
            'students' => $students,
            'lockers' => $lockers,
            'studentId' => 1,
            'lockerId' => 1,
        ]);
    }

    #[Title(title: 'Create New Reservation')]
    public function store()
    {
        $post = $_POST;
        $errors = [];
        $sendEmail = false;
        $user = (new AdminLoginModel)->user();

        $grade = Controller::segment(4); 
        $student = $post['student'] ?? null;
        $locker = $post['locker'] ?? null;

        if (empty($student)) $errors['student'] = 'Please select a student';
        if (empty($locker)) $errors['locker'] = 'Please select a locker';

        if (empty($errors)) {
            $model = new ApplicationsModel;

            if ($model->checkIfBookingExists($student, $locker)) {
                $errors['validation'] = 'Sorry! The student already has a booking.';
            } else {
                $studentInfo = (new StudentModel)->getStudentById($student);
                $gradeId = $studentInfo['Grade'];

                $maxGrade8Lockers = 10;
                $maxGrade12Lockers = 5;

                $countGradeBookings = $model->countBookingsByGrade($gradeId);

                if (($gradeId == 8 && $countGradeBookings >= $maxGrade8Lockers) ||
                    ($gradeId == 12 && $countGradeBookings >= $maxGrade12Lockers)) {

                    $insert = $model->storeBooking($student, $locker, $user['AdminID'], 'Waitlisted');

                    if ($insert) {
                        $emailData = $model->getParent($student);
                        $name = "{$emailData['Name']} {$emailData['Surname']}";
                        $email = $emailData['Email_Address'];

                        $message = "Hi {$emailData['Parent_Title']} {$name},\n\n";
                        $message .= "All lockers for Grade {$gradeId} are currently full.\n";
                        $message .= "Your booking for {$emailData['Student_Name']} has been placed on the waiting list.";

                        mail($email, "Locker Waiting List Notification", $message);
                        $errors['validation'] = "Grade {$gradeId} is full — booking moved to waiting list.";
                    } else {
                        $errors['validation'] = 'Error: Booking failed, please try again.';
                    }

                } else {
                    $lockerCapacity = $model->getLockerCapacity($locker);
                    $currentLockerBookings = $model->countBookings($locker);

                    if ($currentLockerBookings < $lockerCapacity) {
                        $insert = $model->storeBooking($student, $locker, $user['AdminID'], 'Pending');

                        if ($insert) {
                            $emailData = $model->getParent($student);
                            $name = "{$emailData['Name']} {$emailData['Surname']}";
                            $email = $emailData['Email_Address'];

                            $message = "Hi {$emailData['Parent_Title']} {$name},\n\n";
                            $message .= "Your booking for {$emailData['Student_Name']} has been successful. Please make payment.";

                            mail($email, "Locker Booking Confirmation", $message);

                            $errors['message'] = 'Booking is successful.';
                            $sendEmail = true;

                            $applicationID = $model->db()->lastInsertId();
                            $model->recordPayment($applicationID);

                        } else {
                            $errors['validation'] = 'Error: Booking failed, please try again.';
                        }
                    } else {
                        $errors['validation'] = 'This locker is already booked.';
                    }
                }
            }
        }

        $grades = (new GradesModel)->getGrades();
        $students = (new StudentModel)->getStudentsByGrade($grade);
        $lockers = (new LockersModel)->getLockersByGrade($grade);

        return view('reservations.create', [
            'errors' => $errors,
            'grades' => $grades,
            'students' => $students,
            'lockers' => $lockers,
            'post' => $post
        ]);
    }

    #[Title(title: 'All Reservations')]
    public function all_reservations()
    {
        $applications = (new ApplicationsModel)->getApplications();

        return view('reservations.all', [
            'applications' => $applications
        ]);
    }

    #[Title(title: 'Daily Reservations')]
    public function daily_reservations()
    {
        $applications = (new ApplicationsModel)->getDailyApplications();

        return view('reservations.daily', [
            'applications' => $applications
        ]);
    }

    #[Title(title: 'Weekly Reservations')]
    public function weekly_reservations()
    {
        $applications = (new ApplicationsModel)->getWeeklyApplications();

        return view('reservations.weekly', [
            'applications' => $applications
        ]);
    }

    #[Title(title: 'Monthly Reservations')]
    public function monthly_reservations()
    {
        $applications = (new ApplicationsModel)->getMonthlyApplications();

        return view('reservations.monthly', [
            'applications' => $applications
        ]);
    }
}
