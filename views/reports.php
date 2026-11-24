
<?php

require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/helpers/auth.php';
require_once __DIR__ . '/../app/controllers/AlumniController.php';
require_once __DIR__ . '/../app/controllers/EventController.php';
require_once __DIR__ . '/../app/controllers/DonationController.php';

// Only administrators can access reports
requireLogin();
requireAdmin();

$alumniList = AlumniController::index();
$eventList = EventController::index();
$donationList = DonationController::index();

$totalDonations = 0;

foreach ($donationList as $donation) {
    $totalDonations += (float) $donation['amount'];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reports - Alumni Management System</title>

    <link rel="stylesheet" href="../public/css/style.css">

    <style>

        .report-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .print-button {
            background: #059669;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .print-button:hover {
            background: #047857;
        }

        .report-heading {
            text-align: center;
            margin-bottom: 25px;
        }

        .report-heading h2 {
            color: #1E3A8A;
        }

        .report-heading p {
            color: #64748B;
        }

        @media print {

            body {
                background: white;
                padding: 0;
            }

            .no-print {
                display: none !important;
            }

            .page-container {
                max-width: 100%;
            }

            .content-card,
            .stat-card {
                box-shadow: none;
                border: 1px solid #ddd;
                break-inside: avoid;
            }

            table {
                box-shadow: none;
            }

            th {
                background: #1E3A8A !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .statistics-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .dashboard-footer {
                display: none;
            }

        }

    </style>

</head>

<body>

<div class="page-container">

    <!-- PAGE HEADER -->

    <header class="page-header no-print">

        <div>

            <p class="welcome-label">SCHOOL COMMUNITY</p>

            <h1>Reports Management</h1>

            <p>View, print and save your school alumni reports.</p>

        </div>

        <a href="dashboard.php" class="back-link">
            Back to Dashboard
        </a>

    </header>


    <!-- REPORT ACTIONS -->

    <div class="report-actions no-print">

        <button
            type="button"
            class="print-button"
            onclick="window.print()"
        >
            Print / Save as PDF
        </button>

    </div>


    <!-- REPORT TITLE -->

    <div class="report-heading">

        <h2>ONLINE SCHOOL ALUMNI MANAGEMENT SYSTEM</h2>

        <p>Official System Reports</p>

        <p>
            Report Generated:
            <?php echo date('d F Y'); ?>
        </p>

    </div>


    <!-- SUMMARY STATISTICS -->

    <section class="statistics-grid">

        <div class="stat-card blue-card">

            <span class="stat-label">Total Alumni</span>

            <h2><?php echo count($alumniList); ?></h2>

            <p>Registered alumni members</p>

        </div>


        <div class="stat-card gold-card">

            <span class="stat-label">Total Events</span>

            <h2><?php echo count($eventList); ?></h2>

            <p>Organized alumni events</p>

        </div>


        <div class="stat-card green-card">

            <span class="stat-label">Total Donations</span>

            <h2><?php echo count($donationList); ?></h2>

            <p>Registered contributions</p>

        </div>


        <div class="stat-card light-card">

            <span class="stat-label">Donation Amount</span>

            <h2><?php echo number_format($totalDonations, 2); ?></h2>

            <p>Rwandan Francs (RWF)</p>

        </div>

    </section>


    <!-- ALUMNI REPORT -->

    <section class="content-card">

        <div class="directory-heading">

            <div>

                <h2>Alumni Report</h2>

                <p>List of registered alumni members.</p>

            </div>

            <span class="record-count">
                <?php echo count($alumniList); ?> Alumni
            </span>

        </div>


        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Full Name</th>

                        <th>Graduation Year</th>

                        <th>Course</th>

                        <th>Email</th>

                    </tr>

                </thead>


                <tbody>

                    <?php if (count($alumniList) > 0): ?>

                        <?php foreach ($alumniList as $alumni): ?>

                            <tr>

                                <td><?php echo e($alumni['alumni_id']); ?></td>

                                <td><?php echo e($alumni['full_name']); ?></td>

                                <td><?php echo e($alumni['graduation_year']); ?></td>

                                <td><?php echo e($alumni['course']); ?></td>

                                <td><?php echo e($alumni['email']); ?></td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="5" class="no-results">
                                No alumni records available.
                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>


    <!-- DONATION REPORT -->

    <section class="content-card">

        <div class="directory-heading">

            <div>

                <h2>Donation Report</h2>

                <p>Summary of financial contributions.</p>

            </div>

            <span class="record-count">
                <?php echo count($donationList); ?> Donations
            </span>

        </div>


        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>

                        <th>Donation ID</th>

                        <th>Alumni Name</th>

                        <th>Event</th>

                        <th>Amount (RWF)</th>

                        <th>Date</th>

                    </tr>

                </thead>


                <tbody>

                    <?php if (count($donationList) > 0): ?>

                        <?php foreach ($donationList as $donation): ?>

                            <tr>

                                <td><?php echo e($donation['donation_id']); ?></td>

                                <td><?php echo e($donation['full_name']); ?></td>

                                <td>
                                    <?php echo e($donation['event_title'] ?? 'General Donation'); ?>
                                </td>

                                <td>
                                    <?php echo number_format((float) $donation['amount'], 2); ?>
                                </td>

                                <td><?php echo e($donation['donated_at']); ?></td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="5" class="no-results">
                                No donation records available.
                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>


    <!-- FOOTER -->

    <footer class="dashboard-footer">

        Online School Alumni Management System

    </footer>

</div>

</body>

</html>
