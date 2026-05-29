<?php require_once 'includes/header.php'; ?>
<main class="container">
    <h1 class="text-center">What to Do About Plastic</h1>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 3rem;">
        <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: var(--shadow);">
            <h2><i class="fa-solid fa-earth-americas" style="color: var(--primary-color);"></i> The Impact</h2>
            <p>Single-use plastics clog our waterways, harm marine life, and break down into microplastics that enter the food chain and eventually our bodies.</p>
        </div>
        
        <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: var(--shadow);">
            <h2><i class="fa-solid fa-recycle" style="color: var(--primary-color);"></i> Recycling Methods</h2>
            <p>Ensure plastics are clean and dry before recycling. Know your local recycling codes (numbers 1-7) to understand exactly what can be processed in your municipal area.</p>
        </div>
    </div>
    
    <div class="text-center" style="margin-top: 4rem; padding: 4rem 2rem; background: var(--white); border-top: 4px solid var(--primary-color); border-radius: 10px; box-shadow: var(--shadow);">
        <h2>Take Action Today</h2>
        <p style="margin-bottom: 2rem; max-width: 600px; margin-left: auto; margin-right: auto;">Support our initiatives at Pentecost University by making a donation or signing our petition for stricter plastic regulations on campus.</p>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php" class="btn btn-primary">Make a Donation</a>
        <?php else: ?>
            <button class="btn btn-primary" onclick="openModal('signupModal')">Sign Up to Donate</button>
        <?php endif; ?>
    </div>
</main>
<?php require_once 'includes/footer.php'; ?>
