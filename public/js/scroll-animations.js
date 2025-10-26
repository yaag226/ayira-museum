// ========================================
// AYIRA MUSEUM - SCROLL ANIMATIONS
// public/js/scroll-animations.js
// ========================================

// Configuration de l'observateur d'intersection
const observerOptions = {
    threshold: 0.15, // Déclenche quand 15% de l'élément est visible
    rootMargin: '0px 0px -50px 0px' // Marge pour déclencher avant que l'élément soit complètement visible
};

// Fonction pour observer les éléments
function observeElements() {
    const elementsToAnimate = document.querySelectorAll('[data-scroll-animate]');
    
    if (!elementsToAnimate.length) return;
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Ajouter la classe 'visible' quand l'élément entre dans la vue
                entry.target.classList.add('visible');
                
                // Optionnel : arrêter d'observer après l'animation
                // observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observer chaque élément
    elementsToAnimate.forEach(element => {
        observer.observe(element);
    });
}

// Initialiser les animations au chargement du DOM
document.addEventListener('DOMContentLoaded', () => {
    observeElements();
    
    console.log('✅ Animations de scroll initialisées');
});

// Gestion du smooth scroll pour les ancres
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        
        // Ne pas intercepter les liens vides (#)
        if (href === '#') return;
        
        const target = document.querySelector(href);
        
        if (target) {
            e.preventDefault();
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});