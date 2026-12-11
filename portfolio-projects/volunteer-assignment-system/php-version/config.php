<?php
// Database settings for Volunteer Assignment Information System.
// Change the username and password to match your local MySQL setup.
$host = 'localhost';
$dbName = 'volunteer_assignment_db';
$username = 'root';   // XAMPP/Laragon default. Replace with your local DB user.
$password = '';       // XAMPP/Laragon default is empty. Replace with your local DB password.

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    exit('Database connection failed. Check config.php.');
}
