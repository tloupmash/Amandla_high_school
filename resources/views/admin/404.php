<?php

use App\Controllers\Controller;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? '404 NOT FOUND' ?></title>
    <link rel="stylesheet" href="../../../assets/css/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="../../../assets/css/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../../../assets/css/app.css?v=<?= date('YmdHis') ?>">
</head>

<body>
    <main class="container mt-5">
        <div class="row mt-5">
            <div class="col mt-5">
                <h1 class="text-center text-danger">404 NOT FOUND</h1>
                <p class="text-center text-secondary"><strong>Sorry!</strong> The page you're looking for is not available or may have been removed.</p>
                <div class="mx-auto d-flex">
                    <a href="/home" class="btn btn-sm btn-primary mx-auto">
                        <i class="fa fa-arrow-left me-2"></i> Go Back
                    </a>
                </div>
            </div>
        </div>
    </main>

    <script src="../assets/js/bootstrap/bootstrap.bundle.min.js"></script>
</body>

</html>