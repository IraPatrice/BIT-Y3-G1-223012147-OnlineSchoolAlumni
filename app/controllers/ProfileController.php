
<?php

require_once __DIR__ . '/../models/User.php';

class ProfileController {

    public static function show($userId) {
        return User::findById($userId);
    }

    public static function update($userId, $data) {
        $username = trim($data['username'] ?? '');
        $email = trim($data['email'] ?? '');

        if ($username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Please enter a valid username and email address.";
        }

        if (User::emailExistsForOtherUser($email, $userId)) {
            return "This email is already used by another account.";
        }

        if (User::updateProfile($userId, $username, $email)) {
            $_SESSION['username'] = $username;
            return true;
        }

        return "Unable to update your profile. Please try again.";
    }

    public static function changePassword($userId, $data) {
        $currentPassword = $data['current_password'] ?? '';
        $newPassword = $data['new_password'] ?? '';
        $confirmPassword = $data['confirm_password'] ?? '';

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            return "Please fill in all password fields.";
        }

        if (!User::verifyCurrentPassword($userId, $currentPassword)) {
            return "Your current password is incorrect.";
        }

        if (strlen($newPassword) < 8) {
            return "Your new password must have at least 8 characters.";
        }

        if ($newPassword !== $confirmPassword) {
            return "The new passwords do not match.";
        }

        if ($currentPassword === $newPassword) {
            return "Your new password must be different from your current password.";
        }

        if (User::updatePassword($userId, $newPassword)) {
            return true;
        }

        return "Unable to change your password. Please try again.";
    }
}
