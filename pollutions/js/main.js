// js/main.js

// Modal Logic
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'block';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Close modal if user clicks outside of the content box
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
}

// Cookie Banner Logic (Task 4)
document.addEventListener("DOMContentLoaded", function() {
    // Check local storage to see if cookies were accepted
    const cookieConsent = localStorage.getItem('cookieConsent');
    
    if (cookieConsent !== 'accepted') {
        // Show banner after a slight delay for better UX
        setTimeout(() => {
            document.getElementById('cookieBanner').style.display = 'block';
        }, 1000);
    }
});

function acceptCookies() {
    localStorage.setItem('cookieConsent', 'accepted');
    document.getElementById('cookieBanner').style.display = 'none';
}

function declineCookies() {
    alert("Cookies are used to track sessions and visitor counts for functionality. By continuing, you agree to our privacy policy.");
}
