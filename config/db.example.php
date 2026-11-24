
<?php

// Example database configuration.
// Copy this file to db.php and update the credentials.

$host = "127.0.0.1";
$port = "3307";
$dbname = "alumni_management";
$username = "your_database_username";
$password = "your_database_password";

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {

    error_log("Database connection failed: " . $e->getMessage());

    http_response_code(500);
    exit("A database connection error occurred. Please try again later.");
}
