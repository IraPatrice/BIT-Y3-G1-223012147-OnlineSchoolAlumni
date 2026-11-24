
<?php

require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/helpers/auth.php';
require_once __DIR__ . '/../app/helpers/csrf.php';
require_once __DIR__ . '/../app/controllers/EventController.php';

requireLogin();
requireAdmin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid event ID.');
}

$event = EventController::show($id);

if (!$event) {
    http_response_code(404);
    exit('Event not found.');
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {

        http_response_code(403);
        $message = 'Invalid security token. Please try again.';

    } else {

        try {

            if (EventController::update($id, $_POST)) {
                header('Location: events.php');
                exit;
            } else {
                $message = 'Please enter valid event information.';
            }

        } catch (PDOException $e) {

            error_log('Event update error: ' . $e->getMessage());

            $message = 'Unable to update the event. Please try again.';
        }
    }

    $event = array_merge($event, $_POST);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Event - Alumni Management System</title>

    <link rel="stylesheet" href="../public/css/style.css">

</head>

<body>

<div class="page-container">

    <header class="page-header">
        <div>
            <p class="welcome-label">SCHOOL COMMUNITY</p>
            <h1>Edit Event</h1>
            <p>Update the information for this alumni event.</p>
        </div>

        <a href="events.php" class="back-link">
            Back to Events
        </a>
    </header>

    <?php if ($message): ?>
        <div class="success-message">
            <?php echo e($message); ?>
        </div>
    <?php endif; ?>

    <section class="content-card">

        <h2>Update Event Information</h2>

        <form method="POST" class="alumni-form">

            <input type="hidden"
                   name="csrf_token"
                   value="<?php echo e(generateCsrfToken()); ?>">

            <div class="form-grid">

                <div>
                    <label>Event Title</label>
                    <input type="text"
                           name="title"
                           value="<?php echo e($event['title']); ?>"
                           required>
                </div>

                <div>
                    <label>Event Date</label>
                    <input type="date"
                           name="event_date"
                           value="<?php echo e($event['event_date']); ?>"
                           required>
                </div>

                <div class="full-width">
                    <label>Venue</label>
                    <input type="text"
                           name="venue"
                           value="<?php echo e($event['venue']); ?>"
                           required>
                </div>

                <div class="full-width">
                    <label>Description</label>
                    <textarea name="description"><?php echo e($event['description']); ?></textarea>
                </div>

            </div>

            <button type="submit" class="btn-primary">
                Update Event
            </button>

        </form>

    </section>

</div>

</body>
</html>
