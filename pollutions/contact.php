<?php 
require_once 'config/database.php';
require_once 'includes/functions.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $subject = sanitize_input($_POST['subject']);
    $message = sanitize_input($_POST['message']);
    
    if(!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $message]);
            $msg = "<div class='alert alert-success'>Thank you! Your message has been sent successfully.</div>";
        } catch(PDOException $e) {
            $msg = "<div class='alert alert-error'>Sorry, a database error occurred. Try again later.</div>";
        }
    } else {
        $msg = "<div class='alert alert-error'>Please fill in all fields.</div>";
    }
}
require_once 'includes/header.php'; 
?>
<main class="container" style="max-width: 600px;">
    <h1 class="text-center">Contact Us</h1>
    <p class="text-center" style="margin-bottom: 2rem;">Have questions or want to partner with us? Send us a message.</p>
    
    <?php echo $msg; ?>
    
    <form action="contact.php" method="POST" style="background: white; padding: 2rem; border-radius: 10px; box-shadow: var(--shadow);">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Subject</label>
            <input type="text" name="subject" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Message</label>
            <textarea name="message" class="form-control" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
    </form>
</main>
<?php require_once 'includes/footer.php'; ?>
