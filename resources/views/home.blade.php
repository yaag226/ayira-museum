<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AYIRA - Musée Virtuel Africain</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS Externe -->
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    
    <!-- Three.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js"></script>
    
</head>
<body>
    <!-- HEADER -->
    @include('components.header')

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <!-- ========== HERO SECTION ========== -->
        <section class="hero-immersive">
            <!-- Lumières néon d'ambiance -->
            <div class="neon-lights">
                <div class="neon-orb orange"></div>
                <div class="neon-orb red"></div>
                <div class="neon-orb gold"></div>
            </div>
            
            <div class="hero-layout">
                <!-- Section gauche : Modèles 3D -->
                <div class="hero-left">
                    <div class="lion-3d-container">
                        <canvas id="lion-canvas"></canvas>
                    </div>
                </div>

                <!-- Section droite : Contenu textuel -->
                <div class="hero-right">
                    <div class="hero-content">
                        <h1 class="hero-title">AYIRA</h1>
                        <p class="hero-subtitle">Musée Virtuel Africain</p>
                        <p class="hero-description">
                            Plongez dans un voyage extraordinaire à travers les richesses culturelles de l'Afrique. 
                            Explorez l'art, l'histoire et les traditions dans un métaverse immersif.
                        </p>
                        
                        <a href="{{ route('metaverse') }}" class="cta-button">
                
                            <span>ENTRER DANS LE MUSÉE</span>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Indicateur de scroll -->
            <div class="scroll-indicator">
                <div class="scroll-mouse">
                    <div class="scroll-wheel"></div>
                </div>
            </div>
        </section>
        
        <!-- ========== SECTION COLLECTIONS (DONNÉES DE L'API) ========== -->
        <section class="collections-section" id="collections">
            <div class="collections-container">
                <h2 class="collections-title" data-scroll-animate>
                    Découvrez Nos Collections
                </h2>
                
                <div class="collections-grid">
                    @if(!empty($featuredArtworks) && count($featuredArtworks) > 0)
                        @foreach($featuredArtworks as $artwork)
                        <div class="collection-card" data-scroll-animate onclick="window.location.href='{{ route('marketplace.show', $artwork['id']) }}'">
                            <img src="{{ $artwork['main_image_url'] ?? 'https://images.unsplash.com/photo-1582555172866-f73bb12a2ab3?w=800&q=80' }}" 
                                 alt="{{ $artwork['title'] }}" 
                                 class="collection-image">
                            <div class="collection-info">
                                <h3 class="collection-title">{{ $artwork['title'] }}</h3>
                                <p class="collection-description">
                                    {{ Str::limit($artwork['description'] ?? 'Œuvre d\'art africaine authentique', 100) }}
                                </p>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <!-- Cartes par défaut si pas de données -->
                        <div class="collection-card" data-scroll-animate>
                            <img src="https://images.unsplash.com/photo-1523438097201-512ae7d59c44?w=800&q=80" 
                                 alt="Royautés Africaines" 
                                 class="collection-image">
                            <div class="collection-info">
                                <h3 class="collection-title">Royautés Africaines</h3>
                                <p class="collection-description">
                                    Explorez les trônes et insignes des grands royaumes d'Afrique
                                </p>
                            </div>
                        </div>
                        
                        <div class="collection-card" data-scroll-animate>
                            <img src="https://images.unsplash.com/photo-1582555172866-f73bb12a2ab3?w=800&q=80" 
                                 alt="Masques Rituels" 
                                 class="collection-image">
                            <div class="collection-info">
                                <h3 class="collection-title">Masques Rituels</h3>
                                <p class="collection-description">
                                    Découvrez la symbolique des masques traditionnels
                                </p>
                            </div>
                        </div>
                        
                        <div class="collection-card" data-scroll-animate>
                            <img src="https://images.unsplash.com/photo-1547826039-bfc35e0f1ea8?w=800&q=80" 
                                 alt="Art Contemporain" 
                                 class="collection-image">
                            <div class="collection-info">
                                <h3 class="collection-title">Art Contemporain</h3>
                                <p class="collection-description">
                                    Les créations des artistes africains modernes
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
                
                <!-- Bouton pour voir toutes les œuvres -->
                <div style="text-align: center; margin-top: 3rem;">
                    <a href="{{ route('marketplace.index') }}" class="cta-button">
                        <span>VOIR TOUTES LES ŒUVRES</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- ========== SECTION CATÉGORIES (DONNÉES DE L'API) ========== -->
        @if(!empty($categories) && count($categories) > 0)
        <section class="collections-section">
            <div class="collections-container">
                <h2 class="collections-title" data-scroll-animate>
                    Explorez par Catégorie
                </h2>
                
                <div class="collections-grid">
                    @foreach($categories as $category)
                    @php
                        // 🖼️ Gestion de l'image de la catégorie
                        $categoryImage = null;
                        
                        // Vérifier image_url en priorité
                        if (!empty($category['image_url'])) {
                            $categoryImage = $category['image_url'];
                        }
                        // Sinon vérifier image
                        elseif (!empty($category['image'])) {
                            // Si c'est une URL complète
                            if (str_starts_with($category['image'], 'http://') || str_starts_with($category['image'], 'https://')) {
                                $categoryImage = $category['image'];
                            }
                            // Si c'est un chemin relatif
                            else {
                                $categoryImage = asset('storage/' . $category['image']);
                            }
                        }
                        
                        // Image par défaut si rien n'est trouvé
                        if (empty($categoryImage)) {
                            // Images par défaut variées
                            $defaultImages = [
                                'https://images.unsplash.com/photo-1582555172866-f73bb12a2ab3?w=800&q=80',
                                'https://images.unsplash.com/photo-1523438097201-512ae7d59c44?w=800&q=80',
                                'https://images.unsplash.com/photo-1547826039-bfc35e0f1ea8?w=800&q=80',
                                'https://images.unsplash.com/photo-1577083552431-6e5fd01988ec?w=800&q=80',
                                'https://images.unsplash.com/photo-1549887534-1541e9326642?w=800&q=80',
                            ];
                            $categoryImage = $defaultImages[($category['id'] ?? 0) % count($defaultImages)];
                        }
                    @endphp
                    
                    <div class="collection-card" data-scroll-animate onclick="window.location.href='{{ route('marketplace.category', $category['id']) }}'">
                        <img src="{{ $categoryImage }}" 
                             alt="{{ $category['name'] }}" 
                             class="collection-image"
                             onerror="this.src='https://images.unsplash.com/photo-1582555172866-f73bb12a2ab3?w=800&q=80'">
                        <div class="collection-info">
                            <h3 class="collection-title">
                                @if(!empty($category['icon']))
                                    <span style="margin-right: 0.5rem;">{{ $category['icon'] }}</span>
                                @endif
                                {{ $category['name'] }}
                            </h3>
                            <p class="collection-description">
                                {{ $category['active_artworks_count'] ?? 0 }} œuvre(s) disponible(s)
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- ========== SECTION VISITES VIRTUELLES (DONNÉES DE L'API) ========== -->
        @if(!empty($virtualTours) && count($virtualTours) > 0)
        <section class="collections-section">
            <div class="collections-container">
                <h2 class="collections-title" data-scroll-animate>
                    Visites Virtuelles 360°
                </h2>
                
                <div class="collections-grid">
                    @foreach($virtualTours as $tour)
                    <div class="collection-card" data-scroll-animate onclick="window.location.href='{{ route('virtual-tours.show', $tour['id']) }}'">
                        <img src="{{ $tour['thumbnail'] ?? 'https://images.unsplash.com/photo-1523438097201-512ae7d59c44?w=800&q=80' }}" 
                             alt="{{ $tour['title'] }}" 
                             class="collection-image">
                        <div class="collection-info">
                            <h3 class="collection-title">{{ $tour['title'] }}</h3>
                            <p class="collection-description">
                                <i class="fas fa-vr-cardboard"></i> Visite immersive 360°
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div style="text-align: center; margin-top: 3rem;">
                    <a href="{{ route('virtual-tours.index') }}" class="cta-button">
                        <i class="fas fa-vr-cardboard"></i>
                        <span>TOUTES LES VISITES</span>
                    </a>
                </div>
            </div>
        </section>
        @endif

      <!-- ========== SECTION ÉVÉNEMENTS À VENIR (DONNÉES DE L'API) ========== -->
        
        @if(!empty($upcomingEvents) && is_array($upcomingEvents) && count($upcomingEvents) > 0)
        <section class="collections-section">
            <div class="collections-container">
                <h2 class="collections-title" data-scroll-animate>
                    <i class="fas fa-calendar-alt" style="margin-right: 1rem; color: #ff6b35;"></i>
                    Événements À Venir
                </h2>
                
                <div class="collections-grid">
                    @foreach($upcomingEvents as $event)
                    @php
                        // 🖼️ Gestion robuste des images
                        $eventImage = null;
                        
                        // Vérifier image_url en priorité
                        if (!empty($event['image_url'])) {
                            $eventImage = $event['image_url'];
                        }
                        // Sinon vérifier image
                        elseif (!empty($event['image'])) {
                            // Si c'est une URL complète
                            if (str_starts_with($event['image'], 'http://') || str_starts_with($event['image'], 'https://')) {
                                $eventImage = $event['image'];
                            }
                            // Si c'est un chemin relatif
                            else {
                                $eventImage = asset('storage/' . $event['image']);
                            }
                        }
                        
                        // Image par défaut si rien n'est trouvé
                        if (empty($eventImage)) {
                            // Choisir une image par défaut basée sur l'ID pour varier
                            $defaultImages = [
                                'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&q=80',
                                'https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?w=800&q=80',
                                'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=800&q=80',
                                'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=800&q=80',
                            ];
                            $eventImage = $defaultImages[($event['id'] ?? 0) % count($defaultImages)];
                        }
                    @endphp
                    
                    <div class="collection-card event-card" data-scroll-animate onclick="window.location.href='{{ route('metaverse', ['event' => $event['id']]) }}'">
                        <div class="event-badge">
                            <i class="fas fa-calendar-check"></i>
                            {{ \Carbon\Carbon::parse($event['start_date'])->format('d M Y') }}
                        </div>
                        
                        <img src="{{ $eventImage }}" 
                             alt="{{ $event['title'] }}" 
                             class="collection-image"
                             onerror="this.src='https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&q=80'">
                        
                        <div class="collection-info">
                            <h3 class="collection-title">{{ $event['title'] }}</h3>
                            <p class="collection-description">
                                <i class="fas fa-map-marker-alt" style="color: #ff6b35; margin-right: 0.5rem;"></i>
                                {{ $event['location'] ?? 'Musée Virtuel AYIRA' }}
                            </p>
                            @if(isset($event['description']))
                            <p class="collection-description" style="margin-top: 0.5rem; font-size: 0.9rem;">
                                {{ Str::limit($event['description'], 80) }}
                            </p>
                            @endif
                            <div class="event-cta" style="margin-top: 1rem; display: flex; align-items: center; gap: 0.5rem; color: #ff6b35; font-weight: 600;">
                                <i class="fas fa-vr-cardboard"></i>
                                <span>Visiter dans le Musée 3D</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div style="text-align: center; margin-top: 3rem;">
                    <a href="{{ route('events.index') }}" class="cta-button">
                        <i class="fas fa-calendar-alt"></i>
                        <span>TOUS LES ÉVÉNEMENTS</span>
                    </a>
                </div>
            </div>
        </section>
        @else
        <!-- Message si aucun événement -->
        <section class="collections-section" style="background: linear-gradient(180deg, #0a0505 0%, #1a0a0a 100%); padding: 4rem 0;">
            <div class="collections-container" style="text-align: center;">
                <i class="fas fa-calendar-times" style="font-size: 4rem; color: #ff6b35; margin-bottom: 1rem;"></i>
                <h3 style="color: #fff; font-size: 1.5rem; margin-bottom: 0.5rem;">Aucun événement à venir pour le moment</h3>
                <p style="color: #ccc;">De nouveaux événements seront bientôt annoncés. Revenez régulièrement !</p>
            </div>
        </section>
        @endif
    </main>

    <!-- FOOTER -->
    @include('components.footer')

    <!-- JavaScript Externe -->
    <script src="{{ asset('js/home-3d.js') }}"></script>
    <script src="{{ asset('js/scroll-animations.js') }}"></script>
</body>
</html>