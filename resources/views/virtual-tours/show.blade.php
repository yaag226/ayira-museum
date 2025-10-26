@extends('layouts.app')

@section('title', $tour['title'] ?? 'Visite Virtuelle - AYIRA')

@push('styles')
<style>
    .tour-detail-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 3rem 2rem;
        min-height: calc(100vh - 200px);
    }
    
    .tour-header {
        background: linear-gradient(145deg, rgba(26, 26, 26, 0.95), rgba(10, 10, 10, 0.95));
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 3rem;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
    }
    
    .tour-hero-image {
        width: 100%;
        height: 500px;
        background: linear-gradient(135deg, var(--ayira-brown), var(--ayira-orange));
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 8rem;
        position: relative;
        overflow: hidden;
    }
    
    .tour-hero-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: absolute;
        top: 0;
        left: 0;
    }
    
    .tour-hero-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
        padding: 3rem 2rem 2rem;
        color: white;
    }
    
    .tour-hero-title {
        font-family: 'Cinzel', serif;
        font-size: 3rem;
        margin: 0;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    }
    
    .tour-content {
        padding: 3rem;
    }
    
    .tour-title {
        font-family: 'Cinzel', serif;
        font-size: 2.5rem;
        color: var(--ayira-orange);
        margin-bottom: 1rem;
    }
    
    .tour-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 2rem;
        margin: 2rem 0;
        padding: 1.5rem;
        background: rgba(0, 0, 0, 0.3);
        border-radius: 10px;
    }
    
    .tour-meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: rgba(255, 255, 255, 0.8);
    }
    
    .tour-meta-item i {
        color: var(--ayira-orange);
        font-size: 1.2rem;
    }
    
    .tour-description {
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.8;
        font-size: 1.1rem;
        margin: 2rem 0;
    }
    
    .tour-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }
    
    .btn-launch {
        flex: 1;
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        padding: 1.5rem 2rem;
        border: none;
        border-radius: 30px;
        font-size: 1.2rem;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        font-weight: 600;
        box-shadow: 0 5px 20px rgba(243, 156, 18, 0.3);
    }
    
    .btn-launch:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(243, 156, 18, 0.5);
        text-decoration: none;
        color: white;
    }
    
    .btn-back {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        padding: 1.5rem 2rem;
        border: 2px solid var(--ayira-orange);
        border-radius: 30px;
        font-size: 1.2rem;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }
    
    .btn-back:hover {
        background: rgba(243, 156, 18, 0.2);
        text-decoration: none;
        color: white;
    }
    
    .tour-features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin: 3rem 0;
    }
    
    .feature-card {
        background: rgba(0, 0, 0, 0.3);
        padding: 1.5rem;
        border-radius: 15px;
        text-align: center;
        border: 2px solid transparent;
        transition: all 0.3s;
    }
    
    .feature-card:hover {
        border-color: var(--ayira-orange);
        transform: translateY(-5px);
    }
    
    .feature-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
    }
    
    .feature-title {
        color: var(--ayira-orange);
        font-weight: bold;
        margin-bottom: 0.5rem;
        font-size: 1.1rem;
    }
    
    .feature-text {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.9rem;
        line-height: 1.4;
    }
    
    .tour-badge {
        display: inline-block;
        background: var(--ayira-orange);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
        margin-right: 0.5rem;
        margin-bottom: 0.5rem;
        box-shadow: 0 2px 8px rgba(243, 156, 18, 0.3);
    }

    .tour-badge.featured {
        background: linear-gradient(135deg, #ffd700, #f39c12);
        animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    @media (max-width: 768px) {
        .tour-hero-image {
            height: 300px;
        }
        
        .tour-hero-title {
            font-size: 2rem;
        }
        
        .tour-content {
            padding: 2rem 1.5rem;
        }
        
        .tour-actions {
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')
<div class="tour-detail-container">
    <div class="tour-header">
        <!-- Hero Image with Overlay -->
        <div class="tour-hero-image">
            @if(!empty($tour['main_image_url']))
                <img src="{{ $tour['main_image_url'] }}" alt="{{ $tour['title'] }}" loading="lazy">
                <div class="tour-hero-overlay">
                    <h1 class="tour-hero-title">{{ $tour['title'] }}</h1>
                </div>
            @elseif(!empty($tour['thumbnail_url']))
                <img src="{{ $tour['thumbnail_url'] }}" alt="{{ $tour['title'] }}" loading="lazy">
                <div class="tour-hero-overlay">
                    <h1 class="tour-hero-title">{{ $tour['title'] }}</h1>
                </div>
            @elseif(!empty($tour['icon']))
                <span>{{ $tour['icon'] }}</span>
            @else
                <span>🏛️</span>
            @endif
        </div>
        
        <!-- Content -->
        <div class="tour-content">
            @if(empty($tour['main_image_url']) && empty($tour['thumbnail_url']))
                <h1 class="tour-title">{{ $tour['title'] }}</h1>
            @endif
            
            <!-- Badges -->
            <div style="margin-bottom: 1.5rem;">
                @if(!empty($tour['is_featured']) && $tour['is_featured'])
                    <span class="tour-badge featured">⭐ En Vedette</span>
                @endif
                
                @if(!empty($tour['category']['name']))
                    <span class="tour-badge">📂 {{ $tour['category']['name'] }}</span>
                @endif
                
                @if(!empty($tour['vr_type']))
                    <span class="tour-badge">🥽 {{ ucfirst($tour['vr_type']) }}</span>
                @endif

                @if(!empty($tour['type_display']))
                    <span class="tour-badge">
                        @if($tour['type'] == 'image_360')
                            📷
                        @elseif($tour['type'] == 'video_360')
                            🎥
                        @else
                            🔗
                        @endif
                        {{ $tour['type_display'] }}
                    </span>
                @endif
            </div>
            
            <!-- Meta Information -->
            <div class="tour-meta">
                @if(!empty($tour['duration']))
                    <div class="tour-meta-item">
                        <i class="fas fa-clock"></i>
                        <span><strong>{{ $tour['duration'] }}</strong> minutes</span>
                    </div>
                @endif
                
                @if(!empty($tour['views_count']))
                    <div class="tour-meta-item">
                        <i class="fas fa-eye"></i>
                        <span><strong>{{ number_format($tour['views_count']) }}</strong> vues</span>
                    </div>
                @endif
                
                @if(!empty($tour['artworks_count']))
                    <div class="tour-meta-item">
                        <i class="fas fa-images"></i>
                        <span><strong>{{ $tour['artworks_count'] }}</strong> œuvres</span>
                    </div>
                @endif
                
                <div class="tour-meta-item">
                    <i class="fas fa-calendar"></i>
                    <span>Créé le <strong>{{ \Carbon\Carbon::parse($tour['created_at'])->format('d/m/Y') }}</strong></span>
                </div>
            </div>
            
            <!-- Description -->
            @if(!empty($tour['description']))
                <div class="tour-description">
                    <h3 style="color: var(--ayira-orange); margin-bottom: 1rem; font-family: 'Cinzel', serif;">
                        📖 Description
                    </h3>
                    <div style="padding-left: 1rem; border-left: 3px solid var(--ayira-orange);">
                        {!! nl2br(e($tour['description'])) !!}
                    </div>
                </div>
            @endif
            
            <!-- Features -->
            <div style="margin-top: 3rem;">
                <h3 style="color: var(--ayira-orange); margin-bottom: 1.5rem; font-family: 'Cinzel', serif; text-align: center; font-size: 2rem;">
                    ✨ Caractéristiques
                </h3>
                <div class="tour-features">
                    <div class="feature-card">
                        <div class="feature-icon">🥽</div>
                        <div class="feature-title">Expérience VR</div>
                        <div class="feature-text">Navigation 360° immersive et interactive</div>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">🎨</div>
                        <div class="feature-title">Haute Qualité</div>
                        <div class="feature-text">Images haute résolution pour une expérience optimale</div>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">📊</div>
                        <div class="feature-title">Audio Guide</div>
                        <div class="feature-text">Narration professionnelle et informative</div>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">📱</div>
                        <div class="feature-title">Multi-plateforme</div>
                        <div class="feature-text">Compatible mobile, PC et casque VR</div>
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="tour-actions">
                <a href="{{ route('virtual-tours.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Retour aux Visites
                </a>
                <a href="{{ route('virtual-tours.launch', $tour['id']) }}" class="btn-launch">
                    <i class="fas fa-vr-cardboard"></i> Lancer la Visite Virtuelle
                </a>
            </div>

            <!-- External URL if available -->
            @if(!empty($tour['external_url']))
                <div style="margin-top: 2rem; padding: 1.5rem; background: rgba(243, 156, 18, 0.1); border: 2px solid var(--ayira-orange); border-radius: 15px; text-align: center;">
                    <p style="color: rgba(255, 255, 255, 0.8); margin-bottom: 1rem;">
                        🔗 Cette visite est également disponible sur une plateforme externe
                    </p>
                    <a href="{{ $tour['external_url'] }}" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="btn-back"
                       style="display: inline-block;">
                        <i class="fas fa-external-link-alt"></i> Ouvrir sur la plateforme externe
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Additional Information -->
    @if(!empty($tour['category']))
        <div style="background: linear-gradient(145deg, rgba(26, 26, 26, 0.95), rgba(10, 10, 10, 0.95)); padding: 2rem; border-radius: 20px; margin-bottom: 2rem;">
            <h3 style="color: var(--ayira-orange); margin-bottom: 1rem; font-family: 'Cinzel', serif;">
                📂 Plus dans cette catégorie
            </h3>
            <p style="color: rgba(255, 255, 255, 0.8);">
                Explorez d'autres visites dans la catégorie <strong>{{ $tour['category']['name'] }}</strong>
            </p>
            <a href="{{ route('virtual-tours.index') }}?category={{ $tour['category']['id'] }}" 
               class="btn-back" 
               style="display: inline-block; margin-top: 1rem;">
                Voir toutes les visites de cette catégorie
            </a>
        </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🏛️ Virtual Tour Detail Page Loaded');
    console.log('Tour ID:', {{ $tour['id'] ?? 'null' }});
    console.log('Tour Title:', '{{ $tour['title'] ?? 'N/A' }}');
    
    // Animation au scroll pour les feature cards
    const featureCards = document.querySelectorAll('.feature-card');
    
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '0';
                entry.target.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    entry.target.style.transition = 'all 0.5s ease';
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, 100);
                
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    featureCards.forEach(card => {
        observer.observe(card);
    });
});
</script>
@endpush
@endsection