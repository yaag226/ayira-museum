@extends('layouts.app')

@section('title', $artwork['title'] . ' - AYIRA')

@push('styles')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .detail-container {
        min-height: 100vh;
        padding: 2rem 1rem;
        max-width: 1800px;
        margin: 0 auto;
    }

    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(243, 156, 18, 0.3);
        color: var(--ayira-orange);
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.3s ease;
        margin-bottom: 2rem;
        font-weight: 500;
    }

    .back-button:hover {
        background: rgba(243, 156, 18, 0.1);
        transform: translateX(-5px);
        border-color: var(--ayira-orange);
    }

    .product-detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
        margin-bottom: 3rem;
    }

    .visual-section {
        position: sticky;
        top: 2rem;
        height: fit-content;
    }

    .visual-container {
        position: relative;
        width: 100%;
        height: 600px;
        background: rgba(0, 0, 0, 0.4);
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .photo-view {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 2rem;
    }

    .info-section {
        color: white;
    }

    .product-badge-detail {
        display: inline-block;
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        padding: 0.5rem 1.25rem;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 1.5rem;
    }

    .product-title-detail {
        font-family: 'Cinzel', serif;
        font-size: 3rem;
        color: white;
        margin-bottom: 1rem;
        line-height: 1.2;
        font-weight: 700;
    }

    .artist-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(243, 156, 18, 0.2);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        display: flex;
        gap: 1.5rem;
        align-items: center;
    }

    .artist-photo {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--ayira-orange);
    }

    .artist-info {
        flex: 1;
    }

    .artist-name {
        font-size: 1.3rem;
        color: var(--ayira-orange);
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .artist-origin {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.6);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .artist-bio {
        margin-top: 0.75rem;
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .price-section {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(243, 156, 18, 0.2);
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .price-label {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.6);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 0.5rem;
    }

    .price-value {
        font-family: 'Cinzel', serif;
        font-size: 2.5rem;
        color: var(--gold);
        font-weight: 700;
    }

    .price-currency {
        font-size: 1.2rem;
        color: rgba(255, 255, 255, 0.6);
        margin-left: 0.5rem;
    }

    .description-section {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .description-title {
        font-family: 'Cinzel', serif;
        font-size: 1.5rem;
        color: var(--ayira-orange);
        margin-bottom: 1.5rem;
    }

    .description-text {
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.8;
        font-size: 1.05rem;
    }

    .specs-section {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .specs-title {
        font-family: 'Cinzel', serif;
        font-size: 1.5rem;
        color: var(--ayira-orange);
        margin-bottom: 1.5rem;
    }

    .spec-item {
        display: flex;
        justify-content: space-between;
        padding: 1rem 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .spec-item:last-child {
        border-bottom: none;
    }

    .spec-label {
        color: rgba(255, 255, 255, 0.6);
        font-weight: 500;
    }

    .spec-value {
        color: white;
        font-weight: 600;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    .btn-primary {
        flex: 1;
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        border: none;
        padding: 1.25rem 2rem;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        text-decoration: none;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(243, 156, 18, 0.4);
    }

    .btn-secondary {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(243, 156, 18, 0.3);
        color: var(--ayira-orange);
        padding: 1.25rem 2rem;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
    }

    .btn-secondary:hover {
        background: rgba(243, 156, 18, 0.1);
        border-color: var(--ayira-orange);
    }

    .btn-download {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
    }

    .btn-download:hover {
        box-shadow: 0 10px 30px rgba(46, 204, 113, 0.4);
    }

    .download-alert {
        margin-top: 2rem;
        padding: 1.5rem;
        background: rgba(76, 175, 80, 0.1);
        border: 1px solid rgba(76, 175, 80, 0.3);
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 1rem;
        color: #4caf50;
    }

    @media (max-width: 1024px) {
        .product-detail-grid {
            grid-template-columns: 1fr;
        }

        .visual-section {
            position: static;
        }

        .visual-container {
            height: 450px;
        }

        .product-title-detail {
            font-size: 2.2rem;
        }
    }

    @media (max-width: 768px) {
        .detail-container {
            padding: 1rem;
        }

        .product-title-detail {
            font-size: 1.8rem;
        }

        .price-value {
            font-size: 2rem;
        }

        .action-buttons {
            flex-direction: column;
        }

        .visual-container {
            height: 350px;
        }

        .artist-card {
            flex-direction: column;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')
<div class="detail-container">
    <a href="{{ route('marketplace.index') }}" class="back-button">
        <i class="fas fa-arrow-left"></i>
        <span>Retour au Marketplace</span>
    </a>

    <div class="product-detail-grid">
        {{-- SECTION VISUELLE --}}
        <div class="visual-section">
            <div class="visual-container">
                <img 
                    src="{{ $artwork['main_image_url'] ?? $artwork['main_image'] ?? 'https://via.placeholder.com/600x600?text=AYIRA' }}" 
                    alt="{{ $artwork['title'] }}" 
                    class="photo-view"
                    id="photoView"
                    onerror="this.src='https://via.placeholder.com/600x600?text=Image+non+disponible'"
                >
            </div>
        </div>

        {{-- SECTION INFORMATIONS --}}
        <div class="info-section">
            @if($artwork['is_featured'] ?? false)
            <div class="product-badge-detail">â­ En Vedette</div>
            @elseif($artwork['is_free'] ?? false)
            <div class="product-badge-detail">ðŸŽ Gratuit</div>
            @elseif($artwork['is_on_promotion'] ?? false)
            <div class="product-badge-detail">ðŸ”¥ Promo</div>
            @endif
            
            <h1 class="product-title-detail">{{ $artwork['title'] }}</h1>

            {{-- CARTE ARTISTE --}}
          {{-- SECTION DE LA CARTE ARTISTE CORRIGÃ‰E --}}
@if(isset($artwork['artist']))
<div class="artist-card">
    <img 
        src="{{ $artwork['artist']['photo_url'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($artwork['artist']['name']) . '&size=80&background=F39C12&color=fff' }}" 
        alt="{{ $artwork['artist']['name'] }}"
        class="artist-photo"
        onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($artwork['artist']['name']) }}&size=80&background=F39C12&color=fff'"
    >
    <div class="artist-info">
        <div class="artist-name">{{ $artwork['artist']['name'] }}</div>
        <div class="artist-origin">
            <i class="fas fa-map-marker-alt"></i>
            <span>
                @if($artwork['artist']['nationality'])
                    {{ $artwork['artist']['nationality'] }}
                @elseif($artwork['artist']['region'])
                    {{ $artwork['artist']['region'] }}
                @else
                    Afrique
                @endif
            </span>
        </div>
        @if($artwork['artist']['bio'])
        <div class="artist-bio">
            {{ Str::limit($artwork['artist']['bio'], 150) }}
        </div>
        @endif
    </div>
</div>
@else
<p class="artist-name" style="margin-bottom: 2rem;">
    Par {{ $artwork['author_name'] ?? 'Artiste Anonyme' }}
</p>
@endif

            {{-- PRIX --}}
            <div class="price-section">
                <div class="price-label">Prix</div>
                <div>
                    @if($artwork['is_free'] ?? false)
                        <span class="price-value" style="color: #4caf50;">Gratuit</span>
                    @else
                        <span class="price-value">{{ number_format($artwork['current_price'] ?? $artwork['price'], 0, ',', ' ') }}</span>
                        <span class="price-currency">FCFA</span>
                        
                        @if(($artwork['is_on_promotion'] ?? false) && isset($artwork['discount_percentage']) && $artwork['discount_percentage'] > 0)
                        <div style="margin-top: 0.5rem; color: var(--ayira-red); font-size: 0.9rem;">
                            <del>{{ number_format($artwork['price'], 0, ',', ' ') }} FCFA</del>
                            <span style="margin-left: 0.5rem; color: var(--gold);">
                                -{{ $artwork['discount_percentage'] }}%
                            </span>
                        </div>
                        @endif
                    @endif
                </div>
            </div>

            {{-- DESCRIPTION --}}
            <div class="description-section">
                <h2 class="description-title">Description</h2>
                <div class="description-text">
                    {!! nl2br(e($artwork['description'] ?? 'Å’uvre d\'art africaine authentique.')) !!}
                </div>
            </div>

            {{-- SPÃ‰CIFICATIONS --}}
            <div class="specs-section">
                <h2 class="specs-title">SpÃ©cifications</h2>
                
                <div class="spec-item">
                    <span class="spec-label">Type</span>
                    <span class="spec-value">
                        @switch($artwork['type'] ?? 'art')
                            @case('digital') ðŸŽ¨ Art NumÃ©rique @break
                            @case('audio') ðŸŽµ Å’uvre Audio @break
                            @case('video') ðŸŽ¥ VidÃ©o @break
                            @case('3d_model') ðŸŽ² ModÃ¨le 3D @break
                            @case('plastic') ðŸ–¼ï¸ Arts Plastiques @break
                            @default ðŸŽ¨ Å’uvre d'Art @break
                        @endswitch
                    </span>
                </div>
                
                <div class="spec-item">
                    <span class="spec-label">CatÃ©gorie</span>
                    <span class="spec-value">{{ $artwork['category']['name'] ?? 'Art' }}</span>
                </div>
                
                @if(isset($artwork['subcategory']) && $artwork['subcategory'])
                <div class="spec-item">
                    <span class="spec-label">Sous-catÃ©gorie</span>
                    <span class="spec-value">{{ $artwork['subcategory']['name'] }}</span>
                </div>
                @endif
                
                <div class="spec-item">
                    <span class="spec-label">DisponibilitÃ©</span>
                    <span class="spec-value">
                        @if($artwork['is_available'] ?? true)
                            <span style="color: #4caf50;">âœ“ En stock</span>
                        @else
                            <span style="color: #d32f2f;">âœ— Indisponible</span>
                        @endif
                    </span>
                </div>
                
                <div class="spec-item">
                    <span class="spec-label">TÃ©lÃ©chargeable</span>
                    <span class="spec-value">
                        @if($artwork['is_downloadable'] ?? false)
                            <span style="color: #4caf50;">âœ“ Oui</span>
                        @else
                            <span style="color: rgba(255, 255, 255, 0.5);">âœ— Non</span>
                        @endif
                    </span>
                </div>
                
                <div class="spec-item">
                    <span class="spec-label">Vues</span>
                    <span class="spec-value">
                        <i class="fas fa-eye" style="color: var(--ayira-orange); margin-right: 0.5rem;"></i>
                        {{ number_format($artwork['views_count'] ?? 0) }}
                    </span>
                </div>
                
                <div class="spec-item">
                    <span class="spec-label">Likes</span>
                    <span class="spec-value">
                        <i class="fas fa-heart" style="color: #d32f2f; margin-right: 0.5rem;"></i>
                        {{ number_format($artwork['likes_count'] ?? 0) }}
                    </span>
                </div>

                <div class="spec-item">
                    <span class="spec-label">Unity ID</span>
                    <span class="spec-value">{{ $artwork['unity_id'] ?? 'N/A' }}</span>
                </div>
            </div>

            {{-- BOUTONS D'ACTION --}}
            <div class="action-buttons">
                @if($artwork['is_free'] ?? false)
                    {{-- Si gratuit et tÃ©lÃ©chargeable --}}
                    @if($artwork['is_downloadable'] ?? false)
                    <a href="{{ route('downloads.page', $artwork['id']) }}" class="btn-primary btn-download">
                        <i class="fas fa-download"></i>
                        <span>TÃ©lÃ©charger Gratuitement</span>
                    </a>
                    @else
                    <button class="btn-primary" style="opacity: 0.6; cursor: not-allowed;" disabled>
                        <i class="fas fa-info-circle"></i>
                        <span>Gratuit - Non tÃ©lÃ©chargeable</span>
                    </button>
                    @endif
                @else
                    {{-- Si payant --}}
                    @if($artwork['is_available'] ?? true)
                    <button class="btn-primary" onclick="addToCart({{ $artwork['id'] }})" id="addCartBtn">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Ajouter au panier</span>
                    </button>
                    @else
                    <button class="btn-primary" disabled style="opacity: 0.5; cursor: not-allowed;">
                        <i class="fas fa-ban"></i>
                        <span>Indisponible</span>
                    </button>
                    @endif
                @endif
                
                <button class="btn-secondary" onclick="toggleLike({{ $artwork['id'] }})" id="likeBtn">
                    <i class="fas fa-heart {{ ($artwork['is_liked'] ?? false) ? '' : 'far' }}" 
                       style="{{ ($artwork['is_liked'] ?? false) ? 'color: #d32f2f;' : '' }}"></i>
                    <span>{{ ($artwork['is_liked'] ?? false) ? 'LikÃ©' : 'Liker' }}</span>
                </button>
            </div>
            
            {{-- Alerte de tÃ©lÃ©chargement pour les Å“uvres gratuites --}}
            @if(($artwork['is_free'] ?? false) && ($artwork['is_downloadable'] ?? false))
            <div class="download-alert">
                <i class="fas fa-gift" style="font-size: 1.5rem;"></i>
                <div>
                    <strong>ðŸŽ Å’uvre gratuite et tÃ©lÃ©chargeable</strong>
                    <p style="color: rgba(255, 255, 255, 0.7); font-size: 0.9rem; margin-top: 0.25rem;">
                        Cette Å“uvre est disponible gratuitement ! Cliquez sur le bouton de tÃ©lÃ©chargement pour l'obtenir maintenant.
                    </p>
                </div>
            </div>
            @endif
            
            {{-- Informations de tÃ©lÃ©chargement si payÃ© --}}
            @if(!($artwork['is_free'] ?? false) && ($artwork['is_downloadable'] ?? false) && isset($artwork['download_status']))
            <div class="download-alert">
                <i class="fas fa-download" style="font-size: 1.5rem;"></i>
                <div>
                    <strong>TÃ©lÃ©chargement disponible</strong>
                    <p style="color: rgba(255, 255, 255, 0.7); font-size: 0.9rem; margin-top: 0.25rem;">
                        {{ $artwork['download_status']['message'] ?? 'Vous pouvez tÃ©lÃ©charger cette Å“uvre aprÃ¨s l\'achat' }}
                    </p>
                </div>
                @if($artwork['download_status']['can_download'] ?? false)
                <a href="{{ route('downloads.page', $artwork['id']) }}" 
                   class="btn-primary btn-download" 
                   style="margin-top: 1rem; display: inline-flex;">
                    <i class="fas fa-download"></i>
                    <span>TÃ©lÃ©charger maintenant</span>
                </a>
                @endif
            </div>
            @endif
        </div>
    </div>

    {{-- OEUVRES SIMILAIRES --}}
    @if(!empty($similarArtworks) && count($similarArtworks) > 0)
    <div style="margin-top: 4rem;">
        <h2 style="font-family: 'Cinzel', serif; font-size: 2rem; color: var(--ayira-orange); margin-bottom: 2rem; text-align: center;">
            Oeuvres Similaires
        </h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
            @foreach($similarArtworks as $similar)
            <div onclick="window.location.href='{{ route('marketplace.show', $similar['id']) }}'" 
                 style="cursor: pointer; background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 12px; overflow: hidden; transition: all 0.3s;">
                <img src="{{ $similar['main_image_url'] ?? $similar['main_image_url'] ?? 'https://via.placeholder.com/300x200' }}" 
                     alt="{{ $similar['title'] }}" 
                     style="width: 100%; height: 200px; object-fit: cover;"
                     onerror="this.src='https://via.placeholder.com/300x200?text={{ urlencode($similar['title']) }}'">
                <div style="padding: 1.5rem;">
                    <h3 style="color: white; margin-bottom: 0.5rem; font-size: 1.1rem;">{{ $similar['title'] }}</h3>
                    <p style="color: var(--ayira-orange); font-size: 0.9rem; margin-bottom: 0.25rem;">
                        {{ $similar['author_name'] ?? 'Artiste' }}
                    </p>
                    <p style="color: rgba(255, 255, 255, 0.6); font-size: 0.9rem;">
                        @if($similar['is_free'] ?? false)
                            <span style="color: #4caf50; font-weight: bold;">Gratuit</span>
                        @else
                            {{ number_format($similar['current_price'] ?? $similar['price'], 0, ',', ' ') }} FCFA
                        @endif
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
// Ajouter au panier
function addToCart(artworkId) {
    const btn = document.getElementById('addCartBtn');
    const originalContent = btn.innerHTML;
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Ajout...</span>';
    
    fetch('{{ route('cart.add') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            artwork_id: artworkId,
            quantity: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            btn.innerHTML = '<i class="fas fa-check"></i> <span>AjoutÃ©!</span>';
            btn.style.background = 'linear-gradient(135deg, #27ae60, #2ecc71)';
            
            setTimeout(() => {
                btn.innerHTML = originalContent;
                btn.style.background = 'linear-gradient(135deg, var(--ayira-orange), var(--ayira-red))';
                btn.disabled = false;
            }, 2000);
        } else {
            btn.disabled = false;
            btn.innerHTML = originalContent;
            
            if (data.message && data.message.includes('connecter')) {
                if (confirm('Vous devez Ãªtre connectÃ© pour ajouter au panier. Se connecter maintenant ?')) {
                    window.location.href = '{{ route('login') }}';
                }
            } else {
                alert(data.message || 'Erreur lors de l\'ajout au panier');
            }
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        btn.disabled = false;
        btn.innerHTML = originalContent;
        alert('Erreur lors de l\'ajout au panier');
    });
}

// Toggle Like
function toggleLike(artworkId) {
    const btn = document.getElementById('likeBtn');
    const icon = btn.querySelector('i');
    const text = btn.querySelector('span');
    
    fetch('{{ route('marketplace.like', $artwork['id']) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (data.data.is_liked) {
                icon.classList.remove('far');
                icon.classList.add('fas');
                icon.style.color = '#d32f2f';
                text.textContent = 'LikÃ©';
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
                icon.style.color = '';
                text.textContent = 'Liker';
            }
        } else {
            if (data.message && data.message.includes('connecter')) {
                if (confirm('Vous devez Ãªtre connectÃ© pour liker. Se connecter maintenant ?')) {
                    window.location.href = '{{ route('login') }}';
                }
            }
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
    });
}
</script>
@endpush















