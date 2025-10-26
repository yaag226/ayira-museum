@extends('layouts.app')

@section('title', 'Mes Likes - AYIRA')

@push('styles')
<style>
    .marketplace-container {
        padding: 4rem 3rem;
        max-width: 1600px;
        margin: 0 auto;
    }

    .marketplace-header {
        text-align: center;
        margin-bottom: 4rem;
    }

    .marketplace-title {
        font-family: 'Cinzel', serif;
        font-size: 3.5rem;
        background: linear-gradient(135deg, var(--ayira-orange), var(--gold));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 1rem;
        font-weight: 700;
    }

    .marketplace-subtitle {
        font-size: 1.1rem;
        color: rgba(255, 255, 255, 0.6);
        font-weight: 400;
    }

    .likes-info {
        text-align: center;
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: rgba(211, 47, 47, 0.1);
        border: 1px solid rgba(211, 47, 47, 0.2);
        border-radius: 12px;
    }

    .likes-info-text {
        color: rgba(255, 255, 255, 0.8);
        font-size: 1rem;
        margin: 0;
    }

    .likes-count {
        color: #d32f2f;
        font-weight: 600;
    }

    .filters-section {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        justify-content: center;
        margin-bottom: 4rem;
    }

    .filter-btn {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(243, 156, 18, 0.2);
        color: rgba(255, 255, 255, 0.8);
        padding: 0.75rem 1.75rem;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-size: 0.95rem;
        font-weight: 500;
        letter-spacing: 0.3px;
        text-decoration: none;
        display: inline-block;
    }

    .filter-btn:hover {
        background: rgba(243, 156, 18, 0.1);
        border-color: var(--ayira-orange);
        color: var(--ayira-orange);
        transform: translateY(-2px);
    }

    .filter-btn.active {
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        border-color: var(--ayira-orange);
        color: white;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 2.5rem;
    }

    .product-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        opacity: 0;
        transform: translateY(30px);
        animation: fadeInUpProduct 0.6s ease-out forwards;
        position: relative;
    }

    @keyframes fadeInUpProduct {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .product-card:hover {
        border-color: var(--ayira-orange);
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(243, 156, 18, 0.3);
        background: rgba(255, 255, 255, 0.04);
    }

    .product-image {
        width: 100%;
        height: 280px;
        position: relative;
        overflow: hidden;
        background: #0a0a0a;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .product-card:hover .product-image img {
        transform: scale(1.08);
    }

    .product-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        padding: 0.4rem 1rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        z-index: 2;
    }

    .like-badge {
        position: absolute;
        top: 1rem;
        left: 1rem;
        background: rgba(211, 47, 47, 0.9);
        color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        z-index: 3;
    }

    .product-info {
        padding: 1.75rem;
    }

    .product-category {
        font-size: 0.8rem;
        color: var(--ayira-orange);
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 0.75rem;
        font-weight: 600;
    }

    .product-title {
        font-family: 'Cinzel', serif;
        font-size: 1.4rem;
        color: var(--white);
        margin-bottom: 0.5rem;
        font-weight: 600;
        line-height: 1.3;
    }

    .product-artist {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.5);
        margin-bottom: 1rem;
        font-weight: 400;
    }

    .product-description {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.6);
        line-height: 1.6;
        margin-bottom: 1.5rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 1.25rem;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
    }

    .product-price {
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--gold);
        font-family: 'Cinzel', serif;
    }

    .product-currency {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.6);
        margin-left: 0.3rem;
    }

    .add-to-cart-btn {
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: var(--white);
        border: none;
        padding: 0.75rem 1.75rem;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-weight: 600;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .add-to-cart-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(243, 156, 18, 0.4);
    }

    .breadcrumb {
        margin-bottom: 2rem;
        display: flex;
        gap: 0.75rem;
        align-items: center;
        color: rgba(255, 255, 255, 0.6);
    }

    .breadcrumb a {
        color: var(--ayira-orange);
        text-decoration: none;
        transition: all 0.3s;
    }

    .breadcrumb a:hover {
        text-decoration: underline;
    }

    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 4rem 2rem;
        color: rgba(255, 255, 255, 0.6);
    }

    .empty-state-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .empty-state-text {
        font-size: 1.2rem;
        margin-bottom: 1rem;
    }

    .empty-state-suggestion {
        font-size: 0.95rem;
        color: rgba(255, 255, 255, 0.5);
        margin-top: 1rem;
    }

    .back-to-marketplace {
        display: inline-block;
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        padding: 0.75rem 1.75rem;
        border-radius: 8px;
        text-decoration: none;
        margin-top: 1rem;
        transition: all 0.3s;
    }

    .back-to-marketplace:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(243, 156, 18, 0.4);
    }

    .pagination-container {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 4rem;
        gap: 1rem;
    }

    @media (max-width: 768px) {
        .marketplace-container {
            padding: 2rem 1rem;
        }

        .marketplace-title {
            font-size: 2.5rem;
        }

        .products-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .product-image {
            height: 240px;
        }

        .product-price {
            font-size: 1.4rem;
        }
    }
