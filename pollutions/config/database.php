<?php
// config/database.php

$host = 'localhost';
$db_name = 'Pollutions';
$username = 'root'; // Default XAMPP username
$password = '';     // Default XAMPP password

try {
    // Create a new PDO instance
    $pdo = new PDO("mysql:host={$host};dbname={$db_name};charset=utf8mb4", $username, $password);
    
    // Set the PDO error mode to exception to throw errors
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set default fetch mode to associative array for easier data handling
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch(PDOException $exception) {
    // In a real production environment, you should log this to a file instead of displaying it.
    die("Database Connection Error: " . $exception->getMessage());
}
?>
