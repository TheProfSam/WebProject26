<?php
// register.php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input
    $first_name = sanitize_input($_POST['first_name']);
    $last_name = sanitize_input($_POST['last_name']);
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password']; // Don't sanitize password before hashing

    // Validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        $_SESSION['error_msg'] = "All fields are required.";
        header("Location: index.php");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error_msg'] = "Invalid email format.";
        header("Location: index.php");
        exit();
    }

    if (strlen($password) < 8) {
        $_SESSION['error_msg'] = "Password must be at least 8 characters long.";
        header("Location: index.php");
        exit();
    }

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    if ($stmt->rowCount() > 0) {
        $_SESSION['error_msg'] = "An account with this email already exists.";
        header("Location: index.php");
        exit();
    }

    // Generate unique PU ID (Task 6)
    $pu_id = generate_pu_id($pdo);

    // Hash the password securely
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    try {
        // Insert user into database
        $insert_stmt = $pdo->prepare("INSERT INTO users (pu_id, first_name, last_name, email, password_hash) VALUES (:pu_id, :first_name, :last_name, :email, :password_hash)");
        $insert_stmt->execute([
            'pu_id' => $pu_id,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'password_hash' => $password_hash
        ]);

        $_SESSION['success_msg'] = "Registration successful! Your unique ID is {$pu_id}. You can now log in.";
        header("Location: index.php");
        exit();

    } catch (PDOException $e) {
        $_SESSION['error_msg'] = "Registration failed. Please try again later.";
        header("Location: index.php");
        exit();
    }
} else {
    // Redirect if accessed directly
    header("Location: index.php");
    exit();
}
?>
