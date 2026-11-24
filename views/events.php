
<?php

require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/helpers/auth.php';
require_once __DIR__ . '/../app/helpers/csrf.php';
require_once __DIR__ . '/../app/controllers/EventController.php';

requireLogin();

$message = '';
$isAdmin = isAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    requireAdmin();

    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {

        $message = 'Invalid security token. Please try again.';

    } else {

        try {

            if (isset($_POST['delete_id'])) {

                if (EventController::destroy($_POST['delete_id'])) {
                    $message = 'Event deleted successfully!';
                } else {
                    $message = 'Event could not be deleted.';
                }

            } else {

                if (EventController::store($_POST)) {
                    $message = 'Event created successfully!';
                } else {
                    $message = 'Please enter valid event information.';
                }

            }

        } catch (PDOException $e) {

            error_log('Event management error: ' . $e->getMessage());

            $message = 'Unable to delete this event because donations may be linked to it.';

        }
    }
}

$eventList = EventController::index();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Events Management - Alumni System</title>

    <link rel="stylesheet" href="../public/css/style.css">

</head>

<body>

<div class="page-container">

    <header class="page-header">

        <div>
            <p class="welcome-label">SCHOOL COMMUNITY</p>
            <h1>Events Management</h1>
            <p>Create and manage school alumni events.</p>
        </div>

        <a href="dashboard.php" class="back-link">
            Back to Dashboard
        </a>

    </header>

    <?php if ($message): ?>

        <div class="success-message">
            <?php echo e($message); ?>
        </div>

    <?php endif; ?>

    <!-- ADD EVENT FORM: ADMIN ONLY -->

    <?php if ($isAdmin): ?>

        <section class="content-card">

            <h2>Create New Event</h2>

            <form method="POST" class="alumni-form">

                <input type="hidden"
                       name="csrf_token"
                       value="<?php echo e(generateCsrfToken()); ?>">

                <div class="form-grid">

                    <div>
                        <label>Event Title</label>

                        <input type="text"
                               name="title"
                               placeholder="Enter event title"
                               required>
                    </div>

                    <div>
                        <label>Event Date</label>

                        <input type="date"
                               name="event_date"
                               required>
                    </div>

                    <div class="full-width">
                        <label>Venue</label>

                        <input type="text"
                               name="venue"
                               placeholder="Enter event location"
                               required>
                    </div>

                    <div class="full-width">
                        <label>Description</label>

                        <textarea name="description"
                                  placeholder="Describe the event"></textarea>
                    </div>

                </div>

                <button type="submit" class="btn-primary">
                    Create Event
                </button>

            </form>

        </section>

    <?php endif; ?>

    <!-- EVENTS DISPLAY -->

    <section class="content-card">

        <div class="directory-heading">

            <div>
                <h2>Upcoming and Past Events</h2>
                <p>Explore events organized by the school alumni community.</p>
            </div>

            <span class="record-count">
                <?php echo count($eventList); ?> Events
            </span>

        </div>

        <div class="events-grid">

            <?php if (count($eventList) > 0): ?>

                <?php foreach ($eventList as $event): ?>

                    <article class="event-card">

                        <div class="event-date">
                            <span>
                                <?php echo e(date('d', strtotime($event['event_date']))); ?>
                            </span>

                            <strong>
                                <?php echo e(date('M Y', strtotime($event['event_date']))); ?>
                            </strong>
                        </div>

                        <div class="event-content">

                            <h3>
                                <?php echo e($event['title']); ?>
                            </h3>

                            <p class="event-venue">
                                <strong>Venue:</strong>
                                <?php echo e($event['venue']); ?>
                            </p>

                            <p>
                                <?php echo e($event['description'] ?: 'No event description available.'); ?>
                            </p>

                            <?php if ($isAdmin): ?>

                                <div class="event-actions">

                                    <a class="edit-link"
                                       href="edit-event.php?id=<?php echo e($event['event_id']); ?>">
                                        Edit Event
                                    </a>

                                    <form method="POST"
                                          class="delete-form"
                                          onsubmit="return confirm('Are you sure you want to delete this event?');">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?php echo e(generateCsrfToken()); ?>">

                                        <input type="hidden"
                                               name="delete_id"
                                               value="<?php echo e($event['event_id']); ?>">

                                        <button type="submit" class="delete-button">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            <?php endif; ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <p>No events have been created yet.</p>

            <?php endif; ?>

        </div>

    </section>

    <footer class="dashboard-footer">
        Online School Alumni Management System
    </footer>

</div>

</body>
</html>
