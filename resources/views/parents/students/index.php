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
                            <a class="nav-link active" href="/parents/students">Students</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/parents/reservations">Reservations</a>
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
                            My Children
                        </div>
                        <div>
                            <a href="/parents/students/add" class="btn btn-sm btn-primary">
                                <i class="fa fa-plus"></i> Add Child
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover table-striped" id="reservations">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Surname</th>
                                    <th>Student Number</th>
                                    <th>Grade</th>
                                    <th>Academic Year</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $key => $student): ?>
                                    <tr>
                                        <td><?= ++$key ?></td>
                                        <td><?= $student['Name'] ?></td>
                                        <td><?= $student['Surname'] ?></td>
                                        <td><?= $student['Student_Number'] ?></td>
                                        <td><?= $student['Grade'] ?></td>
                                        <td><?= $student['Academic_Year'] ?></td>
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