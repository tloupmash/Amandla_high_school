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
                            <a class="nav-link active" href="/admin/dashboard">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/parents">Parents</a>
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
        <div class="row">
            <div class="col">
                <a href="/admin/reservations/waiting-list" class="nav-link card bg-light p-4">
                    <div class="card-title">Waiting List</div>
                    <div class="card-body p-0">
                        <h3><?= count($waitingList) ?></h3>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="/admin/reservations/daily" class="nav-link card bg-light p-4">
                    <div class="card-title">Daily Resevations</div>
                    <div class="card-body p-0">
                        <h3><?= count($totalDailyReservations) ?></h3>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="/admin/reservations/weekly" class="nav-link card bg-light p-4">
                    <div class="card-title">Weekly Resevations</div>
                    <div class="card-body p-0">
                        <h3><?= count($totalWeeklyReservations) ?></h3>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="/admin/reservations/monthly" class="nav-link card bg-light p-4">
                    <div class="card-title">Monthly Resevations</div>
                    <div class="card-body p-0">
                        <h3><?= count($totalMonthlyReservations) ?></h3>
                    </div>
                </a>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col">
                <div class="card bg-light p-4">
                    <div class="card-title">
                        MIS REPORT (Locker usage for Grade 8 and Grade 11)
                    </div>
                    <div class="card-body">
                        <canvas id="mis"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col">
                <div class="card bg-light p-4">
                    <div class="card-title">
                        Number of lockers booked for period January 2026 to June 2026 (Summary)
                    </div>
                    <div class="card-body">
                        <table class="table table-hover table-striped" id="reservations">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Learner</th>
                                    <th>Grade</th>
                                    <th>Locker</th>
                                    <th>Status</th>
                                    <th>Booking Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($summary as $key => $application): ?>
                                    <tr>
                                        <td><?= ++$key ?></td>
                                        <td><?= $application['Name'] ?> <?= $application['Surname'] ?></td>
                                        <td><?= $application['Grade'] ?></td>
                                        <td><?= $application['Locker_Number'] ?></td>
                                        <td><?= $application['Status'] ?></td>
                                        <td><?= date("d M Y", strtotime($application['ApplicationDate'])) ?></td>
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
    <script src="../assets/js/chartjs/chart.js"></script>

    <script>
        new DataTable('#reservations');

        const grades = <?php echo json_encode(array_column($data, 'grade')); ?>;
        const totals = <?php echo json_encode(array_column($data, 'total_applications')); ?>;

        const ctx = document.getElementById('mis');

        const myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: grades,
                datasets: [{
                    label: 'Total Applications per Grade',
                    data: totals,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.5)',
                        'rgba(54, 162, 235, 0.5)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</body>

</html>