@extends('layouts.app')

@section('title', ($typeName ?? 'Filtre') . ' - AYIRA')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/marketplace-common.css') }}">
@endpush

@section('content')
<div class="marketplace-container">
    <!-- Breadcrumb -->
    <div class="breadcrumb fade-in-up">
        <a href="{{ route('marketplace.index') }}">
            <i class="fas fa-home"></i> Marketplace
        </a>
        <span><i class="fas fa-chevron-right"></i></span>
        <span>{{ $typeName ?? 'Filtre' }}</span>
    </div>

    <!-- Header -->
    <div class="marketplace-header fade-in-up">
        <h1 class="marketplace-title">
            @switch($type)
                @case('digital')
                    🎨 Art Numérique
                    @break
                @case('audio')
                    🎵 Œuvres Audio
                    @break
                @case('video')
                    🎥 Vidéos
                    @break
                @case('3d_model')
                    🎮 Modèles 3D
                    @break
                @case('plastic')
                    🖼️ Arts Plastiques
                    @break
                @default
                    {{ $typeName ?? 'Filtre' }}
            @endswitch
        </h1>
        <p class="marketplace-subtitle">
            Collection d'œuvres d'art africaines en {{ strtolower($typeName ?? 'ce format') }}
        </p>
    </div>

    <!-- Filtres par Type -->
    <div class="filters-section fade-in-up">
        <a href="{{ route('marketplace.index') }}" class="filter-btn">
            Tout
        </a>
        
        <a href="{{ route('marketplace.type', 'digital') }}" 
           class="filter-btn {{ $type == 'digital' ? 'active' : '' }}">
            🎨 Digital
        </a>
        <a href="{{ route('marketplace.type', 'audio') }}" 
           class="filter-btn {{ $type == 'audio' ? 'active' : '' }}">
            🎵 Audio
        </a>
        <a href="{{ route('marketplace.type', 'video') }}" 
           class="filter-btn {{ $type == 'video' ? 'active' : '' }}">
            🎥 Vidéo
        </a>
        <a href="{{ route('marketplace.type', '3d_model') }}" 
           class="filter-btn {{ $type == '3d_model' ? 'active' : '' }}">
            🎮 3D
        </a>
        <a href="{{ route('marketplace.type', 'plastic') }}" 
           class="filter-btn {{ $type == 'plastic' ? 'active' : '' }}">
            🖼️ Plastiques
        </a>
    </div>

    <!-- Grille de Produits -->
    <div class="products-grid">
        @forelse($artworks as $index => $artwork)
        <div class="product-card" 
             data-type="{{ $artwork['type'] ?? 'art' }}" 
             data-id="{{ $artwork['id'] }}" 
             style="animation-delay: {{ ($index % 6) * 0.1 }}s"
             onclick="window.location.href='{{ route('marketplace.show', $artwork['id']) }}'">
            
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
                    @switch($artwork['type'] ?? 'art')
                        @case('digital') 🎨 Art Numérique @break
                        @case('audio') 🎵 Œuvre Audio @break
                        @case('video') 🎥 Vidéo @break
                        @case('3d_model') 🎮 Modèle 3D @break
                        @case('plastic') 🖼️ Arts Plastiques @break
                        @default 🎨 Œuvre d'Art @break
                    @endswitch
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
        <div style="grid-column: 1 / -1; text-align: center; padding: 4rem 2rem; color: rgba(255, 255, 255, 0.6);">
            <i class="fas fa-box-open" style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.5;"></i>
            <p style="font-size: 1.2rem;">Aucune œuvre trouvée pour ce type</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if(!empty($pagination) && $pagination['total'] > $pagination['per_page'])
    <div style="display: flex; justify-content: center; margin-top: 4rem; gap: 1rem;">
        @for($i = 1; $i <= $pagination['last_page']; $i++)
        <a href="{{ route('marketplace.type', array_merge(request()->query(), ['page' => $i, 'type' => $type])) }}" 
           class="filter-btn {{ $pagination['current_page'] == $i ? 'active' : '' }}">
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
            if (data.message.includes('connecter')) {
                window.location.href = '{{ route('login') }}';
            } else {
                alert(data.message);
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