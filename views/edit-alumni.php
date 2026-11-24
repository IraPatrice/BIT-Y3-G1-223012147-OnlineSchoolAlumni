
<?php

require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/helpers/auth.php';
require_once __DIR__ . '/../app/helpers/csrf.php';
require_once __DIR__ . '/../app/controllers/AlumniController.php';

requireLogin();
requireAdmin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(400);
    exit('Invalid alumni ID.');
}

$alumnus = AlumniController::show($id);

if (!$alumnus) {
    http_response_code(404);
    exit('Alumnus not found.');
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $message = 'Invalid security token. Please try again.';
    } else {
        try {
            if (AlumniController::update($id, $_POST)) {
                header('Location: alumni.php');
                exit;
            } else {
                $message = 'Please enter valid information.';
            }
        } catch (PDOException $e) {
            error_log('Alumni update error: ' . $e->getMessage());

            $message = 'Unable to update alumnus. Check whether the email is already registered.';
        }
    }

    $alumnus = array_merge($alumnus, $_POST);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Alumni</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>

    <h1>Edit Alumni Information</h1>

    <p><?php echo e($message); ?></p>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?php echo e(generateCsrfToken()); ?>">

        <label>Full Name:</label>
        <input type="text" name="full_name"
               value="<?php echo e($alumnus['full_name']); ?>" required>

        <label>Graduation Year:</label>
        <input type="number" name="graduation_year"
               min="1901" max="2155"
               value="<?php echo e($alumnus['graduation_year']); ?>" required>

        <label>Course:</label>
        <input type="text" name="course"
               value="<?php echo e($alumnus['course']); ?>" required>

        <label>Phone:</label>
        <input type="text" name="phone"
               value="<?php echo e($alumnus['phone']); ?>">

        <label>Email:</label>
        <input type="email" name="email"
               value="<?php echo e($alumnus['email']); ?>" required>

        <button type="submit">Update Alumni</button>

    </form>

    <p><a href="alumni.php">Back to Alumni List</a></p>

</body>
</html>
