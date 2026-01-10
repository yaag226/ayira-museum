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
    
    <!-- ✅ CSS GLOBAL CORRIGÉ -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <link rel="stylesheet" href="{{ asset('css/profile-theme.css') }}">
    
    <style>
        /* ========================================
           ✅ LAYOUT APP - COMPATIBLE MODE CLAIR
           ======================================== */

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

        /* ✅ BODY - Background dynamique géré par style.css */
        body {
            font-family: 'Inter', sans-serif;
            /* Background géré par style.css */
            overflow-x: hidden;
            transition: background 0.3s ease, color 0.3s ease;
        }

        /* ========================================
           ANIMATED BACKGROUND
           ======================================== */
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
            transition: opacity 0.3s ease;
        }

        /* ✅ Mode clair - Pattern plus subtil */
        body.light-theme .bg-pattern {
            background: 
                radial-gradient(circle at 20% 50%, rgba(243, 156, 18, 0.02) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(139, 69, 19, 0.02) 0%, transparent 50%);
        }

        /* ========================================
           NAVBAR - Déjà gérée par header.blade.php
           ======================================== */

        /* ========================================
           MAIN CONTENT
           ======================================== */
        .main-content {
            margin-top: 80px;
            min-height: calc(100vh - 80px);
            background: transparent; /* ✅ Laisse le body gérer */
            transition: background 0.3s ease;
        }

        /* ========================================
           FOOTER - Déjà géré par footer.blade.php
           ======================================== */

        /* ========================================
           ANIMATIONS
           ======================================== */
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

        /* ========================================
           RESPONSIVE
           ======================================== */
        @media (max-width: 768px) {
            .main-content {
                margin-top: 70px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <div class="bg-pattern"></div>

    <!-- HEADER -->
    @include('components.header')

    <!-- MAIN CONTENT -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- FOOTER -->
    @include('components.footer')

    @stack('scripts')
</body>
</html>