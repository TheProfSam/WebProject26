<?php
// dashboard.php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Access Control (Task 5) - Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_msg'] = "You must be logged in to view the dashboard.";
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = '';

// Handle Form Submissions (Task 3 & 5 CRUD Operations)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Action: Update Profile
    if (isset($_POST['update_profile'])) {
        $first_name = sanitize_input($_POST['first_name']);
        $last_name = sanitize_input($_POST['last_name']);
        
        if (!empty($first_name) && !empty($last_name)) {
            $stmt = $pdo->prepare("UPDATE users SET first_name = ?, last_name = ? WHERE id = ?");
            if ($stmt->execute([$first_name, $last_name, $user_id])) {
                $_SESSION['first_name'] = $first_name;
                $_SESSION['last_name'] = $last_name;
                $msg = "<div class='alert alert-success'>Profile updated successfully.</div>";
            } else {
                $msg = "<div class='alert alert-error'>Failed to update profile.</div>";
            }
        }
    }
    
    // Action: Change Password
    elseif (isset($_POST['change_password'])) {
        $new_password = $_POST['new_password'];
        if (strlen($new_password) >= 8) {
            $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
            if ($stmt->execute([$password_hash, $user_id])) {
                $msg = "<div class='alert alert-success'>Password changed successfully.</div>";
            } else {
                $msg = "<div class='alert alert-error'>Failed to change password.</div>";
            }
        } else {
            $msg = "<div class='alert alert-error'>Password must be at least 8 characters.</div>";
        }
    }
    
    // Action: Make Donation (Task 3)
    elseif (isset($_POST['make_donation'])) {
        $amount = filter_var($_POST['amount'], FILTER_VALIDATE_FLOAT);
        if ($amount && $amount > 0) {
            $stmt = $pdo->prepare("INSERT INTO donations (user_id, amount) VALUES (?, ?)");
            if ($stmt->execute([$user_id, $amount])) {
                $msg = "<div class='alert alert-success'>Thank you for your generous donation of $" . number_format($amount, 2) . "!</div>";
            } else {
                $msg = "<div class='alert alert-error'>Donation processing failed.</div>";
            }
        } else {
            $msg = "<div class='alert alert-error'>Invalid donation amount.</div>";
        }
    }
    
    // Action: Delete Account (Task 5)
    elseif (isset($_POST['delete_account'])) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        if ($stmt->execute([$user_id])) {
            // Unset session and redirect
            session_unset();
            session_destroy();
            session_start();
            $_SESSION['success_msg'] = "Your account has been successfully deleted. We're sorry to see you go.";
            header("Location: index.php");
            exit();
        }
    }
}

// Fetch Current User Data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Fetch Donation History & Calculate Total (Task 3)
$stmt = $pdo->prepare("SELECT * FROM donations WHERE user_id = ? ORDER BY donated_at DESC");
$stmt->execute([$user_id]);
$donations = $stmt->fetchAll();

$total_donated = 0;
foreach($donations as $donation) {
    $total_donated += $donation['amount'];
}

