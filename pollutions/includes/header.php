<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PlasticPollutions - Reducing plastic waste and protecting our oceans. Join our action group at Pentecost University.">
    <title>PlasticPollutions | Pentecost University</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<?php 
require_once 'includes/functions.php';
$nav = get_navigation(); 
?>
<header class="navbar">
    <a href="index.php" class="logo">
        <i class="fa-solid fa-water"></i> PlasticPollutions
    </a>
    <ul class="nav-links">
        <?php foreach ($nav as $item): ?>
            <li><a href="<?php echo $item['url']; ?>"><?php echo $item['name']; ?></a></li>
        <?php endforeach; ?>
    </ul>
    <div class="nav-actions">
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php" class="btn btn-primary">Dashboard</a>
            <a href="logout.php" class="btn">Logout</a>
        <?php else: ?>
            <button class="btn btn-primary" onclick="openModal('loginModal')">Login</button>
            <button class="btn btn-accent" onclick="openModal('signupModal')">Sign Up Now</button>
        <?php endif; ?>
    </div>
</header>

<!-- Session Alerts (e.g., login errors, registration success) -->
<div class="container" style="padding-top: 1rem; padding-bottom: 0;">
    <?php if(isset($_SESSION['error_msg'])): ?>
        <div class="alert alert-error"><?php echo $_SESSION['error_msg']; unset($_SESSION['error_msg']); ?></div>
    <?php endif; ?>
    <?php if(isset($_SESSION['success_msg'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success_msg']; unset($_SESSION['success_msg']); ?></div>
    <?php endif; ?>
</div>

<!-- Sign Up Modal (Task 4) -->
<div id="signupModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('signupModal')">&times;</span>
        <h2>Join Our Cause</h2>
        <p style="margin-bottom: 1rem; font-size: 0.9rem;">Register to make donations and sign petitions.</p>
        <form action="register.php" method="POST" id="signupForm">
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required minlength="8" placeholder="Min 8 characters">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Create Account</button>
        </form>
    </div>
</div>

<!-- Login Modal -->
<div id="loginModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('loginModal')">&times;</span>
        <h2>Welcome Back</h2>
        <form action="login.php" method="POST" id="loginForm">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Login</button>
        </form>
    </div>
</div>
