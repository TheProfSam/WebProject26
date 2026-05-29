<?php require_once 'includes/header.php'; ?>
<main class="container">
    <h1 class="text-center" style="margin-bottom: 2rem;">Frequently Asked Questions</h1>
    
    <div style="max-width: 800px; margin: 0 auto; background: white; padding: 2rem; border-radius: 10px; box-shadow: var(--shadow);">
        
        <div style="margin-bottom: 1.5rem; border-bottom: 1px solid #eee; padding-bottom: 1rem;">
            <h3 style="color: var(--primary-color);">What is PlasticPollutions?</h3>
            <p>PlasticPollutions is an environmental action group based at Pentecost University dedicated to reducing single-use plastic waste and promoting sustainable alternatives on campus.</p>
        </div>
        
        <div style="margin-bottom: 1.5rem; border-bottom: 1px solid #eee; padding-bottom: 1rem;">
            <h3 style="color: var(--primary-color);">How can I join the campaigns?</h3>
            <p>You can join by creating an account on our platform. Once logged in, you can view active campaigns from your dashboard and sign up to volunteer or participate.</p>
        </div>
        
        <div style="margin-bottom: 1.5rem; border-bottom: 1px solid #eee; padding-bottom: 1rem;">
            <h3 style="color: var(--primary-color);">Where do donations go?</h3>
            <p>100% of donations are used to fund campus clean-up drives, purchase recycling bins, and organize educational workshops for students and the local community.</p>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <h3 style="color: var(--primary-color);">How can I contact the administration?</h3>
            <p>You can reach out to us via the <a href="contact.php">Contact Us</a> page, or reach out to our developers directly through the social links in the footer.</p>
        </div>
    </div>
    
    <div style="max-width: 800px; margin: 3rem auto 0; background: var(--bg-light); padding: 2rem; border-radius: 10px; border: 2px solid var(--primary-color);">
        <h2 class="text-center">Have a specific question?</h2>
        <p class="text-center" style="margin-bottom: 2rem;">Can't find the answer you're looking for? Send us your question directly.</p>
        
        <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Your question has been submitted successfully! We will get back to you soon.');">
            <div class="form-group">
                <label>Your Name</label>
                <input type="text" class="form-control" required placeholder="Enter your full name">
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" class="form-control" required placeholder="Enter your email">
            </div>
            <div class="form-group">
                <label>Your Question</label>
                <textarea class="form-control" rows="5" required placeholder="Type your question here..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Submit Question</button>
        </form>
    </div>
</main>
<?php require_once 'includes/footer.php'; ?>
