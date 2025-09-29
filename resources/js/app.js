import './bootstrap';

// Enhanced interactivity for charity events
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Auto-hide notifications
    const notifications = document.querySelectorAll('.fixed.bottom-4.right-4');
    notifications.forEach(notification => {
        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 5000);
    });

    // Enhanced card hover effects
    const charityCards = document.querySelectorAll('.charity-card');
    charityCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.02)';
        });

        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Progress bar animation
    const progressBars = document.querySelectorAll('[style*="width:"]');
    progressBars.forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0%';
        setTimeout(() => {
            bar.style.transition = 'width 1s ease-in-out';
            bar.style.width = width;
        }, 100);
    });

    // Loading states for forms
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitButton = this.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = 'Gözləyin...';
                submitButton.classList.add('opacity-50', 'cursor-not-allowed');
            }
        });
    });

    // Enhanced seat selection
    const seatOptions = document.querySelectorAll('.seat-option');
    seatOptions.forEach(option => {
        const radio = option.querySelector('input[type="radio"]');
        const card = option.querySelector('.seat-card');

        option.addEventListener('click', function() {
            // Remove selected class from all cards
            document.querySelectorAll('.seat-card').forEach(c => {
                c.classList.remove('selected', 'border-purple-500', 'bg-purple-50', 'ring-2', 'ring-purple-200');
                c.classList.add('border-gray-200');
            });

            // Add selected class to clicked card
            if (radio.checked) {
                card.classList.remove('border-gray-200');
                card.classList.add('selected', 'border-purple-500', 'bg-purple-50', 'ring-2', 'ring-purple-200');
            }
        });
    });

    // Countdown timer for events (if needed)
    const eventDates = document.querySelectorAll('[data-event-date]');
    eventDates.forEach(element => {
        const eventDate = new Date(element.dataset.eventDate);
        updateCountdown(element, eventDate);
        setInterval(() => updateCountdown(element, eventDate), 1000);
    });

    function updateCountdown(element, eventDate) {
        const now = new Date().getTime();
        const distance = eventDate.getTime() - now;

        if (distance > 0) {
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));

            element.innerHTML = `${days} gün ${hours} saat ${minutes} dəqiqə`;
        } else {
            element.innerHTML = 'Event başladı';
        }
    }

    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in-up');
            }
        });
    }, observerOptions);

    // Observe elements for animation
    document.querySelectorAll('.charity-card, .event-card').forEach(el => {
        observer.observe(el);
    });
});
