
<?php

require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/helpers/auth.php';
require_once __DIR__ . '/../app/helpers/csrf.php';
require_once __DIR__ . '/../app/controllers/DonationController.php';
require_once __DIR__ . '/../app/models/Alumni.php';
require_once __DIR__ . '/../app/models/Event.php';

requireLogin();
requireAdmin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid donation ID.');
}

$donation = DonationController::show($id);

if (!$donation) {
    http_response_code(404);
    exit('Donation not found.');
}

$alumniList = Alumni::getAll();
$eventList = Event::getAll();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {

        $message = 'Invalid security token. Please try again.';

    } else {

        try {

            if (DonationController::update($id, $_POST)) {
                header('Location: donations.php');
                exit;
            } else {
                $message = 'Please enter valid donation information.';
            }

        } catch (PDOException $e) {

            error_log('Donation update error: ' . $e->getMessage());

            $message = 'Unable to update the donation. Please try again.';
        }
    }

    $donation = array_merge($donation, $_POST);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Donation - Alumni Management System</title>

    <link rel="stylesheet" href="../public/css/style.css">

</head>

<body>

<div class="page-container">

    <header class="page-header">

        <div>
            <p class="welcome-label">SCHOOL COMMUNITY</p>
            <h1>Edit Donation</h1>
            <p>Update the information for this alumni donation.</p>
        </div>

        <a href="donations.php" class="back-link">
            Back to Donations
        </a>

    </header>

    <?php if ($message): ?>

        <div class="success-message">
            <?php echo e($message); ?>
        </div>

    <?php endif; ?>

    <section class="content-card">

        <h2>Update Donation Information</h2>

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

                            <option
                                value="<?php echo e($alumni['alumni_id']); ?>"
                                <?php echo ((string) $donation['alumni_id'] === (string) $alumni['alumni_id']) ? 'selected' : ''; ?>
                            >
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

                            <option
                                value="<?php echo e($event['event_id']); ?>"
                                <?php echo ((string) ($donation['event_id'] ?? '') === (string) $event['event_id']) ? 'selected' : ''; ?>
                            >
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
                        value="<?php echo e($donation['amount']); ?>"
                        required
                    >

                </div>

            </div>

            <button type="submit" class="btn-primary">
                Update Donation
            </button>

        </form>

    </section>

</div>

</body>
</html>
