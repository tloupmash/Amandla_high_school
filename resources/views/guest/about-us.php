<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="../assets/css/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/app.css?v=<?= date('YmdHis') ?>">
</head>

<body>

    <?php require_once __DIR__ . '/partials/guest-nav.php' ?>

    <main class="container mt-5">
        <div class="row">
            <div class="col-10 mx-auto text-center">
                <h3>About Us</h3>
                <p>Welcome to the Amandla Locker Booking System a simple and user-friendly platform that makes managing school lockers easy and stress-free.
                    We designed this system to help parents and learners at Amandla High School apply for, manage, and track locker bookings without any hassle. No more queues or piles of paperwork with just a few clicks, you can book a locker for learners in Grades 8 to 12 and get updates every step of the way.
                </p>
            </div>
        </div>
    </main>
    <footer class="my-5">
        <p class="text-center text-xs text-secondary">&copy; 2025 Amandla High School By Tlou Mashalane | All rights reserved.</p>
    </footer>
</body>

</html>