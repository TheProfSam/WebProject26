<?php
// login.php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $_SESSION['error_msg'] = "Email and password are required.";
        header("Location: index.php");
        exit();
    }

    // Check if user is currently locked out (Task 2)
    if (is_user_locked_out($pdo, $email)) {
        $_SESSION['error_msg'] = "Account locked due to multiple failed login attempts. Please try again after 3 minutes.";
        header("Location: index.php");
        exit();
    }

    // Proceed to check credentials
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        // Successful login
        reset_login_attempts($pdo, $email); // Reset attempts on success
        
        // Start user session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['pu_id'] = $user['pu_id'];
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['last_name'] = $user['last_name'];
        
        $_SESSION['success_msg'] = "Welcome back, " . $user['first_name'] . "!";
        header("Location: dashboard.php");
        exit();
    } else {
        // Failed login attempt
        record_failed_login($pdo, $email); // Record the failure
        
        $_SESSION['error_msg'] = "Invalid email or password.";
        header("Location: index.php");
        exit();
    }
} else {
    // Redirect if accessed directly
    header("Location: index.php");
    exit();
}
?>
