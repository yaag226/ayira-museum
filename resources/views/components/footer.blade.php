<!-- ========================================
     AYIRA MUSEUM - FOOTER
     resources/views/components/footer.blade.php
     ✅ Compatible avec le système de thème clair/sombre
     ======================================== -->

<style>
    .footer {
        background: var(--footer-bg, var(--secondary-black));
        border-top: 1px solid var(--footer-border, rgba(243, 156, 18, 0.2));
        padding: 4rem 2rem 2rem;
        margin-top: 5rem;
        transition: background 0.3s ease, border-color 0.3s ease;
    }

    /* Thème sombre (par défaut) */
    body:not(.light-theme) .footer {
        --footer-bg: #0a0a0a;
        --footer-border: rgba(243, 156, 18, 0.2);
        --footer-text: rgba(255, 255, 255, 0.6);
        --footer-text-hover: #f39c12;
        --footer-heading: #f39c12;
        --footer-copyright: rgba(255, 255, 255, 0.5);
        --social-bg: rgba(243, 156, 18, 0.1);
        --social-border: rgba(243, 156, 18, 0.3);
        --social-color: #f39c12;
        --social-hover-bg: #f39c12;
        --social-hover-color: #000000;
        --input-bg: rgba(255, 255, 255, 0.05);
        --input-border: rgba(255, 255, 255, 0.1);
        --input-focus-border: #f39c12;
        --input-focus-bg: rgba(255, 255, 255, 0.08);
    }

    /* Thème clair */
    body.light-theme .footer {
        --footer-bg: #f8f9fa;
        --footer-border: rgba(243, 156, 18, 0.3);
        --footer-text: rgba(26, 26, 26, 0.7);
        --footer-text-hover: #d68910;
        --footer-heading: #d68910;
        --footer-copyright: rgba(26, 26, 26, 0.6);
        --social-bg: rgba(243, 156, 18, 0.15);
        --social-border: rgba(243, 156, 18, 0.4);
        --social-color: #d68910;
        --social-hover-bg: #f39c12;
        --social-hover-color: #ffffff;
        --input-bg: rgba(255, 255, 255, 0.8);
        --input-border: rgba(0, 0, 0, 0.1);
        --input-focus-border: #f39c12;
        --input-focus-bg: rgba(255, 255, 255, 1);
    }

    .footer-content {
        max-width: 1400px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 3rem;
        margin-bottom: 3rem;
    }

    .footer-section h3 {
        font-family: 'Cinzel', serif;
        font-size: 1.1rem;
        color: var(--footer-heading);
        margin-bottom: 1.5rem;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .footer-section p {
        color: var(--footer-text);
        line-height: 1.8;
        margin-bottom: 1rem;
        transition: color 0.3s ease;
    }

    .footer-section a {
        color: var(--footer-text);
        text-decoration: none;
        display: block;
        margin: 0.75rem 0;
        transition: all 0.3s;
        font-size: 0.95rem;
    }

    .footer-section a:hover {
        color: var(--footer-text-hover);
        padding-left: 0.5rem;
    }

    .social-links {
        display: flex;
        gap: 0.75rem;
        margin-top: 1.5rem;
    }

    .social-links a {
        width: 42px;
        height: 42px;
        background: var(--social-bg);
        border: 1px solid var(--social-border);
        color: var(--social-color);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 1.1rem;
        transition: all 0.3s;
        padding: 0;
        margin: 0;
    }

    .social-links a:hover {
        background: var(--social-hover-bg);
        color: var(--social-hover-color);
        border-color: var(--social-hover-bg);
        transform: translateY(-3px);
        padding: 0;
    }

    /* Thème clair - Shadow au survol */
    body.light-theme .social-links a:hover {
        box-shadow: 0 5px 15px rgba(243, 156, 18, 0.3);
    }

    /* Thème sombre - Shadow au survol */
    body:not(.light-theme) .social-links a:hover {
        box-shadow: 0 5px 15px rgba(243, 156, 18, 0.5);
    }

    .newsletter-form {
        display: flex;
        gap: 0.5rem;
        margin-top: 1rem;
    }

    .newsletter-input {
        flex: 1;
        padding: 0.75rem 1rem;
        background: var(--input-bg);
        border: 1px solid var(--input-border);
        border-radius: 6px;
        color: var(--footer-text);
        font-size: 0.9rem;
        transition: all 0.3s;
    }

    body.light-theme .newsletter-input {
        color: #1a1a1a;
    }

    .newsletter-input::placeholder {
        color: var(--footer-text);
        opacity: 0.6;
    }

    body.light-theme .newsletter-input::placeholder {
        color: rgba(26, 26, 26, 0.5);
    }

    .newsletter-input:focus {
        outline: none;
        border-color: var(--input-focus-border);
        background: var(--input-focus-bg);
    }

    /* Thème clair - Shadow au focus */
    body.light-theme .newsletter-input:focus {
        box-shadow: 0 0 0 3px rgba(243, 156, 18, 0.1);
    }

    /* Thème sombre - Shadow au focus */
    body:not(.light-theme) .newsletter-input:focus {
        box-shadow: 0 0 0 3px rgba(243, 156, 18, 0.2);
    }

    .newsletter-btn {
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: var(--white);
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .newsletter-btn:hover {
        transform: translateY(-2px);
    }

    /* Thème clair - Shadow bouton */
    body.light-theme .newsletter-btn:hover {
        box-shadow: 0 5px 15px rgba(243, 156, 18, 0.4);
    }

    /* Thème sombre - Shadow bouton */
    body:not(.light-theme) .newsletter-btn:hover {
        box-shadow: 0 5px 15px rgba(243, 156, 18, 0.6);
    }

    .copyright {
        border-top: 1px solid var(--footer-border);
        padding-top: 2rem;
        text-align: center;
        color: var(--footer-copyright);
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    @media (max-width: 768px) {
        .footer {
            padding: 3rem 1rem 1.5rem;
        }

        .footer-content {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
    }
</style>

<footer class="footer">
    <div class="footer-content">
        <div class="footer-section">
            <h3>AYIRA Museum</h3>
            <p>Le premier musée virtuel africain. Découvrez le patrimoine culturel dans un métaverse immersif.</p>
            <div class="social-links">
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>

        <div class="footer-section">
            <h3>Navigation</h3>
            <a href="{{ route('home') }}">Accueil</a>
            <a href="{{ route('metaverse') }}">Métaverse</a>
            <a href="{{ route('marketplace.index') }}">Marketplace</a>
            <a href="{{ route('virtual-tours.index') }}">Visite Virtuelle</a>
        </div>

        <div class="footer-section">
            <h3>Informations</h3>
            <a href="{{ route('about') }}">À propos de nous</a>
            <a href="#">Conditions d'utilisation</a>
            <a href="#">Politique de confidentialité</a>
            <a href="#">Contact</a>
        </div>

        <div class="footer-section">
            <h3>Newsletter</h3>
            <p>Restez informé de nos nouvelles expositions et événements.</p>
            <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Merci de votre inscription!');">
                <input type="email" placeholder="Votre email" class="newsletter-input" required>
                <button type="submit" class="newsletter-btn">OK</button>
            </form>
        </div>
    </div>

    <div class="copyright">
        <p>&copy; 2025 AYIRA Museum. Tous droits réservés. Conçu avec passion pour la culture africaine.</p>
    </div>
</footer>