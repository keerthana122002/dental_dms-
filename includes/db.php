<?php

$host = "localhost";
$dbname = "lpwtbvmy_dental_dms";
$username = "lpwtbvmy_dental_dms";
$password = "Best@2025"; // exact password from cPanel

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed");
}
