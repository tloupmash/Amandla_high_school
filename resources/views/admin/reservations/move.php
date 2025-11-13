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
            <div class="col-6 mx-auto">
                <div class="card bg-light p-4">
                    <div class="card-title">
                        <div class="row">
                            <h4 class="text-center">Move Application</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="" method="post">
                            <div class="col-md-12 my-2">
                                <select name="locker" class="form-control">
                                    <option value="Select a locker">Select a locker</option>
                                    <?php foreach ($lockers as $locker): ?>
                                        <option value="<?= $locker['LockerID'] ?>">
                                            Locker <?= $locker['Locker_Number'] ?>
                                        </option>
                                    <?php endforeach ?>
                                </select>
                                <span class="text-danger">
                                    <?= $errors['password'] ?? '' ?>
                                </span>
                            </div>
                            <span class="text-danger">
                                <?= $errors['validation'] ?? '' ?>
                            </span>
                            <span class="text-success">
                                <?= $errors['message'] ?? '' ?>
                            </span>
                            <div class="col">
                                <button type="submit" name="move-application" class="col-sm-12 btn btn-primary mt-3">
                                    Move Application
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>

</html>