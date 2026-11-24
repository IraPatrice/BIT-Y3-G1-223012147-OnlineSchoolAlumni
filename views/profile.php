
<?php

require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/helpers/auth.php';
require_once __DIR__ . '/../app/helpers/csrf.php';
require_once __DIR__ . '/../app/controllers/ProfileController.php';

requireLogin();

$userId = $_SESSION['user_id'];
$message = '';
$messageType = '';

$user = ProfileController::show($userId);

if (!$user) {
    exit('User account not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $message = 'Invalid security token. Please try again.';
        $messageType = 'error';

    } else {

        if (isset($_POST['update_profile'])) {

            $result = ProfileController::update($userId, $_POST);

            if ($result === true) {
                $message = 'Profile updated successfully!';
                $messageType = 'success';
            } else {
                $message = $result;
                $messageType = 'error';
            }

        } elseif (isset($_POST['change_password'])) {

            $result = ProfileController::changePassword($userId, $_POST);

            if ($result === true) {
                $message = 'Password changed successfully!';
                $messageType = 'success';
            } else {
                $message = $result;
                $messageType = 'error';
            }
        }
    }

    $user = ProfileController::show($userId);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile - Alumni Management System</title>

    <link rel="stylesheet" href="../public/css/style.css">

    <style>
        .profile-container {
            max-width: 950px;
            margin: 30px auto;
        }

        .profile-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .profile-card {
            background: #ffffff;
            padding: 28px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            margin-bottom: 25px;
        }

        .profile-card h2 {
            color: #1E3A8A;
            margin-bottom: 8px;
        }

        .profile-card > p {
            color: #64748b;
            margin-bottom: 22px;
        }

        .profile-form {
            max-width: 100%;
            padding: 0;
            border: none;
            box-shadow: none;
            background: transparent;
        }

        .profile-form label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
        }

        .profile-form input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            margin-bottom: 18px;
            box-sizing: border-box;
        }

        .profile-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .profile-detail {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
        }

        .profile-detail span {
            display: block;
            color: #64748b;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .profile-detail strong {
            color: #1e293b;
            overflow-wrap: anywhere;
        }

        .profile-message {
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .profile-message.success {
            background: #dcfce7;
            color: #166534;
        }

        .profile-message.error {
            background: #fee2e2;
            color: #991b1b;
        }

        @media (max-width: 600px) {
            .profile-details {
                grid-template-columns: 1fr;
            }

            .profile-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="page-container profile-container">

    <header class="profile-header">
        <div>
            <p class="welcome-label">ACCOUNT MANAGEMENT</p>
            <h1>My Profile</h1>
            <p>View and manage your account information.</p>
        </div>

        <a href="dashboard.php" class="back-link">
            Back to Dashboard
        </a>
    </header>

    <?php if ($message): ?>
        <div class="profile-message <?php echo e($messageType); ?>">
            <?php echo e($message); ?>
        </div>
    <?php endif; ?>

    <section class="profile-card">

        <h2>Account Information</h2>
        <p>Your registered information and account role.</p>

        <div class="profile-details">

            <div class="profile-detail">
                <span>User ID</span>
                <strong><?php echo e($user['user_id']); ?></strong>
            </div>

            <div class="profile-detail">
                <span>Account Role</span>
                <strong><?php echo e(ucfirst($user['role'])); ?></strong>
            </div>

        </div>

        <form method="POST" class="profile-form">

            <input type="hidden" name="csrf_token"
                   value="<?php echo e(generateCsrfToken()); ?>">

            <input type="hidden" name="update_profile" value="1">

            <label>Username</label>
            <input type="text" name="username"
                   value="<?php echo e($user['username']); ?>" required>

            <label>Email Address</label>
            <input type="email" name="email"
                   value="<?php echo e($user['email']); ?>" required>

            <button type="submit" class="btn-primary">
                Update Profile
            </button>

        </form>

    </section>

    <section class="profile-card">

        <h2>Change Password</h2>
        <p>Use your current password to create a new password.</p>

        <form method="POST" class="profile-form">

            <input type="hidden" name="csrf_token"
                   value="<?php echo e(generateCsrfToken()); ?>">

            <input type="hidden" name="change_password" value="1">

            <label>Current Password</label>
            <input type="password" name="current_password"
                   placeholder="Enter current password" required>

            <label>New Password</label>
            <input type="password" name="new_password"
                   placeholder="At least 8 characters" minlength="8" required>

            <label>Confirm New Password</label>
            <input type="password" name="confirm_password"
                   placeholder="Confirm new password" minlength="8" required>

            <button type="submit" class="btn-primary">
                Change Password
            </button>

        </form>

    </section>

    <footer class="dashboard-footer">
        Online School Alumni Management System
    </footer>

</div>

</body>
</html>
