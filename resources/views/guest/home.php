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
                <h3 class="text-center">Amandla high school locker booking system</h3>
                <h5 class="text-center my-3">
                    2026 Locker Applications Now Open!
                </h5>
                <p class="text-center">
                    Parents can now apply online to secure lockers for Grade 8 to Grade 12 learners for the 2026 academic year.
                    Lockers are limited, so be sure to apply early to guarantee your learner's space.
                    A once-off access fee of R100 is required once a locker has been allocated.
                    Book conveniently online and help your child keep their belongings safe and organized throughout the school year.
                </p>
            </div>

            <div class="col-10 mx-auto">
                <img src="../public/images/image.png" class="col-12">
            </div>
        </div>
    </main>

    <footer class="my-5">
        <p class="text-center text-xs text-secondary">&copy; 2025 Amandla High School By Tlou Mashalane | All rights reserved.</p>
    </footer>
</body>

</html>