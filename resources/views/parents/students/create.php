<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard' ?></title>
    <link rel="stylesheet" href="../../assets/css/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/app.css?v=<?= date('YmdHis') ?>">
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
            <div class="col-md-5 mx-auto">
                <div class="card bg-light p-4">
                    <div class="d-flex justify-content-between">
                        <div class="card-title">
                            Add Child
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="" method="post">
                            <div class="row">
                                <div class="col">
                                    <input type="text" name="name" class="form-control" placeholder="Name" value="<?= $post['name'] ?? '' ?>">
                                </div>
                                <span class="text-danger text-xs">
                                    <?= $errors['name'] ?? '' ?>
                                </span>
                            </div>
                            <div class="row mt-3">
                                <div class="col">
                                    <input type="text" name="surname" class="form-control" placeholder="Surname" value="<?= $post['surname'] ?? '' ?>">
                                </div>
                                <span class="text-danger text-xs">
                                    <?= $errors['surname'] ?? '' ?>
                                </span>
                            </div>
                            <div class="row mt-3">
                                <div class="col">
                                    <select name="grade" class="form-control">
                                        <option value="Select Grade">Select Grade</option>
                                        <option value="1"<?= ($post['grade'] ?? '' === '1') ? ' selected' : '' ?>>1</option>
                                        <option value="8"<?= ($post['grade'] ?? '' === '8') ? ' selected' : '' ?>>8</option>
                                        <option value="9"<?= ($post['grade'] ?? '' === '9') ? ' selected' : '' ?>>9</option>
                                        <option value="10"<?= ($post['grade'] ?? '' === '10') ? ' selected' : '' ?>>10</option>
                                        <option value="11"<?= ($post['grade'] ?? '' === '11') ? ' selected' : '' ?>>11</option>
                                        <option value="12"<?= ($post['grade'] ?? '' === '12') ? ' selected' : '' ?>>12</option>
                                    </select>
                                </div>
                                <span class="text-danger text-xs">
                                    <?= $errors['grade'] ?? '' ?>
                                </span>
                            </div>
                            <div class="row mt-3">

                                <span class="text-danger my-2">
                                    <?= $errors['validation'] ?? '' ?>
                                </span>
                                <span class="text-success my-2">
                                    <?= $errors['message'] ?? '' ?>
                                </span>
                                <button type="submit" name="add-child" class="btn btn-sm btn-primary">Register Child</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="../../assets/js/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/datatables/datatables.min.js"></script>

    <script>
        new DataTable('#reservations');
    </script>
</body>

</html>