</style>
@endpush

@section('content')
<div class="marketplace-container">
    <!-- Breadcrumb -->
    <div class="breadcrumb fade-in-up">
        <a href="{{ route('marketplace.index') }}">
            <i class="fas fa-home"></i> Marketplace
        </a>
        <span><i class="fas fa-chevron-right"></i></span>
        <span>Mes Likes</span>
    </div>

    <!-- Header -->
    <div class="marketplace-header fade-in-up">
        <h1 class="marketplace-title">❤️ Mes Likes</h1>
        <p class="marketplace-subtitle">
            Vos œuvres d'art africaines préférées en un seul endroit
        </p>
    </div>

    <!-- Likes Info -->
    <div class="likes-info fade-in-up">
        <p class="likes-info-text">
            <i class="fas fa-heart" style="color: #d32f2f; margin-right: 0.5rem;"></i>
            @if(!empty($artworks))
                <span class="likes-count">{{ count($artworks) }} œuvre(s) likée(s)</span>
            @else
                Vous n'avez pas encore liké d'œuvres
            @endif
        </p>
    </div>

    <!-- Grille de Produits Likés -->
    <div class="products-grid">
        @forelse($artworks as $index => $artwork)
        <div class="product-card" 
             data-type="{{ $artwork['type'] ?? 'art' }}" 
             data-id="{{ $artwork['id'] }}" 
             style="animation-delay: {{ ($index % 6) * 0.1 }}s"
             onclick="window.location.href='{{ route('marketplace.show', $artwork['id']) }}'">
            
            <!-- Like Badge -->
            <div class="like-badge">
                <i class="fas fa-heart"></i>
            </div>
            
            <div class="product-image">
                <img src="{{ $artwork['main_image_url'] ?? 'https://via.placeholder.com/400x280?text=AYIRA' }}" 
                     alt="{{ $artwork['title'] }}">
                
                @if($artwork['is_featured'] ?? false)
                <div class="product-badge">En Vedette</div>
                @elseif($artwork['on_promotion'] ?? false)
                <div class="product-badge">Promo</div>
                @elseif($artwork['is_free'] ?? false)
                <div class="product-badge">Gratuit</div>
                @endif
            </div>
            
            <div class="product-info">
                <div class="product-category">
                    {{ $artwork['category']['name'] ?? 'Art' }}
                </div>
                
                <h3 class="product-title">{{ $artwork['title'] }}</h3>
                
                <p class="product-artist">
                    Artisan: {{ $artwork['author_name'] ?? 'Artiste Anonyme' }}
                </p>
                
                <p class="product-description">
                    {{ Str::limit($artwork['description'] ?? 'Œuvre d\'art africaine authentique', 120) }}
                </p>
                
                <div class="product-footer">
                    <span class="product-price">
                        @if($artwork['is_free'] ?? false)
                            Gratuit
                        @else
                            {{ number_format($artwork['current_price'] ?? $artwork['price'], 0, ',', ' ') }}
                            <span class="product-currency">FCFA</span>
                        @endif
                    </span>
                    
                    <button class="add-to-cart-btn" 
                            onclick="event.stopPropagation(); addToCart({{ $artwork['id'] }})">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Ajouter</span>
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-heart-broken"></i>
            </div>
            <p class="empty-state-text">Vous n'avez pas encore liké d'œuvres</p>
            <p class="empty-state-suggestion">
                Explorez notre marketplace et cliquez sur le cœur pour ajouter vos œuvres préférées à votre collection de likes.
            </p>
            <a href="{{ route('marketplace.index') }}" class="back-to-marketplace">
                <i class="fas fa-arrow-left"></i> Découvrir le Marketplace
            </a>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if(isset($pagination['total']) && isset($pagination['per_page']) && $pagination['total'] > $pagination['per_page'])
        @php
            $lastPage = $pagination['last_page'] ?? ceil($pagination['total'] / $pagination['per_page']);
            $currentPage = $pagination['current_page'] ?? 1;
        @endphp
        
        <div class="pagination-container">
            @for($i = 1; $i <= $lastPage; $i++)
                <a href="{{ route('marketplace.likes', ['page' => $i]) }}" 
                   class="filter-btn {{ $currentPage == $i ? 'active' : '' }}">
                    {{ $i }}
                </a>
            @endfor
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function addToCart(artworkId) {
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
            const btn = event.target.closest('.add-to-cart-btn');
            const originalContent = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Ajouté!';
            btn.style.background = 'linear-gradient(135deg, #27ae60, #2ecc71)';
            
            setTimeout(() => {
                btn.innerHTML = originalContent;
                btn.style.background = 'linear-gradient(135deg, var(--ayira-orange), var(--ayira-red))';
            }, 2000);
        } else {
            if (data.message && data.message.includes('connecter')) {
                window.location.href = '{{ route('login') }}';
            } else {
                alert(data.message || 'Erreur lors de l\'ajout au panier');
            }
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de l\'ajout au panier');
    });
}
</script>
@endpush