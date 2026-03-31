document.addEventListener('DOMContentLoaded', () => {
    // Header Scroll Effect
    const header = document.querySelector('.header');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('is-scrolled');
        } else {
            header.classList.remove('is-scrolled');
        }
    });

    // Mobile Menu
    const hamburger = document.getElementById('js-hamburger');
    const nav = document.getElementById('navigation');
    const navLinks = document.querySelectorAll('.nav__link');

    const toggleMenu = () => {
        const isActive = nav.classList.contains('-active');
        if (isActive) {
            nav.classList.remove('-active');
            hamburger.classList.remove('-active');
            hamburger.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        } else {
            nav.classList.add('-active');
            hamburger.classList.add('-active');
            hamburger.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
        }
    };

    if (hamburger) {
        hamburger.addEventListener('click', toggleMenu);
    }

    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (nav.classList.contains('-active')) {
                toggleMenu();
            }
        });
    });

    // Simple Form Date Validation (prevent past dates)
    const dateInput1 = document.querySelector('input[name="date_1"]');
    const dateInput2 = document.querySelector('input[name="date_2"]');
    
    if (dateInput1 && dateInput2) {
        let today = new Date();
        // Add 1 day to prevent booking for today without notice, depending on policy
        today.setDate(today.getDate() + 1);
        let minDate = today.toISOString().split('T')[0];
        
        dateInput1.setAttribute('min', minDate);
        dateInput2.setAttribute('min', minDate);
    }
});
