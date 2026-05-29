<?php
// includes/functions.php

/**
 * Sanitizes input string to prevent XSS and other injection attacks.
 * @param string $data
 * @return string
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Generates a unique Visitor Registration Number (Task 6)
 * Format: PU followed by 6 digits (e.g., PU123456)
 * @param PDO $pdo
 * @return string
 */
function generate_pu_id($pdo) {
    $is_unique = false;
    $pu_id = '';
    
    while (!$is_unique) {
        // Generate random 6-digit number
        $random_digits = sprintf("%06d", mt_rand(0, 999999));
        $pu_id = 'PU' . $random_digits;
        
        // Validate against the required format using Regular Expression (Task 6)
        if (preg_match('/^PU[0-9]{6}$/', $pu_id)) {
            // Check uniqueness in database
            $stmt = $pdo->prepare("SELECT id FROM users WHERE pu_id = :pu_id");
            $stmt->execute(['pu_id' => $pu_id]);
            
            if ($stmt->rowCount() == 0) {
                $is_unique = true;
            }
        }
    }
    
    return $pu_id;
}

/**
 * Returns the navigation structure for the site.
 * Primary items are always visible.
 * Secondary items are visible on desktop or hidden in the "More" dropdown on mobile.
 */
function get_navigation() {
    return [
        ['name' => 'Home', 'url' => 'index.php'],
        ['name' => 'What to Do', 'url' => 'what_to_do.php'],
        ['name' => 'Campaigns', 'url' => 'campaigns.php'],
        ['name' => 'Strategy', 'url' => 'strategy.php'],
        ['name' => 'Latest on Plastic', 'url' => 'latest.php'],
        ['name' => 'FAQ & Questions', 'url' => 'question.php'],
        ['name' => 'Developers', 'url' => 'developers.php'],
        ['name' => 'How to Help', 'url' => 'how_to_help.php'],
        ['name' => 'Contact Us', 'url' => 'contact.php'],
    ];
}

/**
 * Returns developer profile information.
 */
function get_developer_info() {
    return [
        'name' => 'Nuamah Samuel Junior',
        'role' => 'Lead Fullstack Developer',
        'description' => 'Web Developer, System Administrator, Networking Expert, and Cyber Security Enthusiast based at Pentecost University.',
        'image' => 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?ixlib=rb-4.0.3&auto=format&fit=crop&w=250&q=80',
        'whatsapp' => '233553202361'
    ];
}

/**
 * Checks if a user is locked out due to too many failed attempts (Task 2)
 * @param PDO $pdo
 * @param string $email
 * @return bool
 */
function is_user_locked_out($pdo, $email) {
    $stmt = $pdo->prepare("SELECT locked_until FROM login_attempts WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $row = $stmt->fetch();
    
    if ($row && $row['locked_until'] !== null) {
        $locked_until = strtotime($row['locked_until']);
        $current_time = time();
        
        if ($current_time < $locked_until) {
            return true; // Still locked out
        } else {
            // Lockout period expired, reset attempts
            $reset_stmt = $pdo->prepare("UPDATE login_attempts SET attempts = 0, locked_until = NULL WHERE email = :email");
            $reset_stmt->execute(['email' => $email]);
            return false;
        }
    }
    return false;
}

/**
 * Records a failed login attempt (Task 2)
 * @param PDO $pdo
 * @param string $email
 * @return void
 */
function record_failed_login($pdo, $email) {
    $stmt = $pdo->prepare("SELECT attempts FROM login_attempts WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $row = $stmt->fetch();
    
    if ($row) {
        $attempts = $row['attempts'] + 1;
        $locked_until = null;
        
        // If 3 or more attempts, lock out for 3 minutes (180 seconds)
        if ($attempts >= 3) {
            $locked_until = date('Y-m-d H:i:s', time() + (3 * 60));
        }
        
        $update_stmt = $pdo->prepare("UPDATE login_attempts SET attempts = :attempts, last_attempt = CURRENT_TIMESTAMP, locked_until = :locked_until WHERE email = :email");
        $update_stmt->execute([
            'attempts' => $attempts,
            'locked_until' => $locked_until,
            'email' => $email
        ]);
    } else {
        // First failed attempt
        $insert_stmt = $pdo->prepare("INSERT INTO login_attempts (email, attempts) VALUES (:email, 1)");
        $insert_stmt->execute(['email' => $email]);
    }
}

/**
 * Resets failed login attempts upon successful login
 * @param PDO $pdo
 * @param string $email
 * @return void
 */
function reset_login_attempts($pdo, $email) {
    $stmt = $pdo->prepare("UPDATE login_attempts SET attempts = 0, locked_until = NULL WHERE email = :email");
    $stmt->execute(['email' => $email]);
}
?>
