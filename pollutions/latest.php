<?php require_once 'includes/header.php'; ?>
<main class="container">
    <h1 class="text-center" style="margin-bottom: 1rem;">Latest on Plastic</h1>
    <p class="text-center" style="max-width: 600px; margin: 0 auto 3rem; color: #666;">
        Stay updated with the newest developments, research, and news regarding plastic pollution locally and globally.
    </p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
        
        <!-- News Article 1 -->
        <article style="background: white; border-radius: 10px; overflow: hidden; box-shadow: var(--shadow);">
            <img src="https://images.unsplash.com/photo-1621451537084-482c73073e0f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Ocean Cleanup" style="width: 100%; height: 200px; object-fit: cover;">
            <div style="padding: 1.5rem;">
                <span style="background: var(--accent-color); color: white; padding: 0.2rem 0.5rem; border-radius: 3px; font-size: 0.8rem; font-weight: bold;">Global</span>
                <h3 style="margin: 1rem 0 0.5rem;">Major Ocean Cleanup Initiative Removes 100 Tons of Plastic</h3>
                <p style="font-size: 0.9rem; color: #555; margin-bottom: 1rem;">Recent efforts in the Pacific patch have yielded record-breaking results, highlighting the effectiveness of new collection technologies.</p>
                <a href="#" class="btn btn-primary" style="padding: 0.4rem 1rem; font-size: 0.9rem;">Read More</a>
            </div>
        </article>

        <!-- News Article 2 -->
        <article style="background: white; border-radius: 10px; overflow: hidden; box-shadow: var(--shadow);">
            <img src="https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Recycling Campus" style="width: 100%; height: 200px; object-fit: cover;">
            <div style="padding: 1.5rem;">
                <span style="background: var(--primary-color); color: white; padding: 0.2rem 0.5rem; border-radius: 3px; font-size: 0.8rem; font-weight: bold;">Local</span>
                <h3 style="margin: 1rem 0 0.5rem;">Pentecost University Introduces New Recycling Bins</h3>
                <p style="font-size: 0.9rem; color: #555; margin-bottom: 1rem;">In a step towards sustainability, the university administration has rolled out color-coded bins across all major department blocks.</p>
                <a href="#" class="btn btn-primary" style="padding: 0.4rem 1rem; font-size: 0.9rem;">Read More</a>
            </div>
        </article>

        <!-- News Article 3 -->
        <article style="background: white; border-radius: 10px; overflow: hidden; box-shadow: var(--shadow);">
            <img src="https://images.unsplash.com/photo-1611284446314-60a58ac0deb9?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Microplastics" style="width: 100%; height: 200px; object-fit: cover;">
            <div style="padding: 1.5rem;">
                <span style="background: var(--secondary-color); color: white; padding: 0.2rem 0.5rem; border-radius: 3px; font-size: 0.8rem; font-weight: bold;">Research</span>
                <h3 style="margin: 1rem 0 0.5rem;">New Study Reveals Extent of Microplastics in Food Chain</h3>
                <p style="font-size: 0.9rem; color: #555; margin-bottom: 1rem;">Researchers have published alarming new data showing the prevalence of microplastics in common seafood consumed globally.</p>
                <a href="#" class="btn btn-primary" style="padding: 0.4rem 1rem; font-size: 0.9rem;">Read More</a>
            </div>
        </article>

    </div>
</main>
<?php require_once 'includes/footer.php'; ?>
