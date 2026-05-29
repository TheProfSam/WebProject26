<?php
// includes/footer.php
// Implement simple visitor counter logic (Task 4)
$counter_file = __DIR__ . '/../visitor_count.txt';
if (!file_exists($counter_file)) {
    file_put_contents($counter_file, 0);
}
$visitor_count = (int)file_get_contents($counter_file);
if (!isset($_SESSION['visited'])) {
    $_SESSION['visited'] = true;
    $visitor_count++;
    file_put_contents($counter_file, $visitor_count);
}
require_once 'includes/functions.php';
$dev = get_developer_info(); 
$nav = get_navigation();
?>
<footer style="margin-top: auto;">
    <!-- Developer Info Placeholder -->
    <div class="footer-developer" style="display: flex; align-items: center; gap: 1rem; background: rgba(0,0,0,0.2); padding: 10px; border-radius: 8px;">
        <img src="<?php echo $dev['image']; ?>" alt="Developer Profile" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid var(--accent-color);">
        <div>
            <h4 style="font-size: 0.9rem; margin: 0; color: var(--white);"><?php echo $dev['name']; ?></h4>
            <p style="font-size: 0.75rem; color: #ccc; margin: 0; max-width: 150px;"><?php echo str_replace(', ', '<br>', $dev['role']); ?></p>
        </div>
    </div>
    
    <div class="footer-info">
        <h3><i class="fa-solid fa-water"></i> PlasticPollutions</h3>
        <p style="font-size: 0.9rem; margin-top: 0.5rem;">Pentecost University Environmental Action Group.</p>
        <p style="font-size: 0.8rem; margin-top: 1rem; color: #ccc;">&copy; <?php echo date("Y"); ?> All Rights Reserved.</p>
    </div>
    
    <div class="footer-links">
        <h4 style="margin-bottom: 0.5rem; color: var(--white); font-size: 1rem;">Quick Links</h4>
        <ul style="list-style: none; padding: 0; font-size: 0.85rem; display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.3rem 1.5rem;">
            <?php foreach ($nav as $item): ?>
                <li><a href="<?php echo $item['url']; ?>"><?php echo $item['name']; ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
    
    <!-- Social Media Integration (Task 4) -->
    <div class="footer-socials">
        <a href="#" aria-label="Twitter"><i class="fa-brands fa-twitter fa-2x"></i></a>
        <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook fa-2x"></i></a>
        <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram fa-2x"></i></a>
        <a href="https://wa.me/<?php echo $dev['whatsapp']; ?>?text=Hi%20Samuel!%20I%20have%20a%20question%20about%20your%20web%20development%20work." aria-label="WhatsApp" target="_blank"><i class="fa-brands fa-whatsapp fa-2x" style="color: #25D366;"></i></a>
    </div>
    
    <!-- Visitor Counter (Task 4) -->
    <div class="footer-stats" style="text-align: right;">
        <p style="font-size: 0.9rem;">Total Visitors</p>
        <strong style="font-size: 1.5rem; color: var(--accent-color);"><?php echo number_format($visitor_count); ?></strong>
    </div>
</footer>

<!-- Cookie Notification Banner (Task 4) -->
<div id="cookieBanner" class="cookie-banner">
    <h4>We Value Your Privacy</h4>
    <p style="font-size: 0.85rem; margin: 10px 0;">We use cookies to enhance your browsing experience, serve personalized content, and analyze our traffic.</p>
    <div style="display: flex; gap: 10px;">
        <button class="btn btn-primary" onclick="acceptCookies()">Accept</button>
        <button class="btn" style="border: 1px solid #ccc; background: white; color: #333;" onclick="declineCookies()">Learn More</button>
    </div>
</div>

<script src="js/main.js"></script>
</body>
</html>
