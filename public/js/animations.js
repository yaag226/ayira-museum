/**
 * AYIRA MUSEUM - Animations JavaScript
 * Animation du masque 3D qui suit la souris
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // ========================================
    // ANIMATION DU MASQUE 3D SUIVANT LA SOURIS
    // ========================================
    
    const mask3D = document.querySelector('.mask-3d');
    
    if (mask3D) {
        let mouseX = 0;
        let mouseY = 0;
        let maskX = 0;
        let maskY = 0;
        
        // Capturer la position de la souris
        document.addEventListener('mousemove', (e) => {
            mouseX = (e.clientX / window.innerWidth) - 0.5;
            mouseY = (e.clientY / window.innerHeight) - 0.5;
        });
        
        // Animation fluide avec requestAnimationFrame
        function animateMask() {
            // Interpolation pour un mouvement fluide (easing)
            maskX += (mouseX - maskX) * 0.1;
            maskY += (mouseY - maskY) * 0.1;
            
            // Appliquer la transformation 3D
            const rotateY = maskX * 30; // Rotation horizontale
            const rotateX = -maskY * 30; // Rotation verticale
            const translateX = maskX * 50; // Déplacement horizontal
            const translateY = maskY * 50; // Déplacement vertical
            
            mask3D.style.transform = `
                translateX(${translateX}px) 
                translateY(${translateY}px) 
                rotateY(${rotateY}deg) 
                rotateX(${rotateX}deg)
                scale(1)
            `;
            
            requestAnimationFrame(animateMask);
        }
        
        animateMask();
    }
    
    
    // ========================================
    // PARALLAX EFFECT SUR LES ORBES NÉON
    // ========================================
    
    const neonOrbs = document.querySelectorAll('.neon-orb');
    
    if (neonOrbs.length > 0) {
        document.addEventListener('mousemove', (e) => {
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;
            
            neonOrbs.forEach((orb, index) => {
                const speed = (index + 1) * 0.05;
                const xOffset = (x - 0.5) * 100 * speed;
                const yOffset = (y - 0.5) * 100 * speed;
                
                orb.style.transform = `translate(${xOffset}px, ${yOffset}px)`;
            });
        });
    }
    
    
    // ========================================
    // SMOOTH SCROLL POUR LES ANCRES
    // ========================================
    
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
    
    
    // ========================================
    // ANIMATION AU SCROLL (FADE IN)
    // ========================================
    
    const observerOptions = {
        threshold: 0.2,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-up');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('.animate-on-scroll').forEach(el => {
        observer.observe(el);
    });
    
    
    // ========================================
    // CURSOR CUSTOM (OPTIONNEL)
    // ========================================
    
    const cursor = document.createElement('div');
    cursor.classList.add('custom-cursor');
    document.body.appendChild(cursor);
    
    const cursorStyle = document.createElement('style');
    cursorStyle.textContent = `
        .custom-cursor {
            position: fixed;
            width: 20px;
            height: 20px;
            border: 2px solid var(--ayira-orange);
            border-radius: 50%;
            pointer-events: none;
            z-index: 9999;
            transition: transform 0.15s ease, border-color 0.3s;
            mix-blend-mode: difference;
        }
        
        body:hover .custom-cursor {
            transform: scale(1.5);
        }
        
        a:hover ~ .custom-cursor,
        button:hover ~ .custom-cursor {
            border-color: var(--gold);
            transform: scale(2);
        }
    `;
    document.head.appendChild(cursorStyle);
    
    document.addEventListener('mousemove', (e) => {
        cursor.style.left = e.clientX + 'px';
        cursor.style.top = e.clientY + 'px';
    });
    
    
    // ========================================
    // PERFORMANCE: RÉDUIRE LES ANIMATIONS SUR MOBILE
    // ========================================
    
    if (window.innerWidth < 768) {
        // Désactiver certaines animations sur mobile pour meilleures performances
        document.querySelectorAll('.neon-orb').forEach(orb => {
            orb.style.filter = 'blur(40px)';
        });
    }
    
    
    console.log('🎭 AYIRA Museum - Animations chargées avec succès !');
});