require_once 'includes/header.php'; 
?>
<main class="container">
    <h1 class="text-center">Member Dashboard</h1>
    
    <?php echo $msg; ?>
    
    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem; margin-top: 2rem;">
        
        <!-- Sidebar: Profile & Actions -->
        <div>
            <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: var(--shadow); margin-bottom: 2rem;">
                <h3><i class="fa-solid fa-user" style="color: var(--primary-color);"></i> My Profile</h3>
                <p style="margin-top: 1rem;"><strong>Visitor ID:</strong> <span style="background: #eee; padding: 2px 6px; border-radius: 3px; font-family: monospace;"><?php echo htmlspecialchars($user['pu_id']); ?></span></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><strong>Member Since:</strong> <?php echo date('M d, Y', strtotime($user['created_at'])); ?></p>
            </div>
            
            <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: var(--shadow); margin-bottom: 2rem;">
                <h3><i class="fa-solid fa-gear" style="color: var(--primary-color);"></i> Update Profile</h3>
                <form action="dashboard.php" method="POST" style="margin-top: 1rem;">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="first_name" class="form-control" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name" class="form-control" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-primary" style="width: 100%;">Save Changes</button>
                </form>
            </div>
            
            <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: var(--shadow); border: 1px solid #ffcdd2;">
                <h3 style="color: #c62828;"><i class="fa-solid fa-triangle-exclamation"></i> Danger Zone</h3>
                <p style="font-size: 0.85rem; margin: 1rem 0;">Permanently delete your account and all associated data.</p>
                <form action="dashboard.php" method="POST" onsubmit="return confirm('Are you absolutely sure you want to delete your account? This action cannot be undone.');">
                    <button type="submit" name="delete_account" class="btn btn-primary" style="width: 100%; background: #c62828;">Delete Account</button>
                </form>
            </div>
        </div>
        
        <!-- Main Content: Donations & Security -->
        <div>
            <!-- Donation Module -->
            <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: var(--shadow); border-top: 4px solid var(--accent-color); margin-bottom: 2rem;">
                <h2 style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
                    Make a Donation
                    <span style="color: var(--primary-color); font-size: 1.2rem;">Total Donated: $<?php echo number_format($total_donated, 2); ?></span>
                </h2>
                <p style="margin-top: 0.5rem; color: #555;">Support our campus plastic ban campaigns.</p>
                <form action="dashboard.php" method="POST" style="display: flex; gap: 1rem; align-items: flex-end; margin-top: 1rem; flex-wrap: wrap;">
                    <div class="form-group" style="flex: 1; min-width: 200px; margin-bottom: 0;">
                        <label>Amount (USD)</label>
                        <input type="number" step="0.01" min="1" name="amount" class="form-control" placeholder="e.g. 50.00" required>
                    </div>
                    <button type="submit" name="make_donation" class="btn btn-accent" style="height: 48px;">Donate Now</button>
                </form>
            </div>
            
            <!-- Donation History -->
            <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: var(--shadow); margin-bottom: 2rem;">
                <h3><i class="fa-solid fa-clock-rotate-left" style="color: var(--primary-color);"></i> Donation History</h3>
                <?php if (count($donations) > 0): ?>
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
                            <thead>
                                <tr style="background: var(--bg-light); text-align: left;">
                                    <th style="padding: 12px; border-bottom: 2px solid #ccc;">Date & Time</th>
                                    <th style="padding: 12px; border-bottom: 2px solid #ccc;">Amount</th>
                                    <th style="padding: 12px; border-bottom: 2px solid #ccc;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($donations as $donation): ?>
                                <tr>
                                    <td style="padding: 12px; border-bottom: 1px solid #eee;"><?php echo date('M d, Y H:i A', strtotime($donation['donated_at'])); ?></td>
                                    <td style="padding: 12px; border-bottom: 1px solid #eee; font-weight: bold; color: var(--primary-dark);">$<?php echo number_format($donation['amount'], 2); ?></td>
                                    <td style="padding: 12px; border-bottom: 1px solid #eee; color: var(--primary-color);"><i class="fa-solid fa-circle-check"></i> Completed</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p style="color: #666; margin-top: 1rem;">You haven't made any donations yet. Every contribution helps!</p>
                <?php endif; ?>
            </div>
            
            <!-- Security -->
            <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: var(--shadow);">
                <h3><i class="fa-solid fa-lock" style="color: var(--primary-color);"></i> Change Password</h3>
                <form action="dashboard.php" method="POST" style="margin-top: 1rem;">
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="new_password" class="form-control" minlength="8" placeholder="Minimum 8 characters" required>
                    </div>
                    <button type="submit" name="change_password" class="btn btn-primary">Update Password</button>
                </form>
            </div>
            
        </div>
    </div>
</main>

<style>
/* Responsive layout adjustment for the dashboard grid */
@media (max-width: 768px) {
    main.container > div {
        grid-template-columns: 1fr !important;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
