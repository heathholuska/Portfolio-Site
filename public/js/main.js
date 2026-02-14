// public/js/main.js

document.addEventListener('DOMContentLoaded', () => {
    
    // --- 1. CTA Button Smooth Scroll ---
    const ctaBtn = document.getElementById('cta-btn');
    const projectsSection = document.getElementById('projects');

    if (ctaBtn && projectsSection) {
        ctaBtn.addEventListener('click', () => {
            projectsSection.scrollIntoView({ behavior: 'smooth' });
        });
    }

    // --- 2. Scroll Animations (Intersection Observer) ---
    const observerOptions = {
        root: null, 
        rootMargin: '0px',
        threshold: 0.15 
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-visible');
                observer.unobserve(entry.target); 
            }
        });
    }, observerOptions);

    const elementsToAnimate = document.querySelectorAll('.job-card, .skill-category, .project-card');
    
    elementsToAnimate.forEach(element => {
        element.classList.add('fade-in-hidden');
        observer.observe(element);
    });
});