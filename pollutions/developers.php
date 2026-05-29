<?php require_once 'includes/header.php'; ?>
<main class="container">
    <h1 class="text-center" style="margin-bottom: 1rem;">Profile of Developers</h1>
    <p class="text-center" style="max-width: 600px; margin: 0 auto 3rem; color: #666;">
        Meet the dedicated minds behind the PlasticPollutions platform.
    </p>

    <div style="display: flex; justify-content: center; gap: 2rem; flex-wrap: wrap;">
        
        <?php $dev = get_developer_info(); ?>
        <!-- Developer Card 1 -->
        <div style="background: white; border-radius: 15px; overflow: hidden; box-shadow: var(--shadow); max-width: 350px; width: 100%; text-align: center; transition: var(--transition);">
            <div style="background: var(--primary-color); height: 100px;"></div>
            <img src="<?php echo $dev['image']; ?>" alt="<?php echo $dev['name']; ?>" style="width: 120px; height: 120px; border-radius: 50%; border: 5px solid white; margin-top: -60px; object-fit: cover;">
            <div style="padding: 1.5rem;">
                <h2 style="margin-bottom: 0.2rem;"><?php echo $dev['name']; ?></h2>
                <p style="color: var(--accent-color); font-weight: 600; margin-bottom: 1rem;"><?php echo $dev['role']; ?></p>
                <p style="font-size: 0.9rem; color: #555; margin-bottom: 1.5rem;">
                    <?php echo $dev['description']; ?>
                </p>
                <div style="display: flex; justify-content: center; gap: 1rem;">
                    <a href="#" style="color: #333; font-size: 1.5rem;"><i class="fa-brands fa-github"></i></a>
                    <a href="#" style="color: #0077b5; font-size: 1.5rem;"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="https://wa.me/<?php echo $dev['whatsapp']; ?>" style="color: #25D366; font-size: 1.5rem;" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>
        </div>

    </div>
</main>
<?php require_once 'includes/footer.php'; ?>
