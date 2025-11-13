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
            <div class="col-sm-8 mx-auto">
                <div class="card bg-light p-4">
                    <div class="card-title text-center fs-4">
                        <?= $title ?>
                    </div>
                    <div class="card-body">
                        <form action="" method="post">
                            <div class="row">
                                <div class="col-md my-2">
                                    <input type="text" name="id_number" class="form-control" id="id_number" placeholder="ID Number" value="<?= $post['id_number'] ?? '' ?>">
                                    <span class="text-danger text-xs">
                                        <?= $errors['id_number'] ?? '' ?>
                                    </span>
                                </div>
                                <div class="col-md my-2">
                                    <select name="title" class="form-control" id="title" placeholder="Title">
                                        <option value="Select Title">Select Title</option>
                                        <option value="Mr">Mr</option>
                                        <option value="Mrs">Mrs</option>
                                        <option value="Miss">Miss</option>
                                        <option value="Ms">Ms</option>
                                        <option value="Dr">Dr</option>
                                    </select>
                                    <span class="text-danger text-xs">
                                        <?= $errors['title'] ?? '' ?>
                                    </span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md my-2">
                                    <input type="text" name="name" class="form-control" id="name" placeholder="Name" value="<?= $post['name'] ?? '' ?>">
                                    <span class="text-danger text-xs">
                                        <?= $errors['name'] ?? '' ?>
                                    </span>
                                </div>
                                <div class="col-md my-2">
                                    <input type="text" name="surname" class="form-control" id="surname" placeholder="Surname" value="<?= $post['surname'] ?? '' ?>">
                                    <span class="text-danger text-xs">
                                        <?= $errors['surname'] ?? '' ?>
                                    </span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md my-2">
                                    <input type="text" name="email" class="form-control" id="email" placeholder="Email Address" value="<?= $post['email'] ?? '' ?>">
                                    <span class="text-danger text-xs">
                                        <?= $errors['email'] ?? '' ?>
                                    </span>
                                </div>
                                <div class="col-md my-2">
                                    <input type="text" name="phone" class="form-control" id="phone" placeholder="Phone Number" value="<?= $post['phone'] ?? '' ?>">
                                    <span class="text-danger text-xs">
                                        <?= $errors['phone'] ?? '' ?>
                                    </span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md my-2">
                                    <textarea name="address" class="form-control" id="address" rows="5" placeholder="Residential Address"><?= $post['address'] ?? '' ?></textarea>
                                    <span class="text-danger text-xs">
                                        <?= $errors['address'] ?? '' ?>
                                    </span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md my-2">
                                    <input type="password" name="password" class="form-control" id="password" placeholder="Password">
                                    <span class="text-danger text-xs">
                                        <?= $errors['password'] ?? '' ?>
                                    </span>
                                </div>
                                <div class="col-md my-2">
                                    <input type="password" name="confirm_password" class="form-control" id="confirm_password" placeholder="Confirm Password">
                                    <span class="text-danger text-xs">
                                        <?= $errors['confirm_password'] ?? '' ?>
                                    </span>
                                </div>
                            </div>
                            <div class="row">
                                <span class="text-danger text-xs">
                                    <?= $errors['validation'] ?? '' ?>
                                </span>
                                <span class="text-success">
                                    <?= $errors['message'] ?? '' ?>
                                </span>
                                <div class="col">
                                    <button type="submit" name="parents-registration" class="col-sm-12 btn btn-primary mt-3" id="parents-registration">Register</button>
                                </div>

                                <div class="row mt-3">
                                    <span>Already registered? <a href="/parents/login">Login</a></span>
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