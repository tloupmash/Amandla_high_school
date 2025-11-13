<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard' ?></title>
    <link rel="stylesheet" href="../assets/css/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/app.css?v=<?= date('YmdHis') ?>">
</head>

<body>
    <header>
        <nav class="navbar navbar-dark navbar-expand-lg bg-primary shadow-sm">
            <div class="container-fluid">
                <a class="navbar-brand fw-bold" href="/parents">Amandla High School</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll"
                    aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarScroll">
                    <ul class="navbar-nav ms-auto my-2 my-lg-0 navbar-nav-scroll gap-3">
                        <li class="nav-item">
                            <a class="nav-link" href="/parents/dashboard">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/parents/students">Students</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="/parents/reservations">Reservations</a>
                        </li>
                    </ul>
                    <ul class="navbar-nav ms-auto my-2 my-lg-0 navbar-nav-scroll gap-3">
                        <span class="text-white"><?= $user['Name'] ?? '' ?> <?= $user['Surname'] ?? '' ?></span>
                        <a href="/parents/logout"><i class="fa fa-sign-out mt-1 text-white"></i></a>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container mt-5">
        <div class="row mt-5">
            <div class="col">
                <div class="card bg-light p-4">
                    <div class="d-flex justify-content-between">
                        <div class="card-title">
                            My Applications
                        </div>
                        <div>
                            <a href="/parents/reservations/add" class="btn btn-sm btn-primary">
                                <i class="fa fa-plus"></i> Create New Application
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover table-striped" id="reservations">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Student</th>
                                    <th>Grade</th>
                                    <th>Student Number</th>
                                    <th>Locker Number</th>
                                    <th>Application Date</th>
                                    <th>Status</th>
                                    <th>Cancel</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($applications as $key => $application): ?>
                                    <tr>
                                        <td><?= ++$key ?></td>
                                        <td><?= $application['Name'] ?> <?= $application['Surname'] ?></td>
                                        <td><?= $application['Grade'] ?></td>
                                        <td><?= $application['Student_Number'] ?></td>
                                        <td><?= $application['Locker_Number'] ?></td>
                                        <td><?= $application['ApplicationDate'] ?></td>
                                        <td><?= $application['Status'] ?></td>
                                        <td>
                                            <a href="/parents/reservations/cancel/<?= $application['ApplicationID'] ?>"
                                            class="badge bg-danger-subtle border border-danger text-danger">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="../assets/js/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/datatables/datatables.min.js"></script>

    <script>
        new DataTable('#reservations');
    </script>
</body>

</html>