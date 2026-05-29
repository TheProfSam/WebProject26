<?php require_once 'includes/header.php'; ?>
<main>
    <!-- Hero Slider -->
    <section class="hero-slider">
        <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1483683804023-6ccdb62f86ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
            <div class="slide-content">
                <h1>Protect Our Oceans</h1>
                <p>Join PlasticPollutions in the fight against single-use plastics.</p>
                <?php if(!isset($_SESSION['user_id'])): ?>
                    <button class="btn btn-accent" onclick="openModal('signupModal')">Sign Up Now</button>
                <?php else: ?>
                    <a href="dashboard.php" class="btn btn-accent">Go to Dashboard</a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Intro -->
    <section class="container text-center" style="padding: 4rem 5%;">
        <h2>Who We Are</h2>
        <p style="max-width: 800px; margin: 0 auto; font-size: 1.1rem; color: #555;">
            PlasticPollutions is an environmental action group at Pentecost University. We aim to reduce plastic waste and prevent harm to oceans, wildlife, and our environment. Less than 5% of plastic waste is recycled. We are here to change that.
        </p>
    </section>

    <!-- Animated Counters -->
    <section style="background: var(--primary-dark); color: white; padding: 4rem 5%;">
        <div class="container" style="display: flex; justify-content: space-around; flex-wrap: wrap; text-align: center; gap: 2rem;">
            <div class="stat-box">
                <h3 style="font-size: 3rem; color: var(--accent-color); margin-bottom: 0;">5%</h3>
                <p>Plastics Recycled Globally</p>
            </div>
            <div class="stat-box">
                <h3 style="font-size: 3rem; color: var(--accent-color); margin-bottom: 0;">8M</h3>
                <p>Tons in Oceans Annually</p>
            </div>
            <div class="stat-box">
                <h3 style="font-size: 3rem; color: var(--accent-color); margin-bottom: 0;">100+</h3>
                <p>Student Volunteers</p>
            </div>
        </div>
    </section>

    <!-- Twitter Feed Placeholder -->
    <section class="container" style="padding: 4rem 5%;">
        <h2 class="text-center" style="margin-bottom: 2rem;">Latest Updates</h2>
        <div style="background: #f9f9f9; padding: 2rem; border-radius: 10px; border: 1px solid #eee; max-width: 600px; margin: 0 auto; text-align: center; box-shadow: var(--shadow);">
            <i class="fa-brands fa-twitter fa-3x" style="color: #1DA1F2; margin-bottom: 1rem;"></i>
            <h3>Twitter Feed</h3>
            <p style="font-style: italic; color: #666; margin-top: 1rem;">"Join us this Friday for the campus clean-up! Remember to bring reusable gloves. #PlasticPollutions #PentecostUniversity"</p>
        </div>
    </section>
</main>

<style>
.hero-slider { height: 60vh; min-height: 400px; position: relative; background: #333; }
.slide { width: 100%; height: 100%; background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; position: relative; }
.slide::before { content: ''; position: absolute; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.5); }
.slide-content { position: relative; z-index: 1; text-align: center; color: white; padding: 0 20px; }
.slide-content h1 { font-size: clamp(2.5rem, 5vw, 4rem); margin-bottom: 1rem; color: white; }
.slide-content p { font-size: 1.2rem; margin-bottom: 2rem; }
.stat-box { min-width: 200px; transition: transform 0.3s ease; }
.stat-box:hover { transform: translateY(-10px); }
</style>

<?php require_once 'includes/footer.php'; ?>
