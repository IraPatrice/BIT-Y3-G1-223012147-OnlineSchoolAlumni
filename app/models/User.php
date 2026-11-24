
<?php

require_once __DIR__ . '/../../config/db.php';

class User {

    public static function findByEmail($email) {
        global $pdo;

        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function findById($userId) {
        global $pdo;

        $sql = "SELECT user_id, username, email, role
                FROM users WHERE user_id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($username, $email, $password, $role = 'alumni') {
        global $pdo;

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username, email, password_hash, role)
                VALUES (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            $username,
            $email,
            $passwordHash,
            $role
        ]);
    }

    public static function updateProfile($userId, $username, $email) {
        global $pdo;

        $sql = "UPDATE users
                SET username = ?, email = ?
                WHERE user_id = ?";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            $username,
            $email,
            $userId
        ]);
    }

    public static function updatePassword($userId, $newPassword) {
        global $pdo;

        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);

        $sql = "UPDATE users
                SET password_hash = ?
                WHERE user_id = ?";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            $passwordHash,
            $userId
        ]);
    }

    public static function emailExistsForOtherUser($email, $userId) {
        global $pdo;

        $sql = "SELECT user_id FROM users
                WHERE email = ? AND user_id != ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email, $userId]);

        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    public static function verifyCurrentPassword($userId, $password) {
        global $pdo;

        $sql = "SELECT password_hash FROM users WHERE user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user && password_verify($password, $user['password_hash']);
    }
}
