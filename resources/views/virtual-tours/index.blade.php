@extends('layouts.app')

@section('title', 'AYIRA - Visites Virtuelles 360°')

@push('styles')
<style>
    .vr-container { 
        padding: 3rem 2rem; 
        max-width: 1400px; 
        margin: 0 auto; 
    }
    
    .vr-header {
        text-align: center;
        margin-bottom: 4rem;
    }
    
    .vr-title {
        font-family: 'Cinzel', serif; 
        font-size: 3.5rem; 
        background: linear-gradient(135deg, var(--ayira-orange), #ffd700); 
        -webkit-background-clip: text; 
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 1rem;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    
    .vr-subtitle {
        font-size: 1.3rem; 
        color: rgba(255, 255, 255, 0.8); 
        max-width: 800px; 
        margin: 0 auto 2rem;
        line-height: 1.6;
    }
    
    /* Featured Tours Section */
    .featured-section {
        margin-bottom: 4rem;
    }
    
    .featured-title {
        font-family: 'Cinzel', serif;
        font-size: 2.5rem;
        color: var(--ayira-orange);
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .featured-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }
    
    /* All Tours Grid */
    .vr-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); 
        gap: 2rem; 
    }
    
    .vr-card { 
        background: linear-gradient(145deg, rgba(26, 26, 26, 0.9), rgba(10, 10, 10, 0.9)); 
        border: 2px solid transparent; 
        border-radius: 20px; 
        overflow: hidden; 
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
        position: relative;
    }
    
    .vr-card:hover { 
        border-color: var(--ayira-orange); 
        transform: translateY(-10px) scale(1.02); 
        box-shadow: 0 20px 40px rgba(243, 156, 18, 0.4);
    }
    
    .vr-image { 
        width: 100%; 
        height: 280px; 
        background: linear-gradient(135deg, var(--ayira-brown), var(--ayira-orange)); 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        font-size: 6rem;
        position: relative;
        overflow: hidden;
    }

    .vr-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .vr-card:hover .vr-image img {
        transform: scale(1.1);
    }

    .vr-image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.7) 100%);
        opacity: 0;
        transition: opacity 0.3s;
    }

    .vr-card:hover .vr-image-overlay {
        opacity: 1;
    }
    
    .vr-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: var(--ayira-orange);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: bold;
        box-shadow: 0 3px 10px rgba(243, 156, 18, 0.5);
        z-index: 2;
    }

    .vr-badge.featured {
        background: linear-gradient(135deg, #ffd700, var(--ayira-orange));
        animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }
    
    .vr-info { 
        padding: 2rem; 
    }
    
    .vr-title-card { 
        font-family: 'Cinzel', serif; 
        font-size: 1.6rem; 
        color: var(--ayira-orange); 
        margin-bottom: 1rem;
        line-height: 1.3;
    }
    
    .vr-description {
        color: rgba(255, 255, 255, 0.75);
        line-height: 1.6;
        margin-bottom: 1.5rem;
        font-size: 0.95rem;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .vr-meta {
        display: flex;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
    }

    .vr-meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
    }

    .vr-meta-item i {
        color: var(--ayira-orange);
    }
    
    .vr-btn { 
        width: 100%; 
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red)); 
        color: white; 
        padding: 1rem 1.5rem; 
        border: none; 
        border-radius: 25px; 
        cursor: pointer; 
        font-size: 1.1rem;
        font-weight: 600;
        transition: all 0.3s;
        text-decoration: none;
        display: block;
        text-align: center;
        box-shadow: 0 4px 15px rgba(243, 156, 18, 0.3);
    }

    .vr-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(243, 156, 18, 0.5);
        text-decoration: none;
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 5rem 2rem;
        background: linear-gradient(145deg, rgba(26, 26, 26, 0.9), rgba(10, 10, 10, 0.9));
        border-radius: 20px;
        margin-top: 3rem;
    }

    .empty-state-icon {
        font-size: 8rem;
        opacity: 0.3;
        margin-bottom: 2rem;
    }

    .empty-state-text {
        color: rgba(255, 255, 255, 0.7);
        font-size: 1.3rem;
        margin-bottom: 1rem;
    }

    @media (max-width: 768px) {
        .vr-title {
            font-size: 2.5rem;
        }
        
        .vr-grid,
        .featured-grid {
            grid-template-columns: 1fr;
        }
        
        .vr-image {
            height: 220px;
        }
    }
</style>
@endpush

