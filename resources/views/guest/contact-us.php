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
            <div class="col-10 mx-auto">
                <h3>Contact Us</h3>
                <h5>We're here to help!</h5>
                <p>If you have any questions about the Amandla Locker Booking System, need help with your application, or want to follow up on a booking, please reach out to us using the details below.</p>
                <div class="d-grid gap-2 mt-3 bg-light p-3 rounded shadow-sm border">
                    <div>📍 School Address:</div>
                    <div class="row">
                        <i>Amandla High School</i>
                        <span>123 Adcock Street, Pretoria, South Africa</span>
                    </div>
                </div>
                <div class="d-grid gap-2 mt-3 bg-light p-3 rounded shadow-sm border">
                    <div>📞 Phone:</div>
                    <div class="row">
                        <span>+27 12 123 4567</span>
                    </div>
                </div>
                <div class="d-grid gap-2 mt-3 bg-light p-3 rounded shadow-sm border">
                    <div>📧 Email:</div>
                    <div class="row">
                        <span>support@amandla-lockers.co.za</span>
                    </div>
                </div>
                <div class="d-grid gap-2 mt-3 bg-light p-3 rounded shadow-sm border">
                    <div>🕒 Office Hours:</div>
                    <div class="row">
                        <span>Monday to Friday: 08:00 – 16:00</span>
                        <span>Saturday, Sunday & Public Holidays: Closed</span>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <footer class="my-5">
        <p class="text-center text-xs text-secondary">&copy; 2025 Amandla High School By Tlou Mashalane | All rights reserved.</p>
    </footer>
</body>

</html>