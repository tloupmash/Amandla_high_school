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
    <?php require_once dirname(__DIR__, 2) . '/guest/partials/guest-nav.php' ?>

    <main class="container mt-5">
        <div class="row mt-5">
            <div class="col-sm-5 mx-auto">
                <div class="card bg-light p-4">
                    <div class="card-title text-center fs-4">
                        Parents Login
                    </div>
                    <div class="card-body">
                        <form action="" method="post">
                            <div class="row">
                                <div class="col-md-12 my-2">
                                    <input type="text" name="email" class="form-control" id="email" placeholder="Email Address">
                                    <span class="text-danger">
                                        <?= $errors['email'] ?? '' ?>
                                    </span>
                                </div>
                                <div class="col-md-12 my-2">
                                    <input type="password" name="password" class="form-control" id="password" placeholder="Password">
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
                                    <button type="submit" name="parents-login" class="col-sm-12 btn btn-primary mt-3" id="parents-login">Log In</button>
                                </div>

                                <div class="row mt-3">
                                    <span>No account? <a href="/parents/register">Register</a></span>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="../assets/js/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/datatables/datatables.min.js"></script>

    <script>

    </script>
</body>

</html>