@section('content')
<div class="vr-container">
    <!-- Header -->
    <div class="vr-header">
        <h1 class="vr-title">🥽 VISITES VIRTUELLES 360°</h1>
        <p class="vr-subtitle">
            Explorez nos expositions en réalité virtuelle depuis chez vous. 
            Une immersion totale dans l'art et la culture africaine.
        </p>
    </div>

    @if(session('error'))
        <div style="background: rgba(220, 53, 69, 0.2); border: 2px solid #dc3545; padding: 1.5rem; border-radius: 15px; margin-bottom: 2rem; text-align: center;">
            <p style="color: #ff6b6b; margin: 0; font-size: 1.1rem;">
                <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
            </p>
        </div>
    @endif

    <!-- Featured Tours -->
    @if(!empty($featuredTours) && count($featuredTours) > 0)
        <div class="featured-section">
            <h2 class="featured-title">⭐ Visites en Vedette</h2>
            <div class="featured-grid">
                @foreach($featuredTours as $tour)
                    <a href="{{ route('virtual-tours.show', $tour['id']) }}" style="text-decoration: none;">
                        <div class="vr-card">
                            <div class="vr-image">
                                @if(!empty($tour['main_image_url']))
                                    <img src="{{ $tour['main_image_url'] }}" alt="{{ $tour['title'] }}" loading="lazy">
                                @elseif(!empty($tour['thumbnail_url']))
                                    <img src="{{ $tour['thumbnail_url'] }}" alt="{{ $tour['title'] }}" loading="lazy">
                                @else
                                    <span>{{ $tour['icon'] ?? '🏛️' }}</span>
                                @endif
                                <div class="vr-image-overlay"></div>
                                <span class="vr-badge featured">⭐ VEDETTE</span>
                            </div>
                            <div class="vr-info">
                                <h3 class="vr-title-card">{{ $tour['title'] }}</h3>
                                
                                @if(!empty($tour['description']))
                                    <p class="vr-description">{{ $tour['description'] }}</p>
                                @endif

                                <div class="vr-meta">
                                    @if(!empty($tour['duration']))
                                        <div class="vr-meta-item">
                                            <i class="fas fa-clock"></i>
                                            <span>{{ $tour['duration'] }} min</span>
                                        </div>
                                    @endif

                                    @if(!empty($tour['views_count']))
                                        <div class="vr-meta-item">
                                            <i class="fas fa-eye"></i>
                                            <span>{{ number_format($tour['views_count']) }} vues</span>
                                        </div>
                                    @endif

                                    @if(!empty($tour['category']['name']))
                                        <div class="vr-meta-item">
                                            <i class="fas fa-folder"></i>
                                            <span>{{ $tour['category']['name'] }}</span>
                                        </div>
                                    @endif
                                </div>

                                <span class="vr-btn">
                                    <i class="fas fa-vr-cardboard"></i> Découvrir
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <!-- All Tours -->
    @if(!empty($tours) && count($tours) > 0)
        <div>
            <h2 style="font-family: 'Cinzel', serif; font-size: 2.5rem; color: var(--ayira-orange); text-align: center; margin-bottom: 2rem;">
                🌍 Toutes les Visites
            </h2>
            
            <div class="vr-grid">
                @foreach($tours as $tour)
                    @if(empty($tour['is_featured']) || !$tour['is_featured'])
                        <a href="{{ route('virtual-tours.show', $tour['id']) }}" style="text-decoration: none;">
                            <div class="vr-card">
                                <div class="vr-image">
                                    @if(!empty($tour['main_image_url']))
                                        <img src="{{ $tour['main_image_url'] }}" alt="{{ $tour['title'] }}" loading="lazy">
                                    @elseif(!empty($tour['thumbnail_url']))
                                        <img src="{{ $tour['thumbnail_url'] }}" alt="{{ $tour['title'] }}" loading="lazy">
                                    @else
                                        <span>{{ $tour['icon'] ?? '🏛️' }}</span>
                                    @endif
                                    <div class="vr-image-overlay"></div>
                                    
                                    @if(!empty($tour['type']))
                                        <span class="vr-badge">
                                            @if($tour['type'] == 'image_360')
                                                📷 360°
                                            @elseif($tour['type'] == 'video_360')
                                                🎥 360°
                                            @else
                                                🔗 Embed
                                            @endif
                                        </span>
                                    @endif
                                </div>
                                <div class="vr-info">
                                    <h3 class="vr-title-card">{{ $tour['title'] }}</h3>
                                    
                                    @if(!empty($tour['description']))
                                        <p class="vr-description">{{ $tour['description'] }}</p>
                                    @endif

                                    <div class="vr-meta">
                                        @if(!empty($tour['duration']))
                                            <div class="vr-meta-item">
                                                <i class="fas fa-clock"></i>
                                                <span>{{ $tour['duration'] }} min</span>
                                            </div>
                                        @endif

                                        @if(!empty($tour['views_count']))
                                            <div class="vr-meta-item">
                                                <i class="fas fa-eye"></i>
                                                <span>{{ number_format($tour['views_count']) }} vues</span>
                                            </div>
                                        @endif

                                        @if(!empty($tour['category']['name']))
                                            <div class="vr-meta-item">
                                                <i class="fas fa-folder"></i>
                                                <span>{{ $tour['category']['name'] }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    <span class="vr-btn">
                                        <i class="fas fa-vr-cardboard"></i> Lancer la visite
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    @else
        <!-- Empty State -->
        <div class="empty-state">
            <div class="empty-state-icon">🏛️</div>
            <p class="empty-state-text">Aucune visite virtuelle disponible pour le moment</p>
            <p style="color: rgba(255, 255, 255, 0.5); font-size: 1.1rem;">
                De nouvelles visites immersives seront bientôt ajoutées. Revenez nous voir !
            </p>
        </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🏛️ Virtual Tours Index Page Loaded');
    console.log('Tours count:', {{ !empty($tours) ? count($tours) : 0 }});
    console.log('Featured tours:', {{ !empty($featuredTours) ? count($featuredTours) : 0 }});
    
    // Animation au scroll
    const cards = document.querySelectorAll('.vr-card');
    
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '0';
                    entry.target.style.transform = 'translateY(30px)';
                    
                    setTimeout(() => {
                        entry.target.style.transition = 'all 0.6s ease';
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, 50);
                }, index * 100);
                
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    cards.forEach(card => {
        observer.observe(card);
    });
});
</script>
@endpush
@endsection