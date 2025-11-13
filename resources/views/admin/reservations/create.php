<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="../../../assets/css/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="../../../assets/css/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../../../assets/css/app.css?v=<?= date('YmdHis') ?>">
</head>

<body>
    <header>
        <nav class="navbar navbar-light navbar-expand-lg bg-light shadow-sm">
            <div class="container-fluid">
                <a class="navbar-brand fw-bold" href="/admin">Amandla High School</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll"
                    aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarScroll">
                    <ul class="navbar-nav ms-auto my-2 my-lg-0 navbar-nav-scroll gap-3">
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/dashboard">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/parents">Parents</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/students">Students</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="/admin/reservations">Reservations</a>
                        </li>
                    </ul>
                    <ul class="navbar-nav ms-auto my-2 my-lg-0 navbar-nav-scroll gap-3">
                        <span class="text-secondary"><?= $user['Name'] ?? '' ?> <?= $user['Surname'] ?? '' ?></span>
                        <a href="/admin/logout"><i class="fa fa-sign-out mt-1"></i></a>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container mt-5">
        <div class="row mt-5">
            <div class="col-sm-6 mx-auto">
                <div class="card bg-light p-4">
                    <div class="card-title">
                        <div class="row">
                            <div class="col text-center">Create New Reservation</div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST">
                            <div class="row">
                                <div class="col">
                                    <label for="grade">Grade</label>
                                    <select name="grade" id="grade" class="form-control">
                                        <option value="Select A Grade">Select A Grade</option>
                                        <?php

                                        use App\Controllers\Controller;
                                        
                                        foreach ($grades as $grade): ?>
                                            <option value="<?= $grade['Grade'] ?>"
                                                <?php
                                                $segment4 = Controller::segment(4);
                                                $segment5 = Controller::segment(5);

                                                if (($grade['Grade'] == $segment4) ?? null) {
                                                    echo ' selected';
                                                }
                                                ?>>
                                                <?= $grade['Grade'] ?>
                                            </option>
                                        <?php endforeach ?>
                                    </select>
                                </div>
                                <span class="text-danger text-xs">
                                    <?= $errors['grade'] ?? '' ?>
                                </span>
                            </div>
                            <div class="row mt-3">
                                <?php if ($studentId > 0): ?>
                                    <div class="col">
                                        <label for="student">Students</label>
                                        <select name="student" id="student" class="form-control">
                                            <option value="Select A Student">Select A Student</option>
                                    
                                            <?php foreach ($students as $student): ?>
                                                <option value="<?= $student['StudentID'] ?>">
                                                    <?= $student['Name'] ?> <?= $student['Surname'] ?>
                                                </option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                    <span class="text-danger text-xs">
                                        <?= $errors['student'] ?? '' ?>
                                    </span>
                                <?php endif ?>
                            </div>
                            <div class="row mt-3">
                                <?php if ($lockerId > 0): ?>
                                    <div class="col">
                                        <label for="locker">Lockers</label>
                                        <select name="locker" id="locker" class="form-control">
                                            <option value="Select A Locker">Select A Locker</option>
                                            <?php foreach ($lockers as $locker): ?>
                                                <option value="<?= $locker['LockerID'] ?>">
                                                    Locker <?= $locker['Locker_Number'] ?>
                                                </option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                    <span class="text-danger text-xs">
                                        <?= $errors['locker'] ?? '' ?>
                                    </span>
                                <?php endif ?>
                            </div>
                            <span class="text-danger">
                                <?= $errors['validation'] ?? '' ?>
                            </span>
                            <span class="text-success">
                                <?= $errors['message'] ?? '' ?>
                            </span>
                            <div class="row mt-4">
                                <button type="submit" name="create-reservation" class="btn btn-sm btn-primary">
                                    Proceed
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="../../assets/js/jquery/jquery.js"></script>
    <script src="../assets/js/bootstrap/bootstrap.bundle.min.js"></script>
</body>

</html>