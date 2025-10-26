/* LIENS DE NAVIGATION NORMAUX */
    .nav-links<!-- ========================================
     AYIRA MUSEUM - HEADER AVEC LOGOS ADAPTATIFS
     resources/views/components/header.blade.php
     ✅ Logo change selon le thème (dark/light)
     ======================================== -->

<style>
    :root {
        --ayira-orange: #f39c12;
        --white: #ffffff;
        --primary-black: #000000;
        --secondary-black: #0a0a0a;
        --tertiary-black: #1a1a1a;
    }

    body {
        --text-color: var(--white);
        --bg-primary: var(--primary-black);
        --bg-secondary: var(--secondary-black);
        transition: background 0.3s ease, color 0.3s ease;
    }

    body.light-theme {
        --text-color: #1a1a1a;
        --bg-primary: #ffffff;
        --bg-secondary: #f5f5f5;
    }

    /* NAVBAR FIXE */
    .navbar {
        position: fixed;
        top: 0;
        width: 100%;
        background: rgba(0, 0, 0, 0.98);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(243, 156, 18, 0.15);
        z-index: 1000;
        box-shadow: 0 2px 20px rgba(0, 0, 0, 0.9);
        height: 70px;
        transition: all 0.3s ease;
    }

    body.light-theme .navbar {
        background: rgba(255, 255, 255, 0.98);
        border-bottom: 1px solid rgba(243, 156, 18, 0.3);
        box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
    }

    .navbar-container {
        max-width: 100%;
        margin: 0 auto;
        padding: 0 1.5rem;
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        height: 70px;
        gap: 1rem;
    }

    /* SECTION GAUCHE - LOGO + 3 OPTIONS */
    .nav-left {
        display: flex;
        align-items: center;
        gap: 1rem;
        justify-content: flex-start;
    }

    /* LOGOS - Système de basculement */
    .logo-container {
        position: relative;
        height: 28px;
        width: auto;
        margin-right: 2.5rem;
        flex-shrink: 0;
        min-width: 120px;
    }

    .logo {
        height: 30px;
        width: auto;
        object-fit: contain;
        filter: drop-shadow(0 0 10px rgba(243, 156, 18, 0.3));
        transition: opacity 0.3s ease, filter 0.3s ease;
        position: absolute;
        top: 0;
        left: 0;
    }

    .logo:hover {
        filter: drop-shadow(0 0 20px rgba(243, 156, 18, 0.5));
    }

    /* Logo dark visible par défaut, light caché */
    .logo-dark {
        opacity: 1;
        visibility: visible;
    }

    .logo-light {
        opacity: 0;
        visibility: hidden;
    }

    /* En mode light theme, on inverse */
    body.light-theme .logo-dark {
        opacity: 0;
        visibility: hidden;
    }

    body.light-theme .logo-light {
        opacity: 1;
        visibility: visible;
    }

    /* SECTION DROITE - OPTIONS + LANGUE + THEME */
    .nav-right {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        justify-content: flex-end;
    }

    /* LIENS DE NAVIGATION NORMAUX */
    .nav-links {
        display: flex;
        gap: 0.3rem;
        list-style: none;
        align-items: center;
        margin: 0;
        padding: 0;
    }

    .nav-links a,
    .nav-links button {
        color: rgba(255, 255, 255, 0.85);
        text-decoration: none;
        font-size: 0.75rem;
        font-weight: 500;
        transition: all 0.3s ease;
        padding: 0.5rem 0.85rem;
        border-radius: 6px;
        display: flex;
        align-items: center;
        gap: 0.4rem;
        white-space: nowrap;
        background: none;
        border: none;
        cursor: pointer;
        font-family: inherit;
    }

    body.light-theme .nav-links a,
    body.light-theme .nav-links button {
        color: rgba(0, 0, 0, 0.8);
    }

    .nav-links a:hover,
    .nav-links button:hover {
        color: var(--ayira-orange);
        background: rgba(243, 156, 18, 0.1);
        transform: translateY(-2px);
    }

    .nav-icon {
        font-size: 0.9rem;
        opacity: 0.85;
    }

    /* CENTER - METAVERSE BUTTON */
    .nav-center {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .metaverse-btn {
        position: relative;
        background: linear-gradient(90deg, #f39c12 0%, #e67e22 50%, #d32f2f 100%);
        color: var(--white);
        padding: 0.65rem 1.75rem;
        border: none;
        border-radius: 50px;
        font-family: 'Inter', sans-serif;
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 6px 25px rgba(243, 156, 18, 0.5);
        overflow: hidden;
        white-space: nowrap;
    }

    .metaverse-btn:hover {
        box-shadow: 0 8px 35px rgba(243, 156, 18, 0.7), 0 0 40px rgba(211, 47, 47, 0.4);
        transform: translateY(-2px);
    }

    .metaverse-btn i {
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .metaverse-btn:hover i {
        transform: rotate(180deg);
    }

    /* Effet shimmer */
    .metaverse-btn::after {
        content: '';
        position: absolute;
        top: -50%;
        left: -100%;
        width: 200%;
        height: 200%;
        background: linear-gradient(
            90deg,
            transparent 20%,
            rgba(255, 255, 255, 0.2) 50%,
            transparent 80%
        );
        animation: shimmer 3s infinite;
        z-index: 0;
    }

    .metaverse-btn span {
        z-index: 1;
        position: relative;
    }

    @keyframes shimmer {
        0% { left: -100%; }
        100% { left: 100%; }
    }

    /* COINS BADGE */
    .coins-badge {
        background: linear-gradient(135deg, rgba(243, 156, 18, 0.2), rgba(255, 193, 7, 0.2));
        border: 1px solid var(--ayira-orange);
        color: var(--ayira-orange);
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.4rem;
        margin-left: 0.5rem;
        box-shadow: 0 0 15px rgba(243, 156, 18, 0.3);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { box-shadow: 0 0 15px rgba(243, 156, 18, 0.3); }
        50% { box-shadow: 0 0 25px rgba(243, 156, 18, 0.6); }
    }

    body.light-theme .coins-badge {
        background: linear-gradient(135deg, rgba(243, 156, 18, 0.25), rgba(255, 193, 7, 0.25));
    }

    /* LANGUAGE TOGGLE BUTTON */
    .language-toggle {
        background: rgba(243, 156, 18, 0.1);
        border: 1px solid rgba(243, 156, 18, 0.3);
        color: var(--ayira-orange);
        min-width: 45px;
        height: 40px;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 600;
        transition: all 0.3s ease;
        margin-left: 0.5rem;
        padding: 0 0.5rem;
        text-transform: uppercase;
    }

    body.light-theme .language-toggle {
        background: rgba(243, 156, 18, 0.15);
        border: 1px solid rgba(243, 156, 18, 0.4);
    }

    .language-toggle:hover {
        background: rgba(243, 156, 18, 0.2);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(243, 156, 18, 0.3);
    }

    /* THEME TOGGLE BUTTON */
    .theme-toggle {
        background: rgba(243, 156, 18, 0.1);
        border: 1px solid rgba(243, 156, 18, 0.3);
        color: var(--ayira-orange);
        width: 40px;
        height: 40px;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    body.light-theme .theme-toggle {
        background: rgba(243, 156, 18, 0.15);
        border: 1px solid rgba(243, 156, 18, 0.4);
    }

    .theme-toggle:hover {
        background: rgba(243, 156, 18, 0.2);
        transform: translateY(-2px) rotate(15deg);
        box-shadow: 0 4px 15px rgba(243, 156, 18, 0.3);
    }

    /* MOBILE MENU BUTTON */
    .mobile-menu-btn {
        display: none;
        background: rgba(243, 156, 18, 0.1);
        border: 1px solid rgba(243, 156, 18, 0.3);
        color: var(--ayira-orange);
        width: 40px;
        height: 40px;
        border-radius: 6px;
        cursor: pointer;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        margin-left: 0.5rem;
    }

    body.light-theme .mobile-menu-btn {
        background: rgba(243, 156, 18, 0.15);
        border: 1px solid rgba(243, 156, 18, 0.4);
    }

    .mobile-menu-btn:hover {
        background: rgba(243, 156, 18, 0.2);
        transform: translateY(-2px);
    }

    /* MOBILE MENU */
    .mobile-menu {
        position: fixed;
        top: 70px;
        right: -100%;
        width: 280px;
        max-width: 85vw;
        height: calc(100vh - 70px);
        background: rgba(10, 10, 10, 0.98);
        backdrop-filter: blur(20px);
        border-left: 1px solid rgba(243, 156, 18, 0.2);
        transition: right 0.3s ease;
        z-index: 999;
        overflow-y: auto;
        box-shadow: -4px 0 20px rgba(0, 0, 0, 0.5);
    }

    body.light-theme .mobile-menu {
        background: rgba(255, 255, 255, 0.98);
        border-left: 1px solid rgba(243, 156, 18, 0.3);
    }

    .mobile-menu.active {
        right: 0;
    }

    .mobile-menu-links {
        list-style: none;
        padding: 1.5rem;
        margin: 0;
    }

    .mobile-menu-links li {
        margin-bottom: 0.5rem;
    }

    .mobile-menu-links a,
    .mobile-menu-links button {
        color: rgba(255, 255, 255, 0.85);
        text-decoration: none;
        padding: 1rem;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        width: 100%;
        background: none;
        border: none;
        cursor: pointer;
        font-family: inherit;
        text-align: left;
    }

    body.light-theme .mobile-menu-links a,
    body.light-theme .mobile-menu-links button {
        color: rgba(0, 0, 0, 0.85);
    }

    .mobile-menu-links a:hover,
    .mobile-menu-links button:hover {
        background: rgba(243, 156, 18, 0.1);
        color: var(--ayira-orange);
        transform: translateX(5px);
    }

    .mobile-menu-links i {
        width: 20px;
        text-align: center;
        opacity: 0.8;
    }

    /* RESPONSIVE */
    @media (max-width: 1024px) {
        .nav-links {
            gap: 0.2rem;
        }

        .nav-links a,
        .nav-links button {
            font-size: 0.68rem;
            padding: 0.4rem 0.6rem;
        }

        .logo-container {
            margin-right: 1.5rem;
            min-width: 100px;
            height: 24px;
        }

        .logo {
            height: 24px;
            max-width: 100px;
        }

        .nav-left {
            gap: 0.5rem;
        }

        .coins-badge {
            font-size: 0.7rem;
            padding: 0.35rem 0.6rem;
        }
    }

    @media (max-width: 768px) {
        .navbar-container {
            grid-template-columns: auto 1fr auto;
        }

        .nav-left .nav-links,
        .nav-right .nav-links {
            display: none;
        }

        .coins-badge {
            display: none;
        }

        .mobile-menu-btn {
            display: flex;
        }

        .nav-center {
            justify-content: flex-end;
        }

        .metaverse-btn {
            padding: 0.5rem 1rem;
            font-size: 0.7rem;
        }

        .metaverse-btn i {
            font-size: 0.85rem;
        }

        .theme-toggle,
        .language-toggle {
            width: 32px;
            height: 32px;
            font-size: 0.8rem;
        }

        .language-toggle {
            min-width: 40px;
            padding: 0 0.35rem;
        }
    }

    @media (max-width: 480px) {
        .navbar-container {
            padding: 0 0.5rem;
            grid-template-columns: auto 1fr auto;
        }

        .logo-container {
            height: 20px;
            min-width: 80px;
            margin-right: 0;
        }

        .logo {
            height: 20px;
            max-width: 80px;
        }

        .metaverse-btn {
            padding: 0.4rem 0.7rem;
            font-size: 0.58rem;
        }

        .metaverse-btn span {
            display: none;
        }

        .metaverse-btn i {
            margin: 0;
            font-size: 1rem;
        }

        .theme-toggle,
        .language-toggle {
            width: 30px;
            height: 30px;
            font-size: 0.75rem;
        }

        .language-toggle {
            min-width: 35px;
            padding: 0 0.25rem;
        }
    }
</style>

<nav class="navbar">
    <div class="navbar-container">
        
        <!-- LEFT: LOGO + 3 OPTIONS -->
        <div class="nav-left">
            <a href="{{ route('home') }}">
                <div class="logo-container">
                    <!-- Logo pour le thème DARK -->
                    <img src="/images/ayira-logo.png" alt="AYIRA Logo" class="logo logo-dark">
                    <!-- Logo pour le thème LIGHT -->
                    <img src="/images/ayira-logo-light.png" alt="AYIRA Logo" class="logo logo-light">
                </div>
            </a>
            
            <ul class="nav-links">
                <li><a href="{{ route('home') }}"><i class="fas fa-home nav-icon"></i>Accueil</a></li>
                <li><a href="{{ route('marketplace.index') }}"><i class="fas fa-store nav-icon"></i>Marketplace</a></li>
                <li><a href="{{ route('virtual-tours.index') }}"><i class="fas fa-vr-cardboard nav-icon"></i>Visite Virtuelle</a></li>
            </ul>
        </div>

        <!-- CENTER: METAVERSE BUTTON -->
        <div class="nav-center">
            <a href="{{ route('metaverse') }}" class="metaverse-btn">
                <i class="fas fa-cube"></i>
                <span>LE MÉTAVERSE CULTUREL</span>
            </a>
        </div>

        <!-- RIGHT: OPTIONS SELON ÉTAT DE CONNEXION + LANGUE + THEME -->
        <div class="nav-right">
            <ul class="nav-links">
                @if(session('user') && session('api_token'))
                    {{-- ✅ UTILISATEUR CONNECTÉ --}}
                    <li><a href="{{ route('profile.dashboard') }}"><i class="fas fa-user nav-icon"></i>Profil</a></li>
                    <li><a href="{{ route('profile.coins') }}"><i class="fas fa-coins nav-icon"></i>Pièces</a></li>
                    <li><a href="{{ route('cart.index') }}"><i class="fas fa-shopping-cart nav-icon"></i>Panier</a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" style="display: inline; margin: 0;">
                            @csrf
                            <button type="submit">
                                <i class="fas fa-sign-out-alt nav-icon"></i>Déconnexion
                            </button>
                        </form>
                    </li>
                @else
                    {{-- ❌ UTILISATEUR NON CONNECTÉ --}}
                    <li><a href="{{ route('register') }}"><i class="fas fa-user-plus nav-icon"></i>Créer un compte</a></li>
                    <li><a href="{{ route('login') }}"><i class="fas fa-sign-in-alt nav-icon"></i>Connexion</a></li>
                    <li><a href="{{ route('about') }}"><i class="fas fa-info-circle nav-icon"></i>À propos</a></li>
                @endif
            </ul>

            {{-- COINS BADGE (visible seulement si connecté) --}}
            @if(session('user.ayira_coins'))
            <div class="coins-badge">
                <i class="fas fa-coins"></i>
                {{ number_format(session('user.ayira_coins', 0)) }}
            </div>
            @endif

            {{-- LANGUAGE TOGGLE (PERMANENT) --}}
            <button class="language-toggle" id="languageToggle" title="Changer de langue" aria-label="Changer de langue">
                FR
            </button>

            {{-- THEME TOGGLE --}}
            <button class="theme-toggle" id="themeToggle" title="Basculer le thème" aria-label="Basculer le thème">
                <i class="fas fa-sun"></i>
            </button>

            {{-- MOBILE MENU BUTTON --}}
            <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        
    </div>
</nav>

<!-- MOBILE MENU -->
<div class="mobile-menu" id="mobileMenu">
    <ul class="mobile-menu-links">
        <li><a href="{{ route('home') }}"><i class="fas fa-home"></i>Accueil</a></li>
        <li><a href="{{ route('marketplace.index') }}"><i class="fas fa-store"></i>Marketplace</a></li>
        <li><a href="{{ route('virtual-tours.index') }}"><i class="fas fa-vr-cardboard"></i>Visite Virtuelle</a></li>
        
        @if(session('user') && session('api_token'))
            {{-- ✅ MENU MOBILE - UTILISATEUR CONNECTÉ --}}
            <li style="border-top: 1px solid rgba(243, 156, 18, 0.2); margin-top: 0.5rem; padding-top: 0.5rem;">
                <a href="{{ route('profile.dashboard') }}"><i class="fas fa-user"></i>Mon Profil</a>
            </li>
            <li><a href="{{ route('profile.coins') }}"><i class="fas fa-coins"></i>Mes Pièces ({{ number_format(session('user.ayira_coins', 0)) }})</a></li>
            <li><a href="{{ route('cart.index') }}"><i class="fas fa-shopping-cart"></i>Mon Panier</a></li>
            <li>
                <form action="{{ route('logout') }}" method="POST" style="width: 100%; margin: 0;">
                    @csrf
                    <button type="submit" style="all: unset; width: 100%;">
                        <span style="color: rgba(255, 255, 255, 0.85); padding: 1rem; border-radius: 8px; display: flex; align-items: center; gap: 0.75rem; font-size: 0.95rem; cursor: pointer; width: 100%;">
                            <i class="fas fa-sign-out-alt"></i>Déconnexion
                        </span>
                    </button>
                </form>
            </li>
        @else
            {{-- ❌ MENU MOBILE - UTILISATEUR NON CONNECTÉ --}}
            <li style="border-top: 1px solid rgba(243, 156, 18, 0.2); margin-top: 0.5rem; padding-top: 0.5rem;">
                <a href="{{ route('register') }}"><i class="fas fa-user-plus"></i>Créer un compte</a>
            </li>
            <li><a href="{{ route('login') }}"><i class="fas fa-sign-in-alt"></i>Connexion</a></li>
            <li><a href="{{ route('about') }}"><i class="fas fa-info-circle"></i>À propos</a></li>
        @endif
    </ul>
</div>

<script>
    // Theme Toggle
    const themeToggle = document.getElementById('themeToggle');
    const savedTheme = localStorage.getItem('ayira-theme') || 'dark';
    
    if (savedTheme === 'light') {
        document.body.classList.add('light-theme');
        themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
    }

    themeToggle.addEventListener('click', () => {
        document.body.classList.toggle('light-theme');
        const isLight = document.body.classList.contains('light-theme');
        themeToggle.innerHTML = isLight ? '<i class="fas fa-moon"></i>' : '<i class="fas fa-sun"></i>';
        localStorage.setItem('ayira-theme', isLight ? 'light' : 'dark');
    });

    // Language Toggle
    const languageToggle = document.getElementById('languageToggle');
    const savedLanguage = localStorage.getItem('ayira-language') || 'FR';
    languageToggle.textContent = savedLanguage;

    languageToggle.addEventListener('click', () => {
        const currentLang = languageToggle.textContent;
        const newLang = currentLang === 'FR' ? 'EN' : 'FR';
        languageToggle.textContent = newLang;
        localStorage.setItem('ayira-language', newLang);
        
        // Ici vous pouvez ajouter la logique de changement de langue
        // Par exemple: window.location.href = `/${newLang.toLowerCase()}`;
        console.log('Langue changée vers:', newLang);
    });

    // Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');

    mobileMenuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('active');
        const icon = mobileMenuBtn.querySelector('i');
        icon.classList.toggle('fa-bars');
        icon.classList.toggle('fa-times');
    });

    // Fermer le menu mobile quand on clique sur un lien
    const mobileMenuLinks = document.querySelectorAll('.mobile-menu-links a, .mobile-menu-links button');
    mobileMenuLinks.forEach(link => {
        link.addEventListener('click', () => {
            mobileMenu.classList.remove('active');
            const icon = mobileMenuBtn.querySelector('i');
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        });
    });

    // Fermer le menu mobile si on clique en dehors
    document.addEventListener('click', (e) => {
        if (!mobileMenu.contains(e.target) && !mobileMenuBtn.contains(e.target) && mobileMenu.classList.contains('active')) {
            mobileMenu.classList.remove('active');
            const icon = mobileMenuBtn.querySelector('i');
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        }
    });
</script>