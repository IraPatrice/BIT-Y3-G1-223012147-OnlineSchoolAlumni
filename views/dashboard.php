
<?php

require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/helpers/auth.php';

requireLogin();

// Dashboard statistics
$totalAlumni = $pdo->query(
    "SELECT COUNT(*) FROM alumni"
)->fetchColumn();

$totalEvents = $pdo->query(
    "SELECT COUNT(*) FROM events"
)->fetchColumn();

$totalDonations = $pdo->query(
    "SELECT COUNT(*) FROM donations"
)->fetchColumn();

$donationAmount = $pdo->query(
    "SELECT COALESCE(SUM(amount), 0) FROM donations"
)->fetchColumn();

$upcomingEvents = $pdo->query(
    "SELECT COUNT(*) FROM events WHERE event_date >= CURDATE()"
)->fetchColumn();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Online School Alumni System</title>

    <link rel="stylesheet" href="../public/css/style.css">
</head>

<body>

<div class="dashboard-layout">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="sidebar-brand">
            <h2>Alumni Portal</h2>
            <p>School Management System</p>
        </div>

        <nav class="sidebar-nav">

            <a class="active" href="dashboard.php">Dashboard</a>

            <a href="alumni.php">Manage Alumni</a>

            <a href="events.php">Manage Events</a>

            <a href="donations.php">Manage Donations</a>

            <a href="reports.php">Manage Reports</a>

            <a href="profile.php">My Profile</a>

            <a href="../logout.php">Logout</a>

        </nav>

        <div class="sidebar-footer">
            <p>Connecting Generations</p>
        </div>

    </aside>


    <!-- MAIN CONTENT -->

    <main class="dashboard-main">

        <header class="dashboard-header">

            <div>
                <p class="welcome-label">ONLINE SCHOOL ALUMNI SYSTEM</p>
                <h1>Dashboard</h1>
            </div>

            <div class="profile-info">

                <span class="profile-avatar">
                    <?php echo e(strtoupper(substr($_SESSION['username'], 0, 1))); ?>
                </span>

                <div>
                    <strong><?php echo e($_SESSION['username']); ?></strong>
                    <small><?php echo e($_SESSION['role']); ?></small>
                </div>

            </div>

        </header>


        <!-- WELCOME SECTION -->

        <section class="welcome-section">

            <div>

                <h2>
                    Welcome back, <?php echo e($_SESSION['username']); ?>!
                </h2>

                <p>
                    Manage your alumni community, school events
                    and donations from one place.
                </p>

            </div>

        </section>


        <!-- STATISTICS -->

        <section class="statistics-grid">

            <div class="stat-card blue-card">

                <span class="stat-label">Total Alumni</span>

                <h2><?php echo e($totalAlumni); ?></h2>

                <p>Registered alumni members</p>

            </div>


            <div class="stat-card green-card">

                <span class="stat-label">Total Donations</span>

                <h2><?php echo e($totalDonations); ?></h2>

                <p>Recorded donations</p>

            </div>


            <div class="stat-card gold-card">

                <span class="stat-label">Total Events</span>

                <h2><?php echo e($totalEvents); ?></h2>

                <p>School alumni events</p>

            </div>


            <div class="stat-card light-card">

                <span class="stat-label">Upcoming Events</span>

                <h2><?php echo e($upcomingEvents); ?></h2>

                <p>Events scheduled for the future</p>

            </div>

        </section>


        <!-- DONATION SUMMARY -->

        <section class="donation-summary">

            <h2>Donation Summary</h2>

            <p>Total donations collected</p>

            <h2>
                RWF <?php echo number_format((float) $donationAmount, 2); ?>
            </h2>

        </section>


        <!-- QUICK LINKS -->

        <section class="quick-access">

            <h2>Quick Access</h2>

            <div class="quick-links">

                <a href="alumni.php" class="quick-link">

                    <strong>Manage Alumni</strong>

                    <span>
                        Register, edit and view alumni records
                    </span>

                </a>


                <a href="events.php" class="quick-link">

                    <strong>Manage Events</strong>

                    <span>
                        Create and manage school events
                    </span>

                </a>


                <a href="donations.php" class="quick-link">

                    <strong>Manage Donations</strong>

                    <span>
                        Register and view donations
                    </span>

                </a>


                <a href="reports.php" class="quick-link">

                    <strong>Manage Reports</strong>

                    <span>
                        View alumni records, events and donation reports
                    </span>

                </a>


                <a href="profile.php" class="quick-link">

                    <strong>My Profile</strong>

                    <span>
                        View and update your account information and password
                    </span>

                </a>

            </div>

        </section>


        <!-- FOOTER -->

        <footer class="dashboard-footer">

            Online School Alumni Management System

        </footer>

    </main>

</div>

</body>
</html>
