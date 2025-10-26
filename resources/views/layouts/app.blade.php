<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AYIRA - Musée Virtuel Africain')</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-black: #000000;
            --secondary-black: #0a0a0a;
            --tertiary-black: #1a1a1a;
            --ayira-orange: #f39c12;
            --ayira-orange-dark: #d68910;
            --ayira-brown: #8b4513;
            --ayira-red: #d32f2f;
            --gold: #ffd700;
            --white: #ffffff;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--primary-black);
            color: var(--white);
            overflow-x: hidden;
        }

        /* Animated Background */
        .bg-pattern {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(243, 156, 18, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(139, 69, 19, 0.05) 0%, transparent 50%);
            z-index: -1;
        }

        /* NAVBAR PROFESSIONNELLE */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(0, 0, 0, 0.98);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(243, 156, 18, 0.2);
            z-index: 1000;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.8);
        }

        .navbar-container {
            max-width: 1920px;
            margin: 0 auto;
            padding: 0 3rem;
            display: grid;
            grid-template-columns: 300px 1fr 300px;
            align-items: center;
            height: 80px;
            gap: 2rem;
        }

        /* LOGO SECTION */
        .logo-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo {
            height: 45px;
            width: auto;
            filter: drop-shadow(0 0 15px rgba(243, 156, 18, 0.4));
            transition: all 0.3s ease;
        }

        .logo:hover {
            filter: drop-shadow(0 0 25px rgba(243, 156, 18, 0.6));
        }

        /* CENTER SECTION - METAVERSE BUTTON */
        .nav-center {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .metaverse-btn {
            position: relative;
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 50%, #d32f2f 100%);
            color: var(--white);
            padding: 0.75rem 2.5rem;
            border: none;
            border-radius: 8px;
            font-family: 'Cinzel', serif;
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 15px rgba(243, 156, 18, 0.3);
            overflow: hidden;
        }

        .metaverse-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .metaverse-btn:hover::before {
            left: 100%;
        }

        .metaverse-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(243, 156, 18, 0.5);
        }

        .metaverse-btn:active {
            transform: translateY(0);
        }

        /* RIGHT SECTION - NAVIGATION LINKS */
        .nav-right {
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .nav-links {
            display: flex;
            gap: 0.5rem;
            list-style: none;
            align-items: center;
        }

        .nav-links a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.6rem 1rem;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            position: relative;
        }

        .nav-links a:hover {
            color: var(--ayira-orange);
            background: rgba(243, 156, 18, 0.1);
        }

        .nav-icon {
            font-size: 1rem;
            opacity: 0.9;
        }

        /* Mobile Menu */
        .mobile-menu-btn {
            display: none;
            background: rgba(243, 156, 18, 0.1);
            border: 1px solid rgba(243, 156, 18, 0.3);
            color: var(--ayira-orange);
            padding: 0.75rem;
            border-radius: 8px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s;
        }

        .mobile-menu-btn:hover {
            background: rgba(243, 156, 18, 0.2);
            border-color: var(--ayira-orange);
        }

        /* Main Content */
        .main-content {
            margin-top: 80px;
            min-height: calc(100vh - 80px);
        }

        /* Footer */
        .footer {
            background: var(--secondary-black);
            border-top: 1px solid rgba(243, 156, 18, 0.2);
            padding: 4rem 2rem 2rem;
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
            color: var(--ayira-orange);
            margin-bottom: 1.5rem;
            font-weight: 600;
        }

        .footer-section p {
            color: rgba(255, 255, 255, 0.6);
            line-height: 1.8;
            margin-bottom: 1rem;
        }

        .footer-section a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            display: block;
            margin: 0.75rem 0;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .footer-section a:hover {
            color: var(--ayira-orange);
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
            background: rgba(243, 156, 18, 0.1);
            border: 1px solid rgba(243, 156, 18, 0.3);
            color: var(--ayira-orange);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 1.1rem;
            transition: all 0.3s;
            padding: 0;
        }

        .social-links a:hover {
            background: var(--ayira-orange);
            color: var(--primary-black);
            border-color: var(--ayira-orange);
            transform: translateY(-3px);
        }

        .newsletter-form {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .newsletter-input {
            flex: 1;
            padding: 0.75rem 1rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 6px;
            color: var(--white);
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .newsletter-input:focus {
            outline: none;
            border-color: var(--ayira-orange);
            background: rgba(255, 255, 255, 0.08);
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
            box-shadow: 0 5px 15px rgba(243, 156, 18, 0.4);
        }

        .copyright {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 2rem;
            text-align: center;
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.9rem;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .navbar-container {
                grid-template-columns: 1fr auto 1fr;
                padding: 0 2rem;
            }

            .nav-links {
                gap: 0.25rem;
            }

            .nav-links a {
                padding: 0.5rem 0.75rem;
                font-size: 0.85rem;
            }
        }

        @media (max-width: 1024px) {
            .nav-links {
                display: none;
            }

            .mobile-menu-btn {
                display: block;
            }

            .navbar-container {
                grid-template-columns: auto 1fr auto;
            }

            .nav-center {
                justify-content: flex-end;
            }

            .metaverse-btn {
                padding: 0.65rem 1.5rem;
                font-size: 0.85rem;
            }
        }

        @media (max-width: 768px) {
            .navbar-container {
                padding: 0 1rem;
                height: 70px;
            }

            .logo {
                height: 35px;
            }

            .metaverse-btn {
                padding: 0.5rem 1rem;
                font-size: 0.75rem;
            }
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.8s ease-out;
        }
    </style>

    @stack('styles')
</head>
<body>
    <div class="bg-pattern"></div>

    <!-- NAVBAR PROFESSIONNELLE -->
    <nav class="navbar">
        <div class="navbar-container">

            <!-- CENTER: METAVERSE BUTTON -->
            <div class="nav-center">
                <a href="{{ route('metaverse') }}" class="metaverse-btn">
                    <i class="fas fa-cube"></i>
                    <span>LE MÉTAVERSE CULTUREL</span>
                </a>
            </div>

            <!-- RIGHT: NAVIGATION LINKS -->
        <!-- HEADER -->
    @include('components.header')
    </nav>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- FOOTER -->
    @include('components.footer')

    @stack('scripts')
</body>
</html>