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
                            <a class="nav-link active" href="/admin/parents">Parents</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/students">Students</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/reservations">Reservations</a>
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
            <div class="col">
                <div class="card bg-light p-4">
                    <div class="card-title">
                        Parents
                    </div>
                    <div class="card-body">
                        <table class="table table-hover table-striped" id="reservations">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>SA ID</th>
                                    <th>Title</th>
                                    <th>Email</th>
                                    <th>Address</th>
                                    <th>Phone Number</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($parents as $key => $parent): ?>
                                    <tr>
                                        <td><?= ++$key ?></td>
                                        <td><?= $parent['Name'] ?> <?= $parent['Surname'] ?></td>
                                        <td><?= $parent['ParentSAID'] ?></td>
                                        <td><?= $parent['Parent_Title'] ?></td>
                                        <td><?= $parent['Email_Address'] ?></td>
                                        <td><?= $parent['Residential_Address'] ?></td>
                                        <td><?= $parent['Phone_Number'] ?></td>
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