// Contact Page JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    const successModal = document.getElementById('successModal');
    const closeSuccessModal = document.querySelector('.close-success-modal');
    const getDirectionsButton = document.getElementById('getDirections');
    const viewMapButton = document.getElementById('viewMap');
    
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
    
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const phone = document.getElementById('phone').value;
        const subject = document.getElementById('subject').value;
        const message = document.getElementById('message').value;
        
        if (!contactForm) return;
        const successModal = document.getElementById('successModal');
        if (!name || !email || !subject || !message) {
            alert('Please fill in all required fields');
            return;
        }
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            alert('Please enter a valid email address');
            return;
        }
        const submitButton = contactForm.querySelector('button[type="submit"]');
        const originalText = submitButton.innerHTML;
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        submitButton.disabled = true;
        setTimeout(() => {
            submitButton.innerHTML = originalText;
            submitButton.disabled = false;
            successModal.style.display = 'flex';
            contactForm.reset();
        }, 1500);
    });
    closeSuccessModal.addEventListener('click', function() {
        successModal.style.display = 'none';
    });
    
    successModal.addEventListener('click', function(e) {
        if (e.target === successModal) {
            successModal.style.display = 'none';
        }
    });
 if (getDirectionsButton) {
    getDirectionsButton.addEventListener('click', function() {
        const address = encodeURIComponent('St Joseph University, Dar es Salaam');
        window.open(`https://www.google.com/maps/dir/?api=1&destination=${address}`, '_blank');
    });
}

if (viewMapButton) {
    viewMapButton.addEventListener('click', function() {
        const address = encodeURIComponent('St Joseph University, Dar es Salaam');
        window.open(`https://www.google.com/maps/search/?api=1&query=${address}`, '_blank');
    });
}




 });