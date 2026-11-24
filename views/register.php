
<?php
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/helpers/csrf.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token. Please try again.';
    } else {
        $result = AuthController::register($_POST);

        if ($result === true) {
            $success = 'Registration successful! You can now login.';
        } else {
            $error = $result;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Alumni Management System</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>

    <h1>Online School Alumni Management System</h1>
    <h2>Create an Account</h2>

    <?php if ($error): ?>
        <p><?php echo e($error); ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p><?php echo e($success); ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="csrf_token"
               value="<?php echo e(generateCsrfToken()); ?>">

        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" minlength="8" required>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>

</body>
</html>
