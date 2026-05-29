<?php require_once 'includes/header.php'; ?>
<main class="container">
    <h1 class="text-center" style="margin-bottom: 2rem;">Our Strategy</h1>
    <p class="text-center" style="max-width: 800px; margin: 0 auto 3rem; font-size: 1.1rem;">
        At PlasticPollutions, our approach is multifaceted. We believe that to truly combat the crisis of plastic waste, we must act locally at Pentecost University while thinking globally. Here is our three-pillar strategy.
    </p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: var(--shadow); border-top: 4px solid var(--primary-color);">
            <div style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;"><i class="fa-solid fa-graduation-cap"></i></div>
            <h2>1. Education & Awareness</h2>
            <p>We conduct regular workshops, seminars, and awareness campaigns on campus to educate students and faculty about the environmental impacts of single-use plastics and the importance of sustainable alternatives.</p>
        </div>

        <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: var(--shadow); border-top: 4px solid var(--secondary-color);">
            <div style="font-size: 3rem; color: var(--secondary-color); margin-bottom: 1rem;"><i class="fa-solid fa-recycle"></i></div>
            <h2>2. Action & Management</h2>
            <p>We organize campus-wide clean-up drives, establish dedicated recycling bins across Pentecost University, and work with local recycling facilities to ensure collected waste is properly processed.</p>
        </div>

        <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: var(--shadow); border-top: 4px solid var(--accent-color);">
            <div style="font-size: 3rem; color: var(--accent-color); margin-bottom: 1rem;"><i class="fa-solid fa-handshake-angle"></i></div>
            <h2>3. Policy & Advocacy</h2>
            <p>Through our petition system and active lobbying, we advocate for stricter regulations on single-use plastics within the university premises, aiming for a complete ban on non-biodegradable packaging.</p>
        </div>
    </div>
    
    <div class="text-center" style="margin-top: 4rem; padding: 3rem; background: var(--primary-dark); color: white; border-radius: 10px;">
        <h2 style="color: white;">Join Our Strategic Initiative</h2>
        <p style="margin-bottom: 1.5rem;">Your participation is crucial to our success. Register to join our campaigns and help us implement our strategy.</p>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="campaigns.php" class="btn btn-accent">View Active Campaigns</a>
        <?php else: ?>
            <button class="btn btn-accent" onclick="openModal('signupModal')">Sign Up Now</button>
        <?php endif; ?>
    </div>
</main>
<?php require_once 'includes/footer.php'; ?>
