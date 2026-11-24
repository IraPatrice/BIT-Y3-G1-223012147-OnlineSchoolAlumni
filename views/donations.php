
<?php

require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/helpers/auth.php';
require_once __DIR__ . '/../app/helpers/csrf.php';
require_once __DIR__ . '/../app/controllers/DonationController.php';
require_once __DIR__ . '/../app/models/Alumni.php';
require_once __DIR__ . '/../app/models/Event.php';

requireLogin();

$isAdmin = isAdmin();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Only administrators can delete donations
    if (isset($_POST['delete_id']) && !$isAdmin) {
        http_response_code(403);
        exit('Access denied. Admins only.');
    }

    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {

        $message = 'Invalid security token. Please try again.';

    } else {

        try {

            if (isset($_POST['delete_id'])) {

                if (DonationController::destroy($_POST['delete_id'])) {
                    $message = 'Donation deleted successfully!';
                } else {
                    $message = 'Donation could not be deleted.';
                }

            } elseif (DonationController::store($_POST)) {

                $message = 'Donation registered successfully!';

            } else {

                $message = 'Please enter valid donation information.';

            }

        } catch (PDOException $e) {

            error_log('Donation operation error: ' . $e->getMessage());

            $message = 'Unable to complete the operation.';

        }
    }
}

$donationList = DonationController::index();
$alumniList = Alumni::getAll();
$eventList = Event::getAll();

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

    <title>Donations Management - Alumni System</title>

    <link rel="stylesheet" href="../public/css/style.css">

</head>

<body>

<div class="page-container">

    <!-- PAGE HEADER -->

    <header class="page-header">

        <div>

            <p class="welcome-label">SCHOOL COMMUNITY</p>

            <h1>Donations Management</h1>

            <p>Manage and monitor contributions from school alumni.</p>

        </div>

        <a href="dashboard.php" class="back-link">
            Back to Dashboard
        </a>

    </header>


    <!-- MESSAGE -->

    <?php if ($message): ?>

        <div class="success-message">
            <?php echo e($message); ?>
        </div>

    <?php endif; ?>


    <!-- DONATION STATISTICS -->

    <section class="statistics-grid">

        <div class="stat-card blue-card">

            <span class="stat-label">Total Donations</span>

            <h2>
                <?php echo count($donationList); ?>
            </h2>

            <p>Registered contributions</p>

        </div>


        <div class="stat-card green-card">

            <span class="stat-label">Total Amount</span>

            <h2>
                <?php echo number_format($totalDonations, 2); ?>
            </h2>

            <p>Rwandan Francs (RWF)</p>

        </div>


        <div class="stat-card gold-card">

            <span class="stat-label">Available Alumni</span>

            <h2>
                <?php echo count($alumniList); ?>
            </h2>

            <p>Registered alumni members</p>

        </div>


        <div class="stat-card light-card">

            <span class="stat-label">Available Events</span>

            <h2>
                <?php echo count($eventList); ?>
            </h2>

            <p>School community events</p>

        </div>

    </section>


    <!-- REGISTER DONATION -->

    <section class="content-card">

        <h2>Register New Donation</h2>

        <p>
            Record a financial contribution made by an alumni member.
        </p>

        <form method="POST" class="alumni-form">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo e(generateCsrfToken()); ?>"
            >

            <div class="form-grid">

                <div>

                    <label for="alumni_id">Select Alumni</label>

                    <select name="alumni_id" id="alumni_id" required>

                        <option value="">Choose Alumni</option>

                        <?php foreach ($alumniList as $alumni): ?>

                            <option value="<?php echo e($alumni['alumni_id']); ?>">

                                <?php echo e($alumni['full_name']); ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div>

                    <label for="event_id">Select Event (Optional)</label>

                    <select name="event_id" id="event_id">

                        <option value="">General Donation</option>

                        <?php foreach ($eventList as $event): ?>

                            <option value="<?php echo e($event['event_id']); ?>">

                                <?php echo e($event['title']); ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="full-width">

                    <label for="amount">Donation Amount (RWF)</label>

                    <input
                        type="number"
                        name="amount"
                        id="amount"
                        min="0.01"
                        step="0.01"
                        placeholder="Enter donation amount"
                        required
                    >

                </div>

            </div>

            <button type="submit" class="btn-primary">
                Register Donation
            </button>

        </form>

    </section>


    <!-- DONATIONS DIRECTORY -->

    <section class="content-card">

        <div class="directory-heading">

            <div>

                <h2>Registered Donations</h2>

                <p>
                    View and manage contributions from alumni members.
                </p>

            </div>

            <span class="record-count">

                <?php echo count($donationList); ?> Donations

            </span>

        </div>


        <div class="table-wrapper">

            <table id="donationsTable">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Alumni Name</th>

                        <th>Event</th>

                        <th>Amount (RWF)</th>

                        <th>Donation Date</th>

                        <?php if ($isAdmin): ?>
                            <th>Action</th>
                        <?php endif; ?>

                    </tr>

                </thead>


                <tbody>

                    <?php if (count($donationList) > 0): ?>

                        <?php foreach ($donationList as $donation): ?>

                            <tr>

                                <td>
                                    <?php echo e($donation['donation_id']); ?>
                                </td>

                                <td>
                                    <?php echo e($donation['full_name']); ?>
                                </td>

                                <td>
                                    <?php echo e($donation['event_title'] ?? 'General Donation'); ?>
                                </td>

                                <td>
                                    <strong>
                                        <?php echo number_format((float) $donation['amount'], 2); ?>
                                    </strong>
                                </td>

                                <td>
                                    <?php echo e($donation['donated_at']); ?>
                                </td>

                                <?php if ($isAdmin): ?>

                                    <td class="action-cell">

                                        <!-- EDIT BUTTON -->

                                        <a
                                            href="edit-donation.php?id=<?php echo e($donation['donation_id']); ?>"
                                            class="back-link"
                                        >
                                            Edit
                                        </a>


                                        <!-- DELETE BUTTON -->

                                        <form
                                            method="POST"
                                            class="delete-form"
                                            onsubmit="return confirm('Are you sure you want to delete this donation?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?php echo e(generateCsrfToken()); ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="delete_id"
                                                value="<?php echo e($donation['donation_id']); ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="delete-button"
                                            >
                                                Delete
                                            </button>

                                        </form>

                                    </td>

                                <?php endif; ?>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="<?php echo $isAdmin ? 6 : 5; ?>" class="no-results">

                                No donations have been registered yet.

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
